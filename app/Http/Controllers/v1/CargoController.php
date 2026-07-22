<?php

namespace App\Http\Controllers\v1;

use App\Events\CargoAddedEvent;
use App\Events\CargoDeletedEvent;
use App\Events\CargoUpdatedEvent;
use App\Exports\CargoExport;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\FavouriteEntry;
use App\Models\v1\Cargo;
use App\Services\Matching\MatchingService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class CargoController extends Controller
{
    const CARGO_COLUMNS = [
        'guest' => [
            'id',
            'cargo_id',
            'cargo_type_id',
            'created_at',
            'laycan_date_from',
            'laycan_date_to',
            'loading_region_ids',
            'loading_country_ids',
            'loading_port_ids',
            'discharge_region_ids',
            'discharge_country_ids',
            'discharge_port_ids',
            'quantity',
            'quantity_unit_id',
            'company_id'
        ],
        'beginner_role' => [
            'id',
            'cargo_id',
            'cargo_type_id',
            'created_at',
            'laycan_date_from',
            'laycan_date_to',
            'loading_region_ids',
            'loading_country_ids',
            'loading_port_ids',
            'discharge_region_ids',
            'discharge_country_ids',
            'discharge_port_ids',
            'quantity',
            'quantity_unit_id',
            'company_id'
        ],
        'professional_role' => [
            '*'
        ],
        'expert_role' => [
            '*'
        ],
        'intermediate_role' => [
            '*'
        ],
        'advance_role' => [
            '*'
        ],
    ];

    protected $QUERY_COLUMNS = self::CARGO_COLUMNS['guest'];
    protected $USER_ROLE = 'guest';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->USER_ROLE = Helper::getUserRole(auth()->user());
            $this->QUERY_COLUMNS = self::CARGO_COLUMNS[$this->USER_ROLE];
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // Get all column names of the cargos table
            $columns = Schema::getColumnListing('cargos');

            // Get sort_by and sort_order from request, with defaults
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            // Validate sorting inputs
            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }

            // Fetch data
            $list = auth()->user()->cargos()
                ->selectRaw('*, IF(laycan_date_to < NOW(), 1, 0) AS is_present_and_passed')
                ->orderBy($sortBy, $sortOrder)
                ->get();

            return Helper::apiResponse(true, 'Fetched!', [
                'list' => $list,
                'available_columns' => $columns, // Optional: Send to frontend for dynamic UI
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage(), [], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $user = auth()->user();

            if (empty($user->company_id)) {
                return Helper::apiResponse(false, 'You must have a company to do this.');
            } else if ($this->USER_ROLE == 'beginner_role') return Helper::apiResponse(false, 'You must upgrade your plan to add records.');

            $rules = [
                // 'cargo_id' => 'required',
                'cargo_type_id' => 'required|max:255',
                'laycan_date_from' => 'required|max:255',
                'laycan_date_to' => 'required|max:255',
                'loading_region_ids' => 'required|max:255',
                'loading_country_ids' => 'max:255',
                'loading_port_ids' => 'max:255',
                'discharge_region_ids' => 'required|max:255',
                'discharge_country_ids' => 'max:255',
                'discharge_port_ids' => 'max:255',
                'max_height' => 'nullable|digits_between:1,4',
                'max_height_unit_id' => 'nullable|digits_between:1,3',
                'max_loa' => 'nullable|digits_between:1,4',
                'max_loa_unit_id' => 'nullable|digits_between:1,3',
                'stowage_factor' => 'nullable|digits_between:1,4',
                'stowage_factor_unit_id' => 'nullable|digits_between:1,3',
                'commission' => 'required|numeric|between:0.00,9.99',
                'quantity' => 'nullable|digits_between:1,8',
                'quantity_unit_id' => 'nullable|digits_between:1,3',
                'gear_lifting_capacity' => 'nullable|digits_between:1,5',
                'gear_lifting_capacity_unit_id' => 'nullable|digits_between:1,3',
                'loading_rate' => 'nullable|digits_between:1,5',
                'loading_rate_unit_id' => 'nullable|digits_between:1,3',
                'loading_rate_unit_id_time' => 'nullable|digits_between:1,3',
                'dispatch_rate' => 'nullable|digits_between:1,5',
                'dispatch_rate_unit_id' => 'nullable|digits_between:1,3',
                'dispatch_rate_unit_id_time' => 'nullable|digits_between:1,3',
                'over_age' => 'boolean|nullable',
                'loading_equipment_required' => 'boolean|nullable',
                'discharge_equipment_required' => 'boolean|nullable',
                'combinable_cargo' => 'boolean|nullable',
                'hazmat' => 'boolean|nullable',
                'notes' => 'max:3000',
            ];

            if ($request->get('loading_equipment_required')) {
                $rules['loading_equipment_notes'] = 'required|max:255';
            }
            if ($request->get('discharge_equipment_required')) {
                $rules['discharge_equipment_notes'] = 'required|max:255';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $posted_by_id = null;

            $userCargosCount = $user->cargos()->count();
            // if ($userCargosCount) {
            //     $userCargosMonthCount = $user->cargos()->where(
            //         'created_at',
            //         '>=',
            //         Carbon::now()->subMonth()->toDateTimeString()
            //     )->count();
            //     if ($userCargosMonthCount >= 5 && $this->USER_ROLE == 'beginner_role') {
            //         return Helper::apiResponse(false, 'Sorry! your monthly add cargo limit has been exceeded. For further details contact ShipSearch.');
            //     } else if ($userCargosMonthCount >= 20 && $this->USER_ROLE == 'intermediate_role') {
            //         return Helper::apiResponse(false, 'Sorry! your monthly add cargo limit has been exceeded. For further details contact ShipSearch.');
            //     }
            // }

            if ($user) {
                $posted_by_id = $user->id;
            } else {
                return Helper::apiResponse(false, 'Unable to add new cargo entry. Authentication error occured.');
            }

            $isFav = $request->get('favourite');
            if ($isFav == 1) {
                $fav_counts = FavouriteEntry::where([['user_id', $posted_by_id], ['type', 1]])->count();
                if ($fav_counts >= 10) return Helper::apiResponse(false, 'Unable to add to favourite. Limit exceeded.');
            }

            $total_entries = Cargo::count();
            $uuid = Helper::paddedStrGenerator('cargo');
            $created = Cargo::create([
                'cargo_id' => $uuid,
                'cargo_type_id' => $request->get('cargo_type_id'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'laycan_date_to' => $request->get('laycan_date_to'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'loading_country_ids' => $request->get('loading_country_ids'),
                'loading_port_ids' => $request->get('loading_port_ids'),
                'discharge_region_ids' => $request->get('discharge_region_ids'),
                'discharge_country_ids' => $request->get('discharge_country_ids'),
                'discharge_port_ids' => $request->get('discharge_port_ids'),
                'max_height' => $request->get('max_height'),
                'max_height_unit_id' => $request->get('max_height_unit_id'),
                'max_loa' => $request->get('max_loa'),
                'max_loa_unit_id' => $request->get('max_loa_unit_id'),
                'stowage_factor' => $request->get('stowage_factor'),
                'stowage_factor_unit_id' => $request->get('stowage_factor_unit_id'),
                'commission' => $request->get('commission'),
                'quantity' => $request->get('quantity'),
                'quantity_unit_id' => $request->get('quantity_unit_id'),
                'gear_lifting_capacity' => $request->get('gear_lifting_capacity'),
                'gear_lifting_capacity_unit_id' => $request->get('gear_lifting_capacity_unit_id'),
                'loading_rate' => $request->get('loading_rate'),
                'loading_rate_unit_id' => $request->get('loading_rate_unit_id'),
                'loading_rate_unit_id_time' => $request->get('loading_rate_unit_id_time'),
                'dispatch_rate' => $request->get('dispatch_rate'),
                'dispatch_rate_unit_id' => $request->get('dispatch_rate_unit_id'),
                'dispatch_rate_unit_id_time' => $request->get('dispatch_rate_unit_id_time'),
                'over_age' => $request->get('over_age'),
                'loading_equipment_required' => $request->get('loading_equipment_required'),
                'discharge_equipment_required' => $request->get('discharge_equipment_required'),
                'combinable_cargo' => $request->get('combinable_cargo'),
                'hazmat' => $request->get('hazmat'),
                'loading_equipment_notes' => $request->get('loading_equipment_notes'),
                'discharge_equipment_notes' => $request->get('discharge_equipment_notes'),
                'notes' => $request->get('notes'),
                'posted_by_id' => $posted_by_id,
                'company_id' => $user->company_id
            ]);

            if ($isFav == 1) {
                FavouriteEntry::create([
                    'user_id' => $user->id,
                    'type' => 1,
                    'payload' => json_encode($created)
                ]);
            }

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForCargoSearch($created);
                Helper::createNotifications($usersIDSForEvent, 'Cargo Added', [
                    'action' => 'added',
                    'broker' => '<strong>' . $created->posted_by->name . ' ' . $created->posted_by->last_name . '</strong>',
                    'company' => $created->company->company_name,
                    'item_id' => $created->cargo_id
                ], 2);
                event(new CargoAddedEvent($created, $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Cargo'
            ], 'ListingAddedByUser');

            $matches = app(MatchingService::class)->matchVesselsForCargo($created, false);

            return Helper::apiResponse(true, 'Cargo added successfully!', [
                'created' => $created,
                'matches' => $matches,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Display the specified cargo by UUID (id) or business id (CID-...).
     */
    public function show(string $id)
    {
        try {
            if (empty($id)) {
                return Helper::apiResponse(false, 'Cargo ID is required');
            }

            $cargo = Cargo::with(['company'])
                ->select($this->QUERY_COLUMNS)
                ->where(function ($query) use ($id) {
                    $query->where('id', $id)->orWhere('cargo_id', $id);
                })
                ->first();

            if (empty($cargo)) {
                return Helper::apiResponse(false, 'Cargo not found', [], 404);
            }

            return Helper::apiResponse(true, 'Cargo details fetched', [
                'cargo' => $cargo,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cargo $cargo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cargo $cargo)
    {
        try {
            $rules = [
                'cargo_id' => 'required|max:255',
                'cargo_type_id' => 'required|max:255',
                'laycan_date_from' => 'required|max:255',
                'laycan_date_to' => 'required|max:255',
                'loading_region_ids' => 'required|max:255',
                'loading_country_ids' => 'max:255',
                'loading_port_ids' => 'max:255',
                'discharge_region_ids' => 'required|max:255',
                'discharge_country_ids' => 'max:255',
                'discharge_port_ids' => 'max:255',
                'max_height' => 'nullable|digits_between:1,4',
                'max_height_unit_id' => 'nullable|digits_between:1,3',
                'max_loa' => 'nullable|digits_between:1,4',
                'max_loa_unit_id' => 'nullable|digits_between:1,3',
                'stowage_factor' => 'nullable|digits_between:1,4',
                'stowage_factor_unit_id' => 'nullable|digits_between:1,3',
                'commission' => 'required|numeric|between:0.00,9.99',
                'quantity' => 'nullable|digits_between:1,8',
                'quantity_unit_id' => 'nullable|digits_between:1,3',
                'gear_lifting_capacity' => 'nullable|digits_between:1,5',
                'gear_lifting_capacity_unit_id' => 'nullable|digits_between:1,3',
                'loading_rate' => 'nullable|digits_between:1,5',
                'loading_rate_unit_id' => 'nullable|digits_between:1,3',
                'loading_rate_unit_id_time' => 'nullable|digits_between:1,3',
                'dispatch_rate' => 'nullable|digits_between:1,5',
                'dispatch_rate_unit_id' => 'nullable|digits_between:1,3',
                'dispatch_rate_unit_id_time' => 'nullable|digits_between:1,3',
                'over_age' => 'boolean|nullable',
                'loading_equipment_required' => 'boolean|nullable',
                'discharge_equipment_required' => 'boolean|nullable',
                'combinable_cargo' => 'boolean|nullable',
                'hazmat' => 'boolean|nullable',
                'notes' => 'max:3000',
            ];

            if ($request->get('loading_equipment_required')) {
                $rules['loading_equipment_notes'] = 'required|max:255';
            }
            if ($request->get('discharge_equipment_required')) {
                $rules['discharge_equipment_notes'] = 'required|max:255';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            if (!auth()->check()) {
                return Helper::apiResponse(false, 'Unable to update cargo. Authentication error occured.');
            }

            $cargo = Cargo::where('cargo_id', $request->get('cargo_id'))->first();

            if (empty($cargo)) {
                return Helper::apiResponse(false, 'Cargo not found!');
            }

            $cargo->update([
                'cargo_type_id' => $request->get('cargo_type_id'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'laycan_date_to' => $request->get('laycan_date_to'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'loading_country_ids' => $request->get('loading_country_ids'),
                'loading_port_ids' => $request->get('loading_port_ids'),
                'discharge_region_ids' => $request->get('discharge_region_ids'),
                'discharge_country_ids' => $request->get('discharge_country_ids'),
                'discharge_port_ids' => $request->get('discharge_port_ids'),
                'max_height' => $request->get('max_height'),
                'max_height_unit_id' => $request->get('max_height_unit_id'),
                'max_loa' => $request->get('max_loa'),
                'max_loa_unit_id' => $request->get('max_loa_unit_id'),
                'stowage_factor' => $request->get('stowage_factor'),
                'stowage_factor_unit_id' => $request->get('stowage_factor_unit_id'),
                'commission' => $request->get('commission'),
                'quantity' => $request->get('quantity'),
                'quantity_unit_id' => $request->get('quantity_unit_id'),
                'gear_lifting_capacity' => $request->get('gear_lifting_capacity'),
                'gear_lifting_capacity_unit_id' => $request->get('gear_lifting_capacity_unit_id'),
                'loading_rate' => $request->get('loading_rate'),
                'loading_rate_unit_id' => $request->get('loading_rate_unit_id'),
                'loading_rate_unit_id_time' => $request->get('loading_rate_unit_id_time'),
                'dispatch_rate' => $request->get('dispatch_rate'),
                'dispatch_rate_unit_id' => $request->get('dispatch_rate_unit_id'),
                'dispatch_rate_unit_id_time' => $request->get('dispatch_rate_unit_id_time'),
                'over_age' => $request->get('over_age'),
                'loading_equipment_required' => $request->get('loading_equipment_required'),
                'discharge_equipment_required' => $request->get('discharge_equipment_required'),
                'combinable_cargo' => $request->get('combinable_cargo'),
                'hazmat' => $request->get('hazmat'),
                'loading_equipment_notes' => $request->get('loading_equipment_notes'),
                'discharge_equipment_notes' => $request->get('discharge_equipment_notes'),
                'notes' => $request->get('notes'),
            ]);

            // event trigger
            try {
                $cargo = Cargo::where('cargo_id', $request->get('cargo_id'))->first();
                $usersIDSForEvent = Helper::getMatchedUsersForCargoSearch($cargo);
                Helper::createNotifications($usersIDSForEvent, 'Cargo Updated', [
                    'action' => 'updated',
                    'broker' => '<strong>' . $cargo->posted_by->name . ' ' . $cargo->posted_by->last_name . '</strong>',
                    'company' => $cargo->company->company_name,
                    'item_id' => $cargo->cargo_id
                ], 2);
                event(new CargoUpdatedEvent($cargo, $usersIDSForEvent));
            } catch (Throwable $th) {
            }
            $user = auth()->user();
            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Cargo'
            ], 'ListingUpdatedByUser');
            $cargo = Cargo::where('cargo_id', $request->get('cargo_id'))->first();
            $matches = app(MatchingService::class)->matchVesselsForCargo($cargo, false);

            return Helper::apiResponse(true, 'Cargo updated successfully!', [
                'cargo_id' => $request->get('cargo_id'),
                'updated' => $cargo,
                'matches' => $matches,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        try {
            $rules = [
                'cargo_id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $cargo = Cargo::where('cargo_id', $request->get('cargo_id'))->first();

            if (empty($cargo)) {
                return Helper::apiResponse(false, 'Cargo not found!');
            }

            $cargo->delete();
            Helper::markChatTabIsDeleted($cargo->cargo_id);

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForCargoSearch($cargo);
                Helper::createNotifications($usersIDSForEvent, 'Cargo Deleted', [
                    'action' => 'deleted',
                    'broker' => '<strong>' . $cargo->posted_by->name . ' ' . $cargo->posted_by->last_name . '</strong>',
                    'company' => $cargo->company->company_name,
                    'item_id' => $cargo->cargo_id
                ], 2);
                event(new CargoDeletedEvent($cargo, $usersIDSForEvent));
            } catch (Throwable $th) {
            }
            $user = auth()->user();
            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Cargo'
            ], 'ListingDeletedByUser');
            return Helper::apiResponse(true, 'Cargo deleted successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function updates(Request $request)
    {
        try {
            $limit = 5;
            $requestedLimit = $request->get('limit');
            $updates = Cargo::with(['company'])->select($this->QUERY_COLUMNS)->where('laycan_date_to', '>=', now())->orderBy('created_at', 'desc');
            if (intval($requestedLimit) != 0) {
                if ($requestedLimit != -1) {
                    $updates->limit($requestedLimit);
                }
            } else {
                $updates->limit($limit);
            }
            $updates = $updates->get();
            return Helper::apiResponse(true, 'Cargo updates fetched!', [
                'updates' => $updates,
                'count' => count($updates)
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }


    public function paginated_updates(Request $request)
    {
        try {
            if ($request->type == "all") return Helper::apiResponse(true, "All results fetched", [
                "all" => Cargo::with(['company'])->where('laycan_date_to', '>=', now())->orderBy('created_at', 'desc')->get()
            ], 200);

            $perPage = intval($request->get('perPage', 10));
            $sortColumn = $request->get('sortColumn', 'created_at');
            $sortDir = strtolower($request->get('sortDir', 'desc'));
            $search = $request->get('search', null);

            // Get all column names dynamically
            $table = (new Cargo)->getTable();
            $columns = Schema::getColumnListing($table);

            // Ensure sorting is valid
            if (!in_array($sortColumn, $columns)) {
                $sortColumn = 'created_at';
            }

            if (!in_array($sortDir, ['asc', 'desc'])) {
                $sortDir = 'desc';
            }

            // Build query
            $q = Cargo::with(['company']);

            if ($request->has('ids') && is_array($request->get('ids'))) {
                $q->whereIn('cargo_id', $request->get('ids'));
            }

            // Apply search filter across all columns
            if (!empty($search)) {
                $q->where(function ($query) use ($search, $columns) {
                    foreach ($columns as $column) {
                        $query->orWhere($column, 'LIKE', "%{$search}%");
                    }
                    $query->searchByRegionName($search);
                    $query->searchByCountryName($search);
                    $query->searchByPortName($search);
                    $query->searchByCargoTypes($search);
                });
            }

            $q->where('laycan_date_to', '>=', now());

            // Columns that need numeric sorting
            $castAsNumeric = ['quantity'];

            // Apply sorting
            if (in_array($sortColumn, $castAsNumeric)) {
                $q->orderByRaw("CAST(`$sortColumn` AS UNSIGNED) $sortDir");
            } else {
                $q->orderBy($sortColumn, $sortDir);
            }

            // Apply pagination
            $updates = $q->paginate($perPage > 0 ? $perPage : 10)
                ->onEachSide(1);

            return Helper::apiResponse(true, 'Cargo updates fetched!', [
                'updates' => $updates,
            ], 200);
        } catch (QueryException $e) {
            return Helper::apiResponse(false, 'Database Error: ' . $e->getMessage());
        } catch (Throwable $th) {
            return Helper::apiResponse(false, 'Unexpected Error: ' . $th->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $user = auth()->user();

            // Validation rules
            $rules = [
                'listing' => 'required|max:255',
                'file_type' => 'required|max:255',
                'export_type' => 'required|max:255',
            ];
            $validator = Validator::make($request->all(), $rules);

            // Validation error response
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            // Supported export types
            $exportables = ['latest', 'user', 'company'];
            $listing = $request->get('listing');

            // Check if listing is valid
            if (!in_array($listing, $exportables)) {
                return Helper::apiResponse(false, 'Invalid listing type.');
            }

            $exportData = [];

            // Handle different listing types
            if ($listing == 'latest') {
                // $request->merge(['limit' => 20]);
                $exportPaginatedData = self::paginated_updates($request)->getData();
                if (isset($exportPaginatedData->data->updates->data)) {
                    $exportData = $exportPaginatedData->data->updates->data;
                }
            } else if ($listing == 'user') {
                $exportData = self::index($request)->getData()->data->list;
            } else if ($listing == 'company') {
                $company = $user->company;

                // Ensure the user has an associated company
                if (!$company) {
                    return Helper::apiResponse(false, 'No company associated with this user.');
                }

                $exportData = $company->cargos;

                // Check if cargos are available
                if (!$exportData || !$exportData->count()) {
                    return Helper::apiResponse(false, 'No records are available for export');
                }
            }

            // Check if export data is valid and not empty
            if ((!is_array($exportData) || !count($exportData)) && $listing != 'company') {
                return Helper::apiResponse(false, 'No records are available for export');
            }

            // Prepare for file export
            $toExport = new CargoExport($exportData);
            $exportType = $request->get('export_type');
            $fileType = $request->get('file_type');

            // Determine file extension
            $fileName = 'cargo_export_' . now()->format('Y_m_d_H_i_s');
            $exportExtension = \Maatwebsite\Excel\Excel::XLSX;

            if ($fileType == 'csv') {
                $fileName .= '.csv';
                $exportExtension = \Maatwebsite\Excel\Excel::CSV;
            } else {
                $fileName .= '.xlsx';
            }

            // Generate Excel download
            $excelGen = Excel::download($toExport, $fileName, $exportExtension);

            // Handle export type: Download or Email
            if ($exportType == 'download') {
                return $excelGen;
            } else if ($exportType == 'email') {
                if (!empty($user->email)) {
                    Mail::send([], [], function ($message) use ($user, $excelGen, $fileName) {
                        $message->from('exports@shipsearch.com');
                        $message->to($user->email);
                        $message->subject('Ship Search | Export');
                        $message->text('Your Searchsearch export is ready. Please see the attachment.');
                        $message->attach($excelGen->getFile(), ['as' => $fileName]);
                    });
                    return Helper::apiResponse(true, 'Export email sent!', [], 200);
                }
                return Helper::apiResponse(false, 'Email export not available.');
            }

            return Helper::apiResponse(false, 'Unable to export.');
        } catch (Throwable $th) {
            // Error handling
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}

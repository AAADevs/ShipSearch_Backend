<?php

namespace App\Http\Controllers\v1;

use App\Events\CargoAddedEvent;
use App\Events\CargoDeletedEvent;
use App\Events\CargoUpdatedEvent;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\v1\Cargo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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
        'user_basic_trial' => [
            'id',
            'cargo_id',
            'cargo_type_id',
            'laycan_date_from',
            'laycan_date_to',
            'loading_region_ids',
            'loading_country_ids',
            'loading_port_ids',
            'discharge_region_ids',
            'discharge_country_ids',
            'discharge_port_ids',
            'max_height',
            'max_height_unit_id',
            'max_loa',
            'max_loa_unit_id',
            'stowage_factor',
            'stowage_factor_unit_id',
            'commission',
            'quantity',
            'quantity_unit_id',
            'gear_lifting_capacity',
            'gear_lifting_capacity_unit_id',
            'loading_rate',
            'loading_rate_unit_id',
            'dispatch_rate',
            'dispatch_rate_unit_id',
            'over_age',
            'loading_equipment_required',
            'discharge_equipment_required',
            'combinable_cargo',
            'hazmat',
            'loading_equipment_notes',
            'discharge_equipment_notes',
            'notes',
            'created_at',
            'updated_at',
            // 'posted_by_id',
            'loading_rate_unit_id_time',
            'dispatch_rate_unit_id_time',
            'company_id'
        ],
        'user_basic' => [
            '*'
        ],
        'user_standard' => [
            '*'
        ],
        'user_premium' => [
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
    public function index()
    {
        try {
            $list = auth()->user()->cargos;
            return Helper::apiResponse(true, 'Fetched!', [
                'list' => $list
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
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
            }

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
            if ($userCargosCount) {
                if ($userCargosCount > 0 && $this->USER_ROLE == 'user_basic_trial') {
                    return Helper::apiResponse(false, 'Sorry! you can only add one cargo during trial. For further details contact ShipSearch.');
                } else if ($this->USER_ROLE == 'user_basic') {
                    $userCargosMonthCount = $user->cargos()->where(
                        'created_at',
                        '>=',
                        Carbon::now()->subMonth()->toDateTimeString()
                    )->count();
                    if ($userCargosMonthCount >= 10) {
                        return Helper::apiResponse(false, 'Sorry! your monthly add cargo limit has been exceeded. For further details contact ShipSearch.');
                    }
                }
            }



            if ($user) {
                $posted_by_id = $user->id;
            } else {
                return Helper::apiResponse(false, 'Unable to add new cargo entry. Authentication error occured.');
            }

            $total_entries = Cargo::count();
            $uuid = Helper::paddedStrGenerator('cargo', $total_entries);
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

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForCargoSearch($created);
                Helper::createNotifications($usersIDSForEvent, 'Cargo Added', [
                    'action' => 'added',
                    'broker' => $created->posted_by->name . ' ' . $created->posted_by->last_name,
                    'company' => $created->company->company_name,
                ], 2);
                event(new CargoAddedEvent($created, $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            return Helper::apiResponse(true, 'Cargo added successfully!', ['created' => $created], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cargo $cargo)
    {
        //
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
                    'broker' => $cargo->posted_by->name . ' ' . $cargo->posted_by->last_name,
                    'company' => $cargo->company->company_name,
                ], 2);
                event(new CargoUpdatedEvent($cargo, $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            return Helper::apiResponse(true, 'Cargo updated successfully!', [
                'cargo_id' => $request->get('cargo_id')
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

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForCargoSearch($cargo);
                Helper::createNotifications($usersIDSForEvent, 'Cargo Deleted', [
                    'action' => 'deleted',
                    'broker' => $cargo->posted_by->name . ' ' . $cargo->posted_by->last_name,
                    'company' => $cargo->company->company_name,
                ], 2);
                event(new CargoDeletedEvent($cargo, $usersIDSForEvent));
            } catch (Throwable $th) {
            }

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
            $updates = Cargo::with(['company'])->select($this->QUERY_COLUMNS)->orderBy('created_at', 'desc');
            if (intval($requestedLimit) != 0) {
                if ($requestedLimit != -1) {
                    $updates->limit($requestedLimit);
                }
            } else {
                $updates->limit($limit);
            }
            $updates = $updates->get();
            return Helper::apiResponse(true, 'Cargo updates fetched!', [
                'updates' => $updates
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}

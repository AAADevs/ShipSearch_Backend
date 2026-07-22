<?php

namespace App\Http\Controllers;

use App\Events\SaleAddedEvent;
use App\Events\SaleDeletedEvent;
use App\Events\SaleUpdatedEvent;
use App\Exports\VesselForSaleExport;
use App\Helpers\Helper;
use App\Models\SalesPurchase;
use App\Http\Controllers\Controller;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\FavouriteEntry;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class SalesPurchaseController extends Controller
{
    const SALES_COLUMN = [
        'guest' => [
            'id',
            'vessel_sale_id',
            'created_at',
            'vessel_type_id',
            'dwt',
            'dwt_unit_id',
            'date_available',
            'last_operation_date',
            'region_id',
            'country_id',
            'port_id',
            'built_year',
            'price',
            'price_unit_id',
            'company_id'
        ],
        'beginner_role' => [
            'id',
            'vessel_sale_id',
            'created_at',
            'vessel_type_id',
            'dwt',
            'dwt_unit_id',
            'date_available',
            'last_operation_date',
            'region_id',
            'country_id',
            'port_id',
            'built_year',
            'price',
            'price_unit_id',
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

    protected $QUERY_COLUMNS = self::SALES_COLUMN['guest'];
    protected $USER_ROLE = 'guest';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->USER_ROLE = Helper::getUserRole(auth()->user());
            $this->QUERY_COLUMNS = self::SALES_COLUMN[$this->USER_ROLE];
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // Get all column names of the sales_purchases table
            $columns = Schema::getColumnListing('sales_purchases');

            // Get sort_by and sort_order from request
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            // Validate inputs
            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }

            // Get the records
            $list = auth()->user()->salespurchases()
                ->orderBy($sortBy, $sortOrder)
                ->get();

            return Helper::apiResponse(true, 'Fetched!', [
                'list' => $list,
                'available_columns' => $columns, // optional: useful for frontend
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
                // 'vessel_sale_id' => 'required',
                'region_id' => 'required|max:255',
                'country_id' => 'nullable|max:255',
                'port_id' => 'nullable|max:255',
                'vessel_type_id' => 'required|max:255',
                'date_available' => 'required|max:255',
                'last_operation_date' => 'nullable|max:255',
                'built_year' => 'required|digits:4',
                'last_dd' => 'nullable|max:255',
                'last_ss' => 'nullable|max:255',
                'classification' => 'nullable|max:10',
                'dwt' => 'required|digits_between:1,6',
                'light_weight' => 'nullable|digits_between:1,6',
                'main_engine' => 'nullable|max:10',
                'aux_engines' => 'nullable|max:10',
                'ifo_consumption_empty' => 'nullable|digits_between:1,4',
                'ifo_consumption_empty_unit_id' => 'nullable|digits_between:1,3',
                'ifo_consumption_laden' => 'nullable|digits_between:1,4',
                'ifo_consumption_laden_unit_id' => 'nullable|digits_between:1,3',
                'ifo_consumption_port' => 'nullable|digits_between:1,4',
                'ifo_consumption_port_unit_id' => 'nullable|digits_between:1,3',
                'mgo_consumption_empty' => 'nullable|digits_between:1,4',
                'mgo_consumption_empty_unit_id' => 'nullable|digits_between:1,3',
                'mgo_consumption_laden' => 'nullable|digits_between:1,4',
                'mgo_consumption_laden_unit_id' => 'nullable|digits_between:1,3',
                'mgo_consumption_port' => 'nullable|digits_between:1,4',
                'mgo_consumption_port_unit_id' => 'nullable|digits_between:1,3',
                'bow_thruster' => 'boolean|nullable',
                'bwts' => 'boolean|nullable',
                'gears' => 'nullable|max:10',
                'propellers' => 'nullable|max:10',
                'cargo_capacity' => 'nullable|digits_between:1,6',
                'grain_capacity' => 'nullable|digits_between:1,6',
                'grain_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bale_capacity' => 'nullable|digits_between:1,6',
                'bale_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity' => 'nullable|digits_between:1,5',
                'bunker_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_unit_gal_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_two' => 'nullable|digits_between:1,5',
                'bunker_capacity_two_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_two_unit_gal_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_three' => 'nullable|digits_between:1,5',
                'bunker_capacity_three_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_three_unit_gal_id' => 'nullable|digits_between:1,3',
                'speed_ballast' => 'nullable|digits_between:1,2',
                'speed_ballast_unit_id' => 'nullable|digits_between:1,3',
                'speed_laden' => 'nullable|digits_between:1,2',
                'speed_laden_unit_id' => 'nullable|digits_between:1,3',
                'gross_tonnage' => 'nullable|digits_between:1,6',
                'gross_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'net_tonnage' => 'nullable|digits_between:1,6',
                'net_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'loa_max' => 'nullable|digits_between:1,3',
                'loa_max_unit_id' => 'nullable|digits_between:1,3',
                'beam_max' => 'nullable|digits_between:1,2',
                'beam_max_unit_id' => 'nullable|digits_between:1,3',
                'summer_draft' => 'nullable|between:1,2',
                'summer_draft_unit_id' => 'nullable|digits_between:1,3',
                'fresh_water_draft' => 'nullable|between:1,2',
                'fresh_water_draft_unit_id' => 'nullable|digits_between:1,3',
                'holds' => 'nullable|digits_between:1,2',
                'hatch' => 'nullable|digits_between:1,2',
                'cover_type' => 'nullable|max:10',
                'price' => 'nullable|between:0,999999999',
                'price_unit_id' => 'nullable|digits_between:1,3',
                'in_service' => 'nullable|boolean|nullable',
                'additional_notes' => 'max:2000',
                'dwt_unit_id' => 'nullable|max:255',
                'cargo_capacity_unit_id' => 'nullable|max:255',
                'light_weight_unit_id' => 'nullable|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $posted_by_id = null;

            $userSalesCount = $user->salespurchases()->count();
            // if ($userSalesCount) {
            //     $userSalesMonthCount = $user->salespurchases()->where(
            //         'created_at',
            //         '>=',
            //         Carbon::now()->subMonth()->toDateTimeString()
            //     )->count();
            //     if ($userSalesMonthCount >= 5 && $this->USER_ROLE != 'beginner_role') {
            //         return Helper::apiResponse(false, 'Sorry! your monthly add vessel for sale limit has been exceeded. For further details contact ShipSearch.');
            //     } else if ($userSalesMonthCount >= 20 && $this->USER_ROLE != 'intermediate_role') {
            //         return Helper::apiResponse(false, 'Sorry! your monthly add vessel for sale limit has been exceeded. For further details contact ShipSearch.');
            //     }
            // }

            if ($user) {
                $posted_by_id = $user->id;
            } else {
                return Helper::apiResponse(false, 'Unable to add new entry. Authentication error occured.');
            }

            $isFav = $request->get('favourite');
            if ($isFav == 1) {
                $fav_counts = FavouriteEntry::where([['user_id', $posted_by_id], ['type', 3]])->count();
                if ($fav_counts >= 10) return Helper::apiResponse(false, 'Unable to add to favourite. Limit exceeded.');
            }

            $total_entries = SalesPurchase::count();
            $uuid = Helper::paddedStrGenerator('sale');
            $vessel_data = [
                'vessel_sale_id' => $uuid,
                'region_id' => $request->get('region_id'),
                'country_id' => $request->get('country_id'),
                'port_id' => $request->get('port_id'),
                'vessel_type_id' => $request->get('vessel_type_id'),
                'date_available' => $request->get('date_available'),
                'last_operation_date' => $request->get('last_operation_date'),
                'built_year' => $request->get('built_year'),
                'last_dd' => $request->get('last_dd'),
                'last_ss' => $request->get('last_ss'),
                'classification' => $request->get('classification'),
                'dwt' => $request->get('dwt'),
                'light_weight' => $request->get('light_weight'),
                'main_engine' => $request->get('main_engine'),
                'aux_engines' => $request->get('aux_engines'),
                'ifo_consumption_empty' => $request->get('ifo_consumption_empty'),
                'ifo_consumption_empty_unit_id' => $request->get('ifo_consumption_empty_unit_id'),
                'ifo_consumption_laden' => $request->get('ifo_consumption_laden'),
                'ifo_consumption_laden_unit_id' => $request->get('ifo_consumption_laden_unit_id'),
                'ifo_consumption_port' => $request->get('ifo_consumption_port'),
                'ifo_consumption_port_unit_id' => $request->get('ifo_consumption_port_unit_id'),
                'mgo_consumption_empty' => $request->get('mgo_consumption_empty'),
                'mgo_consumption_empty_unit_id' => $request->get('mgo_consumption_empty_unit_id'),
                'mgo_consumption_laden' => $request->get('mgo_consumption_laden'),
                'mgo_consumption_laden_unit_id' => $request->get('mgo_consumption_laden_unit_id'),
                'mgo_consumption_port' => $request->get('mgo_consumption_port'),
                'mgo_consumption_port_unit_id' => $request->get('mgo_consumption_port_unit_id'),
                'bow_thruster' => $request->get('bow_thruster'),
                'bwts' => $request->get('bwts'),
                'gears' => $request->get('gears'),
                'propellers' => $request->get('propellers'),
                'cargo_capacity' => $request->get('cargo_capacity'),
                'grain_capacity' => $request->get('grain_capacity'),
                'grain_capacity_unit_id' => $request->get('grain_capacity_unit_id'),
                'bale_capacity' => $request->get('bale_capacity'),
                'bale_capacity_unit_id' => $request->get('bale_capacity_unit_id'),
                'bunker_capacity' => $request->get('bunker_capacity'),
                'bunker_capacity_unit_id' => $request->get('bunker_capacity_unit_id'),
                'bunker_capacity_unit_gal_id' => $request->get('bunker_capacity_unit_gal_id'),
                'bunker_capacity_two' => $request->get('bunker_capacity_two'),
                'bunker_capacity_two_unit_id' => $request->get('bunker_capacity_two_unit_id'),
                'bunker_capacity_two_unit_gal_id' => $request->get('bunker_capacity_two_unit_gal_id'),
                'bunker_capacity_three' => $request->get('bunker_capacity_three'),
                'bunker_capacity_three_unit_id' => $request->get('bunker_capacity_three_unit_id'),
                'bunker_capacity_three_unit_gal_id' => $request->get('bunker_capacity_three_unit_gal_id'),
                'speed_ballast' => $request->get('speed_ballast'),
                'speed_ballast_unit_id' => $request->get('speed_ballast_unit_id'),
                'speed_laden' => $request->get('speed_laden'),
                'speed_laden_unit_id' => $request->get('speed_laden_unit_id'),
                'gross_tonnage' => $request->get('gross_tonnage'),
                'gross_tonnage_unit_id' => $request->get('gross_tonnage_unit_id'),
                'net_tonnage' => $request->get('net_tonnage'),
                'net_tonnage_unit_id' => $request->get('net_tonnage_unit_id'),
                'loa_max' => $request->get('loa_max'),
                'loa_max_unit_id' => $request->get('loa_max_unit_id'),
                'beam_max' => $request->get('beam_max'),
                'beam_max_unit_id' => $request->get('beam_max_unit_id'),
                'summer_draft' => $request->get('summer_draft'),
                'summer_draft_unit_id' => $request->get('summer_draft_unit_id'),
                'fresh_water_draft' => $request->get('fresh_water_draft'),
                'fresh_water_draft_unit_id' => $request->get('fresh_water_draft_unit_id'),
                'holds' => $request->get('holds'),
                'hatch' => $request->get('hatch'),
                'cover_type' => $request->get('cover_type'),
                'price' => $request->get('price'),
                'price_unit_id' => $request->get('price_unit_id'),
                'in_service' => $request->get('in_service'),
                'additional_notes' => $request->get('additional_notes'),
                'posted_by_id' => $posted_by_id,
                'dwt_unit_id' => $request->get('dwt_unit_id'),
                'cargo_capacity_unit_id' => $request->get('cargo_capacity_unit_id'),
                'light_weight_unit_id' => $request->get('light_weight_unit_id'),
                'company_id' => $user->company_id
            ];

            if ($request->has('vessel_image') && !empty($request->get('vessel_image'))) {
                $images = $request->input('vessel_image'); // image base64 encoded
                if (count($images)) {
                    $images_names = [];
                    $allowedExtensions = ['png', 'jpg', 'jpeg'];
                    foreach ($images as $image) {
                        $uuidImage = Str::uuid();
                        preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                        if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                            $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                            $image = str_replace(' ', '+', $image);
                            $imageName = $uuid . '_' . $uuidImage . '.' . $image_extension[1]; //generating unique file name;
                            Storage::disk('public')->put("/salespurchase/" . $imageName, base64_decode($image));
                            $images_names[] = url('/storage/salespurchase/' . $imageName);
                        } else {
                            return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                        }
                    }

                    if (!empty($images_names)) {
                        $vessel_data['image_urls'] = implode(',', $images_names);
                    }
                }
            }

            $created = SalesPurchase::create($vessel_data);

            if ($isFav == 1) {
                FavouriteEntry::create([
                    'user_id' => $user->id,
                    'type' => 3,
                    'payload' => json_encode($created)
                ]);
            }

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForSalesSearch($created);
                Helper::createNotifications($usersIDSForEvent, 'Vessel For Sale Added', [
                    'action' => 'added',
                    'broker' => '<strong>' . $created->posted_by->name . ' ' . $created->posted_by->last_name . '</strong>',
                    'company' => $created->company->company_name,
                    'item_id' => $created->vessel_sale_id
                ], 4);
                event(new SaleAddedEvent($created, $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Vessel For Sale'
            ], 'ListingAddedByUser');

            return Helper::apiResponse(true, 'Sales & purchase added successfully!', ['created' => $created], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Display the specified sales/purchase by UUID (id) or business id (SID-...).
     */
    public function show(string $id)
    {
        try {
            if (empty($id)) {
                return Helper::apiResponse(false, 'Sales ID is required');
            }

            $sale = SalesPurchase::with(['company'])
                ->select($this->QUERY_COLUMNS)
                ->where(function ($query) use ($id) {
                    $query->where('id', $id)->orWhere('vessel_sale_id', $id);
                })
                ->first();

            if (empty($sale)) {
                return Helper::apiResponse(false, 'Sales record not found', [], 404);
            }

            return Helper::apiResponse(true, 'Sales details fetched', [
                'sale' => $sale,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SalesPurchase $salesPurchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $rules = [
                'vessel_sale_id' => 'required|max:255',
                'region_id' => 'required|max:255',
                'country_id' => 'nullable|max:255',
                'port_id' => 'nullable|max:255',
                'vessel_type_id' => 'required|max:255',
                'date_available' => 'required|max:255',
                'last_operation_date' => 'nullable|max:255',
                'built_year' => 'required|digits:4',
                'last_dd' => 'nullable|max:255',
                'last_ss' => 'nullable|max:255',
                'classification' => 'nullable|max:10',
                'dwt' => 'required|digits_between:1,6',
                'light_weight' => 'nullable|digits_between:1,6',
                'main_engine' => 'nullable|max:10',
                'aux_engines' => 'nullable|max:10',
                'ifo_consumption_empty' => 'nullable|digits_between:1,4',
                'ifo_consumption_empty_unit_id' => 'nullable|digits_between:1,3',
                'ifo_consumption_laden' => 'nullable|digits_between:1,4',
                'ifo_consumption_laden_unit_id' => 'nullable|digits_between:1,3',
                'ifo_consumption_port' => 'nullable|digits_between:1,4',
                'ifo_consumption_port_unit_id' => 'nullable|digits_between:1,3',
                'mgo_consumption_empty' => 'nullable|digits_between:1,4',
                'mgo_consumption_empty_unit_id' => 'nullable|digits_between:1,3',
                'mgo_consumption_laden' => 'nullable|digits_between:1,4',
                'mgo_consumption_laden_unit_id' => 'nullable|digits_between:1,3',
                'mgo_consumption_port' => 'nullable|digits_between:1,4',
                'mgo_consumption_port_unit_id' => 'nullable|digits_between:1,3',
                'bow_thruster' => 'boolean|nullable',
                'bwts' => 'boolean|nullable',
                'gears' => 'nullable|max:10',
                'propellers' => 'nullable|max:10',
                'cargo_capacity' => 'nullable|digits_between:1,6',
                'grain_capacity' => 'nullable|digits_between:1,6',
                'grain_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bale_capacity' => 'nullable|digits_between:1,6',
                'bale_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity' => 'nullable|digits_between:1,5',
                'bunker_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_unit_gal_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_two' => 'nullable|digits_between:1,5',
                'bunker_capacity_two_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_two_unit_gal_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_three' => 'nullable|digits_between:1,5',
                'bunker_capacity_three_unit_id' => 'nullable|digits_between:1,3',
                'bunker_capacity_three_unit_gal_id' => 'nullable|digits_between:1,3',
                'speed_ballast' => 'nullable|digits_between:1,2',
                'speed_ballast_unit_id' => 'nullable|digits_between:1,3',
                'speed_laden' => 'nullable|digits_between:1,2',
                'speed_laden_unit_id' => 'nullable|digits_between:1,3',
                'gross_tonnage' => 'nullable|digits_between:1,6',
                'gross_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'net_tonnage' => 'nullable|digits_between:1,6',
                // 'net_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'loa_max' => 'nullable|digits_between:1,4',
                'loa_max_unit_id' => 'nullable|digits_between:1,3',
                'beam_max' => 'nullable|digits_between:1,4',
                'beam_max_unit_id' => 'nullable|digits_between:1,3',
                'summer_draft' => 'nullable|between:1,5',
                'summer_draft_unit_id' => 'nullable|digits_between:1,3',
                'fresh_water_draft' => 'nullable|between:1,5',
                'fresh_water_draft_unit_id' => 'nullable|digits_between:1,3',
                'holds' => 'nullable|digits_between:1,2',
                'hatch' => 'nullable|digits_between:1,2',
                'cover_type' => 'nullable|max:10',
                'price' => 'nullable|between:0,999999999',
                'price_unit_id' => 'nullable|digits_between:1,3',
                'in_service' => 'nullable|boolean|nullable',
                'additional_notes' => 'max:2000',
                'dwt_unit_id' => 'nullable|max:255',
                'cargo_capacity_unit_id' => 'nullable|max:255',
                'light_weight_unit_id' => 'nullable|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            if (!auth()->check()) {
                return Helper::apiResponse(false, 'Unable to update. Authentication error occured.');
            }

            $vessel_sale = SalesPurchase::where('vessel_sale_id', $request->get('vessel_sale_id'))->first();

            if (empty($vessel_sale)) {
                return Helper::apiResponse(false, 'Item not found!');
            }

            $vessel_data = [
                'region_id' => $request->get('region_id'),
                'country_id' => $request->get('country_id'),
                'port_id' => $request->get('port_id'),
                'vessel_type_id' => $request->get('vessel_type_id'),
                'date_available' => $request->get('date_available'),
                'last_operation_date' => $request->get('last_operation_date'),
                'built_year' => $request->get('built_year'),
                'last_dd' => $request->get('last_dd'),
                'last_ss' => $request->get('last_ss'),
                'classification' => $request->get('classification'),
                'dwt' => $request->get('dwt'),
                'light_weight' => $request->get('light_weight'),
                'main_engine' => $request->get('main_engine'),
                'aux_engines' => $request->get('aux_engines'),
                'ifo_consumption_empty' => $request->get('ifo_consumption_empty'),
                'ifo_consumption_empty_unit_id' => $request->get('ifo_consumption_empty_unit_id'),
                'ifo_consumption_laden' => $request->get('ifo_consumption_laden'),
                'ifo_consumption_laden_unit_id' => $request->get('ifo_consumption_laden_unit_id'),
                'ifo_consumption_port' => $request->get('ifo_consumption_port'),
                'ifo_consumption_port_unit_id' => $request->get('ifo_consumption_port_unit_id'),
                'mgo_consumption_empty' => $request->get('mgo_consumption_empty'),
                'mgo_consumption_empty_unit_id' => $request->get('mgo_consumption_empty_unit_id'),
                'mgo_consumption_laden' => $request->get('mgo_consumption_laden'),
                'mgo_consumption_laden_unit_id' => $request->get('mgo_consumption_laden_unit_id'),
                'mgo_consumption_port' => $request->get('mgo_consumption_port'),
                'mgo_consumption_port_unit_id' => $request->get('mgo_consumption_port_unit_id'),
                'bow_thruster' => $request->get('bow_thruster'),
                'bwts' => $request->get('bwts'),
                'gears' => $request->get('gears'),
                'propellers' => $request->get('propellers'),
                'cargo_capacity' => $request->get('cargo_capacity'),
                'grain_capacity' => $request->get('grain_capacity'),
                'grain_capacity_unit_id' => $request->get('grain_capacity_unit_id'),
                'bale_capacity' => $request->get('bale_capacity'),
                'bale_capacity_unit_id' => $request->get('bale_capacity_unit_id'),
                'bunker_capacity' => $request->get('bunker_capacity'),
                'bunker_capacity_unit_id' => $request->get('bunker_capacity_unit_id'),
                'bunker_capacity_unit_gal_id' => $request->get('bunker_capacity_unit_gal_id'),
                'bunker_capacity_two' => $request->get('bunker_capacity_two'),
                'bunker_capacity_two_unit_id' => $request->get('bunker_capacity_two_unit_id'),
                'bunker_capacity_two_unit_gal_id' => $request->get('bunker_capacity_two_unit_gal_id'),
                'bunker_capacity_three' => $request->get('bunker_capacity_three'),
                'bunker_capacity_three_unit_id' => $request->get('bunker_capacity_three_unit_id'),
                'bunker_capacity_three_unit_gal_id' => $request->get('bunker_capacity_three_unit_gal_id'),
                'speed_ballast' => $request->get('speed_ballast'),
                'speed_ballast_unit_id' => $request->get('speed_ballast_unit_id'),
                'speed_laden' => $request->get('speed_laden'),
                'speed_laden_unit_id' => $request->get('speed_laden_unit_id'),
                'gross_tonnage' => $request->get('gross_tonnage'),
                'gross_tonnage_unit_id' => $request->get('gross_tonnage_unit_id'),
                'net_tonnage' => $request->get('net_tonnage'),
                'net_tonnage_unit_id' => $request->get('net_tonnage_unit_id'),
                'loa_max' => $request->get('loa_max'),
                'loa_max_unit_id' => $request->get('loa_max_unit_id'),
                'beam_max' => $request->get('beam_max'),
                'beam_max_unit_id' => $request->get('beam_max_unit_id'),
                'summer_draft' => $request->get('summer_draft'),
                'summer_draft_unit_id' => $request->get('summer_draft_unit_id'),
                'fresh_water_draft' => $request->get('fresh_water_draft'),
                'fresh_water_draft_unit_id' => $request->get('fresh_water_draft_unit_id'),
                'holds' => $request->get('holds'),
                'hatch' => $request->get('hatch'),
                'cover_type' => $request->get('cover_type'),
                'price' => $request->get('price'),
                'price_unit_id' => $request->get('price_unit_id'),
                'in_service' => $request->get('in_service'),
                'additional_notes' => $request->get('additional_notes'),
                'dwt_unit_id' => $request->get('dwt_unit_id'),
                'cargo_capacity_unit_id' => $request->get('cargo_capacity_unit_id'),
                'light_weight_unit_id' => $request->get('light_weight_unit_id'),
            ];

            if ($request->has('vessel_image') && !empty($request->get('vessel_image'))) {
                $images = $request->input('vessel_image'); // image base64 encoded
                if (count($images)) {
                    $images_names = $vessel_sale->image_urls ? explode(',', $vessel_sale->image_urls) : [];
                    $allowedExtensions = ['png', 'jpg', 'jpeg'];
                    foreach ($images as $image) {
                        $uuid = Str::uuid();
                        preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                        if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                            $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                            $image = str_replace(' ', '+', $image);
                            $imageName = $request->get('vessel_sale_id') . '_' . $uuid . '.' . $image_extension[1]; //generating unique file name;
                            Storage::disk('public')->put("/salespurchase/" . $imageName, base64_decode($image));
                            $images_names[] = url('/storage/salespurchase/' . $imageName);
                        } else {
                            return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                        }
                    }

                    if (!empty($images_names)) {
                        $vessel_data['image_urls'] = implode(',', $images_names);
                    }
                }
            }

            $vessel_sale->update($vessel_data);

            // event trigger
            try {
                $vessel_sale = SalesPurchase::where('vessel_sale_id', $request->get('vessel_sale_id'))->first();
                $usersIDSForEvent = Helper::getMatchedUsersForSalesSearch($vessel_sale);
                Helper::createNotifications($usersIDSForEvent, 'Vessel For Sale Updated', [
                    'action' => 'updated',
                    'broker' => '<strong>' . $vessel_sale->posted_by->name . ' ' . $vessel_sale->posted_by->last_name . '</strong>',
                    'company' => $vessel_sale->company->company_name,
                    'item_id' => $vessel_sale->vessel_sale_id
                ], 4);
                event(new SaleUpdatedEvent($vessel_sale, $usersIDSForEvent));
            } catch (Throwable $th) {
            }
            $user = auth()->user();
            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Vessel For Sale'
            ], 'ListingUpdatedByUser');
            $vessel_sale = SalesPurchase::where('vessel_sale_id', $request->get('vessel_sale_id'))->first();
            return Helper::apiResponse(true, 'Sales & purchase updated successfully!', [
                'vessel_sale_id' => $request->get('vessel_sale_id'),
                'updated' => $vessel_sale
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
                'vessel_sale_id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $vessel_sale = SalesPurchase::where('vessel_sale_id', $request->get('vessel_sale_id'))->first();

            if (empty($vessel_sale)) {
                return Helper::apiResponse(false, 'Item not found!');
            }

            $vessel_sale->delete();
            Helper::markChatTabIsDeleted($vessel_sale->vessel_sale_id);

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForSalesSearch($vessel_sale);
                Helper::createNotifications($usersIDSForEvent, 'Vessel For Sale Deleted', [
                    'action' => 'deleted',
                    'broker' => '<strong>' . $vessel_sale->posted_by->name . ' ' . $vessel_sale->posted_by->last_name . '</strong>',
                    'company' => $vessel_sale->company->company_name,
                    'item_id' => $vessel_sale->vessel_sale_id
                ], 4);
                event(new SaleDeletedEvent($vessel_sale, $usersIDSForEvent));
            } catch (Throwable $th) {
            }
            $user = auth()->user();
            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Vessel For Sale'
            ], 'ListingDeletedByUser');
            return Helper::apiResponse(true, 'Sales & purchase deleted successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function updates(Request $request)
    {
        try {
            $limit = 5;
            $requestedLimit = $request->get('limit');
            $updates = SalesPurchase::with(['company'])->select($this->QUERY_COLUMNS)->orderBy('created_at', 'desc');
            if (intval($requestedLimit) != 0) {
                if ($requestedLimit != -1) {
                    $updates->limit($requestedLimit);
                }
            } else {
                $updates->limit($limit);
            }
            $updates = $updates->get();
            return Helper::apiResponse(true, 'Sale purchase updates fetched!', [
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
                "all" => SalesPurchase::with(['company'])->orderBy('created_at', 'desc')->get()
            ], 200);

            $perPage = intval($request->get('perPage', 10));
            $sortColumn = $request->get('sortColumn', 'created_at');
            $sortDir = strtolower($request->get('sortDir', 'desc'));
            $search = $request->get('search', null);

            // Get all column names dynamically
            $table = (new SalesPurchase)->getTable();
            $columns = Schema::getColumnListing($table);

            // Ensure sorting is valid
            if (!in_array($sortColumn, $columns)) {
                $sortColumn = 'created_at';
            }

            if (!in_array($sortDir, ['asc', 'desc'])) {
                $sortDir = 'desc';
            }

            // Build query
            $q = SalesPurchase::with(['company'])->select($this->QUERY_COLUMNS);

            if ($request->has('ids') && is_array($request->get('ids'))) {
                $q->whereIn('vessel_sale_id', $request->get('ids'));
            }

            // Apply search filter across all columns
            if (!empty($search)) {
                $q->where(function ($query) use ($search, $columns) {
                    foreach ($columns as $column) {
                        if (!in_array($column, $this->QUERY_COLUMNS) && count($this->QUERY_COLUMNS) > 1) {
                            continue;
                        }
                        $query->orWhere($column, 'LIKE', "%{$search}%");
                    }
                    $query->searchByRegionName($search);
                    $query->searchByCountryName($search);
                    $query->searchByPortName($search);
                    $query->searchByVesselTypeName($search);
                });
            }

            // $q->where('date_available', '>=', now());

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

            return Helper::apiResponse(true, 'Charter updates fetched!', [
                'updates' => $updates,
            ], 200);
        } catch (QueryException $e) {
            return Helper::apiResponse(false, 'Database Error: ' . $e->getMessage());
        } catch (Throwable $th) {
            return Helper::apiResponse(false, 'Unexpected Error: ' . $th->getMessage());
        }
    }

    public function delete_image(Request $request)
    {
        try {
            $image_name = $request->get('image_name');
            $vessel_sale_id = $request->get('vessel_sale_id');

            if (empty($image_name) || !is_array($image_name)) {
                return Helper::apiResponse(false, 'Please provide images to delete!');
            } else if (empty($vessel_sale_id)) {
                return Helper::apiResponse(false, 'Please provide Sale purchase ID');
            }

            $sales = SalesPurchase::where('vessel_sale_id', $vessel_sale_id)->first();

            if (empty($sales)) {
                return Helper::apiResponse(false, 'Sale purchase not found');
            }

            $default_path =  public_path() . '/storage/salespurchase/';

            foreach ($image_name as $name) {
                $full_path = $default_path . $name;
                if (file_exists($full_path)) {
                    unlink($full_path);
                }
            }

            $sale_existing_images = $sales->image_urls ? explode(',', $sales->image_urls) : [];
            $updated_images = [];

            foreach ($sale_existing_images as $image) {
                $image_ex_name = substr($image, strrpos($image, '/') + 1);
                if (!in_array($image_ex_name, $image_name)) {
                    $updated_images[] = url('/storage/salespurchase/' . $image_ex_name);
                }
            }

            $sales->update([
                'image_urls' => !empty($updated_images) ? implode(',', $updated_images) : null
            ]);

            return Helper::apiResponse(true, 'Image deleted successfully!', [
                'image' => $image_name
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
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

                $exportData = $company->sales;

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
            $toExport = new VesselForSaleExport($exportData);
            $exportType = $request->get('export_type');
            $fileType = $request->get('file_type');

            // Determine file extension
            $fileName = 'vessel_for_sale_' . now()->format('Y_m_d_H_i_s');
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

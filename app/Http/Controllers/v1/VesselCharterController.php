<?php

namespace App\Http\Controllers\v1;

use App\Events\VesselAddedEvent;
use App\Events\VesselDeletedEvent;
use App\Events\VesselUpdatedEvent;
use App\Exports\CharterExport;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Jobs\MailerShipSearchQueueJob;
use App\Models\FavouriteEntry;
use App\Models\v1\VesselCharter;
use App\Services\Matching\MatchingService;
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

class VesselCharterController extends Controller
{
    const VESSEL_COLUMNS = [
        'guest' => [
            'id',
            'vessel_id',
            'created_at',
            'vessel_type_id',
            'charter_type_id',
            'dwt',
            'dwt_unit_id',
            'dwcc',
            'dwcc_unit_id',
            'laycan_date_from',
            'laycan_date_to',
            'loading_region_ids',
            'loading_country_ids',
            'loading_ports_ids',
            'discharge_region_ids',
            'discharge_country_ids',
            'discharge_ports_ids',
            'built_year',
            'company_id'
        ],
        'beginner_role' => [
            'id',
            'vessel_id',
            'created_at',
            'vessel_type_id',
            'charter_type_id',
            'dwt',
            'dwt_unit_id',
            'dwcc',
            'dwcc_unit_id',
            'laycan_date_from',
            'laycan_date_to',
            'loading_region_ids',
            'loading_country_ids',
            'loading_ports_ids',
            'discharge_region_ids',
            'discharge_country_ids',
            'discharge_ports_ids',
            'built_year',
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

    protected $QUERY_COLUMNS = self::VESSEL_COLUMNS['guest'];
    protected $USER_ROLE = 'guest';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->USER_ROLE = Helper::getUserRole(auth()->user());
            $this->QUERY_COLUMNS = self::VESSEL_COLUMNS[$this->USER_ROLE];
            return $next($request);
        });
    }


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // Get column names of the vessel_charters table
            $columns = Schema::getColumnListing('vessel_charters');

            // Read query params with fallbacks
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            // Validate sorting inputs
            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }

            // Fetch the listing with computed fields
            $list = auth()->user()->vesselcharters()
                ->selectRaw('
                *,
                IF(laycan_date_to < NOW(), 1, 0) AS is_present_and_passed,
                IF(DATE_ADD(laycan_date_from, INTERVAL 30 DAY) < NOW(), 1, 0) AS is_not_present_and_passed
            ')
                ->orderBy($sortBy, $sortOrder)
                ->get();

            return Helper::apiResponse(true, 'Fetched!', [
                'list' => $list,
                'available_columns' => $columns, // Optional for frontend filtering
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
                // 'vessel_id' => 'required',
                'vessel_name' => 'nullable|max:255',
                'laycan_date_from' => 'required|max:255',
                'laycan_date_to' => 'nullable|max:255',
                'loading_region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'loading_country_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'loading_ports_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'discharge_region_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'discharge_country_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'discharge_ports_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'vessel_type_id' => 'required|max:255',
                'charter_type_id' => 'required|max:255',
                'built_year' => 'nullable|digits:4',
                'imo_number' => 'nullable|digits_between:1,30',
                'call_sign' => 'nullable|max:15',
                'cargo_capacity' => 'nullable|digits_between:1,6',
                'gears' => 'nullable|max:10',
                'last_cargo' => 'nullable|max:30',
                'grain_capacity' => 'nullable|digits_between:1,6',
                'grain_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bale_capacity' => 'nullable|digits_between:1,6',
                'bale_capacity_unit_id' => 'nullable|digits_between:1,3',
                'lane_meters' => 'nullable|digits_between:1,6',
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
                'classed_by' => 'nullable|max:10',
                'p_and_i_club' => 'nullable|max:10',
                'dwt' => 'required|digits_between:1,6',
                'dwt_unit_id' => 'nullable|digits_between:1,3',
                'dwcc' => 'nullable|digits_between:1,6',
                'dwcc_unit_id' => 'nullable|digits_between:1,3',
                'speed_ballast' => 'nullable|digits_between:1,2',
                'speed_ballast_unit_id' => 'nullable|digits_between:1,3',
                'speed_laden' => 'nullable|digits_between:1,2',
                'speed_laden_unit_id' => 'nullable|digits_between:1,3',
                'gross_tonnage' => 'nullable|digits_between:1,6',
                'gross_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'net_tonnage' => 'nullable|digits_between:1,6',
                'net_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'loa_max' => 'nullable|digits_between:1,4',
                'loa_max_unit_id' => 'nullable|digits_between:1,3',
                'beam_max' => 'nullable|digits_between:1,4',
                'beam_max_unit_id' => 'nullable|digits_between:1,3',
                'summer_draft' => 'nullable|between:1,5',
                'summer_draft_unit_id' => 'nullable|digits_between:1,3',
                'fresh_water_draft' => 'nullable|between:1,5',
                'fresh_water_draft_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_20_ft' => 'nullable|digits_between:1,5',
                'container_capacity_20_ft_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_40_ft' => 'nullable|digits_between:1,5',
                'container_capacity_40_ft_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_40_hc' => 'nullable|digits_between:1,5',
                'container_capacity_40_hc_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_reefer' => 'nullable|digits_between:1,5',
                'container_capacity_reefer_unit_id' => 'nullable|digits_between:1,3',
                'additional_notes' => 'max:2000',
                'cargo_capacity_unit_id' => 'nullable|max:255',
                // 'commission' => 'required|max:15',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $posted_by_id = null;

            $userVesselCount = $user->vesselcharters()->count();
            // if ($userVesselCount) {
            //     $userVesselMonthCount = $user->vesselcharters()->where(
            //         'created_at',
            //         '>=',
            //         Carbon::now()->subMonth()->toDateTimeString()
            //     )->count();
            //     if ($userVesselMonthCount >= 5 && $this->USER_ROLE == 'beginner_role') {
            //         return Helper::apiResponse(false, 'Sorry! your monthly add vessel for charter limit has been exceeded. For further details contact ShipSearch.');
            //     } else if ($userVesselMonthCount >= 20 && $this->USER_ROLE == 'intermediate_role') {
            //         return Helper::apiResponse(false, 'Sorry! your monthly add vessel for charter limit has been exceeded. For further details contact ShipSearch.');
            //     }
            // }

            if ($user) {
                $posted_by_id = $user->id;
            } else {
                return Helper::apiResponse(false, 'Unable to add new vessel charter entry. Authentication error occured.');
            }

            $isFav = $request->get('favourite');
            if ($isFav == 1) {
                $fav_counts = FavouriteEntry::where([['user_id', $posted_by_id], ['type', 2]])->count();
                if ($fav_counts >= 10) return Helper::apiResponse(false, 'Unable to add to favourite. Limit exceeded.');
            }

            $total_entries = VesselCharter::count();
            $uuid = Helper::paddedStrGenerator('vessel');
            $vessel_data = [
                'vessel_id' => $uuid,
                'vessel_name' => $request->get('vessel_name'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'laycan_date_to' => $request->get('laycan_date_to'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'loading_country_ids' => $request->get('loading_country_ids'),
                'loading_ports_ids' => $request->get('loading_ports_ids'),
                'discharge_region_ids' => $request->get('discharge_region_ids'),
                'discharge_country_ids' => $request->get('discharge_country_ids'),
                'discharge_ports_ids' => $request->get('discharge_ports_ids'),
                'vessel_type_id' => $request->get('vessel_type_id'),
                'charter_type_id' => $request->get('charter_type_id'),
                'built_year' => $request->get('built_year'),
                'imo_number' => $request->get('imo_number'),
                'call_sign' => $request->get('call_sign'),
                'cargo_capacity' => $request->get('cargo_capacity'),
                'gears' => $request->get('gears'),
                'last_cargo' => $request->get('last_cargo'),
                'grain_capacity' => $request->get('grain_capacity'),
                'grain_capacity_unit_id' => $request->get('grain_capacity_unit_id'),
                'bale_capacity' => $request->get('bale_capacity'),
                'bale_capacity_unit_id' => $request->get('bale_capacity_unit_id'),
                'lane_meters' => $request->get('lane_meters'),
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
                'classed_by' => $request->get('classed_by'),
                'p_and_i_club' => $request->get('p_and_i_club'),
                'dwt' => $request->get('dwt'),
                'dwt_unit_id' => $request->get('dwt_unit_id'),
                'dwcc' => $request->get('dwcc'),
                'dwcc_unit_id' => $request->get('dwcc_unit_id'),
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
                'container_capacity_20_ft' => $request->get('container_capacity_20_ft'),
                'container_capacity_20_ft_unit_id' => $request->get('container_capacity_20_ft_unit_id'),
                'container_capacity_40_ft' => $request->get('container_capacity_40_ft'),
                'container_capacity_40_ft_unit_id' => $request->get('container_capacity_40_ft_unit_id'),
                'container_capacity_40_hc' => $request->get('container_capacity_40_hc'),
                'container_capacity_40_hc_unit_id' => $request->get('container_capacity_40_hc_unit_id'),
                'container_capacity_reefer' => $request->get('container_capacity_reefer'),
                'container_capacity_reefer_unit_id' => $request->get('container_capacity_reefer_unit_id'),
                'additional_notes' => $request->get('additional_notes'),
                'posted_by_id' => $posted_by_id,
                'cargo_capacity_unit_id' => $request->get('cargo_capacity_unit_id'),
                // 'commission' => $request->get('commission')
                'company_id' => $user->company_id
            ];

            if ($request->has('charter_images') && !empty($request->get('charter_images'))) {
                $images = $request->input('charter_images'); // image base64 encoded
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
                            Storage::disk('public')->put("/vesselcharter/" . $imageName, base64_decode($image));
                            $images_names[] = url('/storage/vesselcharter/' . $imageName);
                        } else {
                            return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                        }
                    }

                    if (!empty($images_names)) {
                        $vessel_data['image_urls'] = implode(',', $images_names);
                    }
                }
            }

            $created = VesselCharter::create($vessel_data);

            if ($isFav == 1) {
                FavouriteEntry::create([
                    'user_id' => $user->id,
                    'type' => 2,
                    'payload' => json_encode($created)
                ]);
            }

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForVesselSearch($created);
                Helper::createNotifications($usersIDSForEvent, 'Charter Added', [
                    'action' => 'added',
                    'broker' => '<strong>' . $created->posted_by->name . ' ' . $created->posted_by->last_name . '</strong>',
                    'company' => $created->company->company_name,
                    'item_id' => $created->vessel_id
                ], 3);
                event(new VesselAddedEvent($created, $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Charter'
            ], 'ListingAddedByUser');

            $matches = app(MatchingService::class)->matchCargosForVessel($created, false);

            return Helper::apiResponse(true, 'Vessel added successfully!', [
                'created' => $created,
                'matches' => $matches,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Display the specified vessel charter by UUID (id) or business id (VID-...).
     */
    public function show(string $id)
    {
        try {
            if (empty($id)) {
                return Helper::apiResponse(false, 'Vessel ID is required');
            }

            $vessel = VesselCharter::with(['company'])
                ->select($this->QUERY_COLUMNS)
                ->where(function ($query) use ($id) {
                    $query->where('id', $id)->orWhere('vessel_id', $id);
                })
                ->first();

            if (empty($vessel)) {
                return Helper::apiResponse(false, 'Vessel not found', [], 404);
            }

            return Helper::apiResponse(true, 'Vessel details fetched', [
                'vessel' => $vessel,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
                'vessel_id' => 'required|max:255',
                'vessel_name' => 'nullable|max:255',
                'laycan_date_from' => 'required|max:255',
                'laycan_date_to' => 'nullable|max:255',
                'loading_region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'loading_country_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'loading_ports_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'discharge_region_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'discharge_country_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'discharge_ports_ids' => 'nullable|max:255|regex:/^[\d\s,]*$/',
                'vessel_type_id' => 'required|max:255',
                'charter_type_id' => 'required|max:255',
                'built_year' => 'nullable|digits:4',
                'imo_number' => 'nullable|digits_between:1,30',
                'call_sign' => 'nullable|max:15',
                'cargo_capacity' => 'nullable|digits_between:1,6',
                'gears' => 'nullable|max:10',
                'last_cargo' => 'nullable|max:30',
                'grain_capacity' => 'nullable|digits_between:1,6',
                'grain_capacity_unit_id' => 'nullable|digits_between:1,3',
                'bale_capacity' => 'nullable|digits_between:1,6',
                'bale_capacity_unit_id' => 'nullable|digits_between:1,3',
                'lane_meters' => 'nullable|digits_between:1,6',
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
                'classed_by' => 'nullable|max:10',
                'p_and_i_club' => 'nullable|max:10',
                'dwt' => 'required|digits_between:1,6',
                'dwt_unit_id' => 'nullable|digits_between:1,3',
                'dwcc' => 'nullable|digits_between:1,6',
                'dwcc_unit_id' => 'nullable|digits_between:1,3',
                'speed_ballast' => 'nullable|digits_between:1,2',
                'speed_ballast_unit_id' => 'nullable|digits_between:1,3',
                'speed_laden' => 'nullable|digits_between:1,2',
                'speed_laden_unit_id' => 'nullable|digits_between:1,3',
                'gross_tonnage' => 'nullable|digits_between:1,6',
                'gross_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'net_tonnage' => 'nullable|digits_between:1,6',
                // 'net_tonnage_unit_id' => 'nullable|digits_between:1,3',
                'loa_max' => 'nullable|digits_between:1,3',
                'loa_max_unit_id' => 'nullable|digits_between:1,3',
                'beam_max' => 'nullable|digits_between:1,2',
                'beam_max_unit_id' => 'nullable|digits_between:1,3',
                'summer_draft' => 'nullable|between:1,2',
                'summer_draft_unit_id' => 'nullable|digits_between:1,3',
                'fresh_water_draft' => 'nullable|between:1,2',
                'fresh_water_draft_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_20_ft' => 'nullable|digits_between:1,5',
                'container_capacity_20_ft_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_40_ft' => 'nullable|digits_between:1,5',
                'container_capacity_40_ft_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_40_hc' => 'nullable|digits_between:1,5',
                'container_capacity_40_hc_unit_id' => 'nullable|digits_between:1,3',
                'container_capacity_reefer' => 'nullable|digits_between:1,5',
                'container_capacity_reefer_unit_id' => 'nullable|digits_between:1,3',
                'additional_notes' => 'max:2000',
                'cargo_capacity_unit_id' => 'nullable|max:255',
                // 'commission' => 'required|max:15',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }


            if (!auth()->check()) {
                return Helper::apiResponse(false, 'Unable to update vessel charter. Authentication error occured.');
            }

            $vessel_charter = VesselCharter::where('vessel_id', $request->get('vessel_id'))->first();

            if (empty($vessel_charter)) {
                return Helper::apiResponse(false, 'Vessel Charter not found!');
            }

            $vessel_data = [
                'vessel_name' => $request->get('vessel_name'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'laycan_date_to' => $request->get('laycan_date_to'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'loading_country_ids' => $request->get('loading_country_ids'),
                'loading_ports_ids' => $request->get('loading_ports_ids'),
                'discharge_region_ids' => $request->get('discharge_region_ids'),
                'discharge_country_ids' => $request->get('discharge_country_ids'),
                'discharge_ports_ids' => $request->get('discharge_ports_ids'),
                'vessel_type_id' => $request->get('vessel_type_id'),
                'charter_type_id' => $request->get('charter_type_id'),
                'built_year' => $request->get('built_year'),
                'imo_number' => $request->get('imo_number'),
                'call_sign' => $request->get('call_sign'),
                'cargo_capacity' => $request->get('cargo_capacity'),
                'gears' => $request->get('gears'),
                'last_cargo' => $request->get('last_cargo'),
                'grain_capacity' => $request->get('grain_capacity'),
                'grain_capacity_unit_id' => $request->get('grain_capacity_unit_id'),
                'bale_capacity' => $request->get('bale_capacity'),
                'bale_capacity_unit_id' => $request->get('bale_capacity_unit_id'),
                'lane_meters' => $request->get('lane_meters'),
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
                'classed_by' => $request->get('classed_by'),
                'p_and_i_club' => $request->get('p_and_i_club'),
                'dwt' => $request->get('dwt'),
                'dwt_unit_id' => $request->get('dwt_unit_id'),
                'dwcc' => $request->get('dwcc'),
                'dwcc_unit_id' => $request->get('dwcc_unit_id'),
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
                'container_capacity_20_ft' => $request->get('container_capacity_20_ft'),
                'container_capacity_20_ft_unit_id' => $request->get('container_capacity_20_ft_unit_id'),
                'container_capacity_40_ft' => $request->get('container_capacity_40_ft'),
                'container_capacity_40_ft_unit_id' => $request->get('container_capacity_40_ft_unit_id'),
                'container_capacity_40_hc' => $request->get('container_capacity_40_hc'),
                'container_capacity_40_hc_unit_id' => $request->get('container_capacity_40_hc_unit_id'),
                'container_capacity_reefer' => $request->get('container_capacity_reefer'),
                'container_capacity_reefer_unit_id' => $request->get('container_capacity_reefer_unit_id'),
                'additional_notes' => $request->get('additional_notes'),
                'cargo_capacity_unit_id' => $request->get('cargo_capacity_unit_id'),
                'commission' => $request->get('commission')
            ];

            if ($request->has('charter_images') && !empty($request->get('charter_images'))) {
                $images = $request->input('charter_images'); // image base64 encoded
                if (count($images)) {
                    $images_names = $vessel_charter->image_urls ? explode(',', $vessel_charter->image_urls) : [];
                    $allowedExtensions = ['png', 'jpg', 'jpeg'];
                    foreach ($images as $image) {
                        $uuidImage = Str::uuid();
                        preg_match("/data:image\/(.*?);/", $image, $image_extension); // extract the image extension
                        if (array_key_exists(1, $image_extension) && in_array($image_extension[1], $allowedExtensions)) {
                            $image = preg_replace('/data:image\/(.*?);base64,/', '', $image); // remove the type part
                            $image = str_replace(' ', '+', $image);
                            $imageName = $request->get('vessel_id') . '_' . $uuidImage . '.' . $image_extension[1]; //generating unique file name;
                            Storage::disk('public')->put("/vesselcharter/" . $imageName, base64_decode($image));
                            $images_names[] = url('/storage/vesselcharter/' . $imageName);
                        } else {
                            return Helper::apiResponse(false, 'Invalid image(s). Allowed types only PNG, JPEG or JPG.');
                        }
                    }

                    if (!empty($images_names)) {
                        $vessel_data['image_urls'] = implode(',', $images_names);
                    }
                }
            }

            $vessel_charter->update($vessel_data);

            // event trigger
            try {
                $vessel_charter = VesselCharter::where('vessel_id', $request->get('vessel_id'))->first();
                $usersIDSForEvent = Helper::getMatchedUsersForVesselSearch($vessel_charter);
                Helper::createNotifications($usersIDSForEvent, 'Charter Updated', [
                    'action' => 'updated',
                    'broker' => '<strong>' . $vessel_charter->posted_by->name . ' ' . $vessel_charter->posted_by->last_name . '</strong>',
                    'company' => $vessel_charter->company->company_name,
                    'item_id' => $vessel_charter->vessel_id
                ], 3);
                event(new VesselUpdatedEvent($vessel_charter, $usersIDSForEvent));
            } catch (Throwable $th) {
            }

            $user = auth()->user();
            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Charter'
            ], 'ListingUpdatedByUser');
            $vessel_charter = VesselCharter::where('vessel_id', $request->get('vessel_id'))->first();
            $matches = app(MatchingService::class)->matchCargosForVessel($vessel_charter, false);

            return Helper::apiResponse(true, 'Vessel updated successfully!', [
                'vessel_id' => $request->get('vessel_id'),
                'updated' => $vessel_charter,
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
                'vessel_id' => 'required|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $vessel_charter = VesselCharter::where('vessel_id', $request->get('vessel_id'))->first();

            if (empty($vessel_charter)) {
                return Helper::apiResponse(false, 'Vessel Charter not found!');
            }

            $vessel_charter->delete();
            Helper::markChatTabIsDeleted($vessel_charter->vessel_id);

            // event trigger
            try {
                $usersIDSForEvent = Helper::getMatchedUsersForVesselSearch($vessel_charter);
                Helper::createNotifications($usersIDSForEvent, 'Charter Deleted', [
                    'action' => 'deleted',
                    'broker' => '<strong>' . $vessel_charter->posted_by->name . ' ' . $vessel_charter->posted_by->last_name . '</strong>',
                    'company' => $vessel_charter->company->company_name,
                    'item_id' => $vessel_charter->vessel_id
                ], 3);
                event(new VesselDeletedEvent($vessel_charter, $usersIDSForEvent));
            } catch (Throwable $th) {
            }
            $user = auth()->user();
            Helper::dispatchMailingJob([
                'username' => $user->name,
                'useremail' => $user->email,
                'recordtype' => 'Charter'
            ], 'ListingDeletedByUser');
            return Helper::apiResponse(true, 'Vessel deleted successfully!', [], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function updates(Request $request)
    {
        try {
            $limit = 5;
            $requestedLimit = $request->get('limit');
            $updates = VesselCharter::with(['company'])->select($this->QUERY_COLUMNS)
                ->whereRaw('(  laycan_date_to >= "' . now() . '" )')
                ->orWhereRaw('(  (laycan_date_to IS NULL  OR laycan_date_to = 0) AND DATE_ADD(laycan_date_from, INTERVAL 30 DAY) >= "' . now() . '")')
                ->orderBy('created_at', 'desc');
            if (intval($requestedLimit) != 0) {
                if ($requestedLimit != -1) {
                    $updates->limit($requestedLimit);
                }
            } else {
                $updates->limit($limit);
            }
            $updates = $updates->get();
            return Helper::apiResponse(true, 'Vessel charter updates fetched!', [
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
                "all" => VesselCharter::with(['company'])->where('laycan_date_to', '>=', now())->orderBy('created_at', 'desc')->get()
            ], 200);

            $perPage = intval($request->get('perPage', 10));
            $sortColumn = $request->get('sortColumn', 'created_at');
            $sortDir = strtolower($request->get('sortDir', 'desc'));
            $search = $request->get('search', null);

            // Get all column names dynamically
            $table = (new VesselCharter)->getTable();
            $columns = Schema::getColumnListing($table);

            // Ensure sorting is valid
            if (!in_array($sortColumn, $columns)) {
                $sortColumn = 'created_at';
            }

            if (!in_array($sortDir, ['asc', 'desc'])) {
                $sortDir = 'desc';
            }

            // Build query
            $q = VesselCharter::with(['company'])->select($this->QUERY_COLUMNS);

            if ($request->has('ids') && is_array($request->get('ids'))) {
                $q->whereIn('vessel_id', $request->get('ids'));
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
                    $query->searchByCharterTypeName($search);
                    $query->searchByVesselTypeName($search);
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
            $vessel_id = $request->get('vessel_id');

            if (empty($image_name) || !is_array($image_name)) {
                return Helper::apiResponse(false, 'Please provide images to delete!');
            } else if (empty($vessel_id)) {
                return Helper::apiResponse(false, 'Please provide Vessel ID');
            }

            $vessel = VesselCharter::where('vessel_id', $vessel_id)->first();

            if (empty($vessel)) {
                return Helper::apiResponse(false, 'Vessel not found');
            }

            $default_path =  public_path() . '/storage/vesselcharter/';

            foreach ($image_name as $name) {
                $full_path = $default_path . $name;
                if (file_exists($full_path)) {
                    unlink($full_path);
                }
            }

            $vessel_existing_images = $vessel->image_urls ? explode(',', $vessel->image_urls) : [];
            $updated_images = [];

            foreach ($vessel_existing_images as $image) {
                $image_ex_name = substr($image, strrpos($image, '/') + 1);
                if (!in_array($image_ex_name, $image_name)) {
                    $updated_images[] = url('/storage/vesselcharter/' . $image_ex_name);
                }
            }

            $vessel->update([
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

                $exportData = $company->charters;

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
            $toExport = new CharterExport($exportData);
            $exportType = $request->get('export_type');
            $fileType = $request->get('file_type');

            // Determine file extension
            $fileName = 'charter_' . now()->format('Y_m_d_H_i_s');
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

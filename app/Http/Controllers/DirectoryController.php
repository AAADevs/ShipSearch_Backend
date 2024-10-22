<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Directory;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DirectoryController extends Controller
{
    const DIRECTORY_COLUMNS = [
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

    protected $QUERY_COLUMNS = self::DIRECTORY_COLUMNS['guest'];
    protected $USER_ROLE = 'guest';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->USER_ROLE = Helper::getUserRole(auth()->user());
            $this->QUERY_COLUMNS = self::DIRECTORY_COLUMNS[$this->USER_ROLE];
            return $next($request);
        });
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // DB::enableQueryLog();
            $q = Company::with(['verification', 'business', 'ratings', 'country'])->selectRaw('
                id,
                company_name,
                company_email,
                company_website,
                company_contacts,
                company_address,
                company_additional_contact_number,
                fax_number,
                city,
                state_province,
                country_id,
                zip_postal_code,
                verification_status,
                business_type_ids,
                description
            ');

            $search = strip_tags(request()->get('q'));
            if (!empty($search)) {
                $q->whereRaw('(
                    companies.company_name LIKE "%' . $search . '%"
                    OR companies.company_email LIKE "%' . $search . '%"
                    OR companies.company_website LIKE "%' . $search . '%"
                    OR companies.company_address LIKE "%' . $search . '%"
                    OR companies.company_contacts LIKE "%' . $search . '%"
                    OR companies.fax_number LIKE "%' . $search . '%"
                    OR companies.state_province LIKE "%' . $search . '%"
                    OR companies.zip_postal_code LIKE "%' . $search . '%"
                )')->OrWhereHas('verification', function ($q) use ($search) {
                    $q->whereRaw('(
                        company_verification_statuses.name LIKE "%' . $search . '%"
                    )');
                })->OrWhereHas('business', function ($q) use ($search) {
                    $q->whereRaw('(
                        business_types.name LIKE "%' . $search . '%"
                    )');
                })->OrWhereHas('country', function ($q) use ($search) {
                    $q->whereRaw('(
                        countries.name LIKE "%' . $search . '%"
                    )');
                });
            }

            // filters
            $country_ids = (request()->has('countries') && !empty(request()->get('countries'))) ? explode(',', request()->get('countries')) : [];
            $business_type_ids = (request()->has('business_types') && !empty(request()->get('business_types'))) ? explode(',', request()->get('business_types')) : [];
            if (count($country_ids)) {
                $q->whereIn('country_id', $country_ids);
            }
            if (count($business_type_ids)) {
                $q->whereHas('business', function ($q) use ($business_type_ids) {
                    $q->whereIn('business_types.id', $business_type_ids);
                });
            }
            $directory = $q->paginate(intval(request()->get('per_page')) != 0 ? intval(request()->get('per_page')) : 10)->onEachSide(1);

            return Helper::apiResponse(true, 'Directory fetched!', [
                'directory' => $directory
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Directory $directory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Directory $directory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Directory $directory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Directory $directory)
    {
        //
    }
}

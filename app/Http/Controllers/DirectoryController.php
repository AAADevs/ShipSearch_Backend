<?php

namespace App\Http\Controllers;

use App\Exports\DirectoryExport;
use App\Helpers\Helper;
use App\Models\Directory;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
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
                description,
                country_code,
                dial_code,
                phone_format,
                phone_country_name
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

    public function export(Request $request)
    {
        try {
            // if (!auth()->check()) return Helper::apiResponse(false, "You must login to export.");

            // $user = auth()->user();

            // Validation rules
            $rules = [
                'file_type' => 'required|max:255',
                'company_id' => 'nullable|integer|exists:companies,id',
            ];

            $validator = Validator::make($request->all(), $rules);

            // Validation error response
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            // Fetch data based on company_id or all
            $companyId = $request->get('company_id');
            $exportData = $companyId
                ? Company::where('id', $companyId)->get()
                : Company::all();

            if ($exportData->isEmpty()) {
                return Helper::apiResponse(false, "No company data available for export.");
            }

            $toExport = new DirectoryExport($exportData);
            $fileType = $request->get('file_type');

            // Determine file extension
            $fileName = 'shipsearch_directory_export_' . now()->format('Y_m_d_H_i_s');
            $exportExtension = \Maatwebsite\Excel\Excel::XLSX;

            if ($fileType == 'csv') {
                $fileName .= '.csv';
                $exportExtension = \Maatwebsite\Excel\Excel::CSV;
            } else {
                $fileName .= '.xlsx';
            }

            // Generate Excel download
            return Excel::download($toExport, $fileName, $exportExtension);
        } catch (Throwable $th) {
            // Error handling
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}

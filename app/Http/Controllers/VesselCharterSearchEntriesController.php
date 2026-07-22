<?php

namespace App\Http\Controllers;

use App\Exports\VesselCharterSearchResultsExport;
use App\Helpers\Helper;
use App\Models\VesselCharterSearchEntries;
use App\Http\Controllers\Controller;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\SearchSettings;
use App\Models\v1\VesselCharter;
use App\Services\Search\SearchQueryHelper;
use App\Services\Search\SearchResultRanker;
use App\Services\Search\SearchScoreEngine;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class VesselCharterSearchEntriesController extends Controller
{
    private $user_identifier;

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
            // 'company_id'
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
            if (auth()->check()) {
                $this->user_identifier = auth()->user()->id;
                $this->USER_ROLE = Helper::getUserRole(auth()->user());
                $this->QUERY_COLUMNS = self::VESSEL_COLUMNS[$this->USER_ROLE];
            } else {
                $this->user_identifier = $request->session()->get('guest_user_id');
            }
            return $next($request);
        });
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');

            if (!$this->user_identifier) {
                $validator = Validator::make($request->all(), [
                    'user_identifier' => 'required|max:255'
                ]);
                if ($validator->fails()) {
                    return Helper::apiResponse(false, $validator->getMessageBag()->first());
                }
                $this->user_identifier = $request->get('user_identifier');
            }
            $user_vessel_searches = VesselCharterSearchEntries::where('user_identifier', $this->user_identifier)->get();
            return Helper::apiResponse(true, 'Searches fetched!', $user_vessel_searches, 200);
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
            // if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');

            if (!$this->user_identifier) {
                $this->user_identifier = $request->get('user_identifier');
            }

            $search_counts = VesselCharterSearchEntries::where('user_identifier', $this->user_identifier)->count();
            $cfg = SearchSettings::forType(2);
            $limit = $cfg['search_limit'] ?? 10;

            if ($search_counts >= $limit && $this->USER_ROLE != 'intermediate_role') {
                return Helper::apiResponse(false, 'Limit exceeded. Delete some searches to create a new one.');
            }

            $rules = [
                'charter_type_id' => 'required|max:255',
                'vessel_type_id' => 'required|max:255',
                'loading_region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'loading_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'loading_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'laycan_date_from' => 'required|max:255',
                'laycan_date_to' => 'max:255',
                'dwt_from' => 'required|max:255',
                'dwt_to' => 'required|max:255',
                'discharge_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'user_identifier' => 'required|max:255',
            ];

            if ($request->get('charter_type_id') == 4) {
                $rules['discharge_region_ids'] = 'required|max:255|regex:/^[\d\s,]*$/|nullable';
            } else {
                $rules['discharge_region_ids'] = 'max:255|regex:/^[\d\s,]*$/|nullable';
            }

            if (!$this->user_identifier) {
                $rules['user_identifier'] = 'required|max:255';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $created = VesselCharterSearchEntries::create([
                'charter_type_id' => $request->get('charter_type_id'),
                'vessel_type_id' => $request->get('vessel_type_id'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'loading_country_ids' => $request->get('loading_country_ids') ?? 0,
                'loading_ports_ids' => $request->get('loading_ports_ids') ?? 0,
                'laycan_date_to' => $request->get('laycan_date_to') ?? 0,
                'dwt_from' => $request->get('dwt_from') ?? 0,
                'dwt_to' => $request->get('dwt_to') ?? 0,
                'discharge_region_ids' => $request->get('discharge_region_ids') ?? 0,
                'discharge_country_ids' => $request->get('discharge_country_ids') ?? 0,
                'discharge_ports_ids' => $request->get('discharge_ports_ids') ?? 0,
                'user_identifier' => $this->user_identifier,
            ]);

            // LD
            $exploded_ld_region_ids = array_filter(array_map('intval', explode(',', $request->get('loading_region_ids'))));
            $exploded_ld_country_ids = array_filter(array_map('intval', explode(',', $request->get('loading_country_ids'))));
            $exploded_ld_port_ids = array_filter(array_map('intval', explode(',', $request->get('loading_ports_ids'))));

            Helper::attachOrSyncSearchRegion(2, 'LD', $exploded_ld_region_ids, $created, 'attach');
            Helper::attachOrSyncSearchCountry(2, 'LD', $exploded_ld_country_ids, $created, 'attach');
            Helper::attachOrSyncSearchPort(2, 'LD', $exploded_ld_port_ids, $created, 'attach');

            // DC
            $exploded_dc_region_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_region_ids'))));
            $exploded_dc_country_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_country_ids'))));
            $exploded_dc_port_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_ports_ids'))));

            Helper::attachOrSyncSearchRegion(2, 'DC', $exploded_dc_region_ids, $created, 'attach');
            Helper::attachOrSyncSearchCountry(2, 'DC', $exploded_dc_country_ids, $created, 'attach');
            Helper::attachOrSyncSearchPort(2, 'DC', $exploded_dc_port_ids, $created, 'attach');

            return Helper::apiResponse(true, 'Search entry created successfully!', ['id' => $created->id], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(VesselCharterSearchEntries $vesselCharterSearchEntries)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VesselCharterSearchEntries $vesselCharterSearchEntries)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');

            $rules = [
                'id' => 'required|max:255',
                'charter_type_id' => 'required|max:255',
                'vessel_type_id' => 'required|max:255',
                'loading_region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'loading_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'loading_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'laycan_date_from' => 'required|max:255',
                'laycan_date_to' => 'max:255',
                'dwt_from' => 'required|max:255',
                'dwt_to' => 'required|max:255',
                'discharge_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'user_identifier' => 'required|max:255',
            ];

            if ($request->get('vessel_type_id') == 4) {
                $rules['discharge_region_ids'] = 'required|max:255|regex:/^[\d\s,]*$/|nullable';
            } else {
                $rules['discharge_region_ids'] = 'max:255|regex:/^[\d\s,]*$/|nullable';
            }

            if (!$this->user_identifier) {
                $rules['user_identifier'] = 'required|max:255';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            if (!$this->user_identifier) {
                $this->user_identifier = $request->get('user_identifier');
            }

            $search_entry = VesselCharterSearchEntries::where('id', $request->get('id'))->select();
            $search_entry_count = $search_entry->count();
            if (empty($search_entry_count)) {
                return Helper::apiResponse(false, 'Record not found');
            }

            $search_entry->update([
                'charter_type_id' => $request->get('charter_type_id'),
                'vessel_type_id' => $request->get('vessel_type_id'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'loading_country_ids' => $request->get('loading_country_ids') ?? 0,
                'loading_ports_ids' => $request->get('loading_ports_ids') ?? 0,
                'laycan_date_to' => $request->get('laycan_date_to') ?? 0,
                'dwt_from' => $request->get('dwt_from') ?? 0,
                'dwt_to' => $request->get('dwt_to') ?? 0,
                'discharge_region_ids' => $request->get('discharge_region_ids') ?? 0,
                'discharge_country_ids' => $request->get('discharge_country_ids') ?? 0,
                'discharge_ports_ids' => $request->get('discharge_ports_ids') ?? 0,
                'user_identifier' => $this->user_identifier,
            ]);

            $created = VesselCharterSearchEntries::where('id', $request->get('id'))->first();
            // LD
            $exploded_ld_region_ids = array_filter(array_map('intval', explode(',', $request->get('loading_region_ids'))));
            $exploded_ld_country_ids = array_filter(array_map('intval', explode(',', $request->get('loading_country_ids'))));
            $exploded_ld_port_ids = array_filter(array_map('intval', explode(',', $request->get('loading_ports_ids'))));

            Helper::attachOrSyncSearchRegion(2, 'LD', $exploded_ld_region_ids, $created, 'attach');
            Helper::attachOrSyncSearchCountry(2, 'LD', $exploded_ld_country_ids, $created, 'attach');
            Helper::attachOrSyncSearchPort(2, 'LD', $exploded_ld_port_ids, $created, 'attach');

            // DC
            $exploded_dc_region_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_region_ids'))));
            $exploded_dc_country_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_country_ids'))));
            $exploded_dc_port_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_ports_ids'))));

            Helper::attachOrSyncSearchRegion(2, 'DC', $exploded_dc_region_ids, $created, 'attach');
            Helper::attachOrSyncSearchCountry(2, 'DC', $exploded_dc_country_ids, $created, 'attach');
            Helper::attachOrSyncSearchPort(2, 'DC', $exploded_dc_port_ids, $created, 'attach');

            $search_entry = VesselCharterSearchEntries::where('id', $request->get('id'))->first();

            return Helper::apiResponse(true, 'Search entry updated successfully!', [
                'id' => $search_entry->id,
                'updated' => $search_entry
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
            // if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');

            $search_ids = $request->get('search_ids');
            if (empty($search_ids)) {
                return Helper::apiResponse(false, 'Please select records to delete.');
            }
            $search_ids_array = explode(',', $search_ids);
            if (!is_array($search_ids_array)) {
                return Helper::apiResponse(false, 'Selected records are invalid');
            }
            $deleted_records = VesselCharterSearchEntries::whereIn('id', $search_ids_array)->select();
            $deleted_records_count = $deleted_records->count();
            if (empty($deleted_records_count)) {
                return Helper::apiResponse(false, 'Records not found');
            }
            $deleted_records->delete();
            SearchHasRegion::where('type', 2)->whereIn('search_id', $search_ids_array)->delete();
            SearchHasCountry::where('type', 2)->whereIn('search_id', $search_ids_array)->delete();
            SearchHasPort::where('type', 2)->whereIn('search_id', $search_ids_array)->delete();
            return Helper::apiResponse(true, 'Vessel charter search entries deleted successfully', [
                'count' => $deleted_records_count
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    // get cargo results from search entry
    public function results(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'vessel_charter_search_id' => 'required|max:255'
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $columns = Schema::getColumnListing('vessel_charters');

            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'asc');

            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'asc';
            }

            $vessel_charter_search_id = $request->get('vessel_charter_search_id');
            $vessel_charter_search_entry = VesselCharterSearchEntries::where('id', $vessel_charter_search_id)->first();
            $cfg = SearchSettings::forType(2);
            $ops = $cfg['similar_operators'] ?? [];
            $ops_exact = $cfg['exact_operators'] ?? [];
            $mode = SearchSettings::resolveMode($cfg);

            if (empty($vessel_charter_search_entry)) {
                return Helper::apiResponse(false, 'Vessel charter search entry not found!');
            }

            if ($mode === SearchSettings::MODE_SCORING_ONLY) {
                $candidates = VesselCharter::with(['company'])
                    ->select($this->QUERY_COLUMNS)
                    ->where(function ($query) {
                        $query->whereRaw('laycan_date_to >= "' . now() . '"')
                            ->orWhereRaw('(laycan_date_to IS NULL OR laycan_date_to = 0) AND DATE_ADD(laycan_date_from, INTERVAL 30 DAY) >= "' . now() . '"');
                    })
                    ->orderBy($sortBy, $sortOrder)
                    ->limit(SearchQueryHelper::candidateLimit($cfg))
                    ->get();

                $ranked = SearchResultRanker::rank(
                    [],
                    $candidates,
                    $cfg,
                    fn ($listing, $settings) => SearchScoreEngine::scoreVessel($vessel_charter_search_entry, $listing, $settings)
                );

                return Helper::apiResponse(true, 'Search results fetched!', [
                    'exact' => $ranked['exact'],
                    'similar' => $ranked['similar'],
                    'available_columns' => $columns,
                    'scoring' => SearchQueryHelper::scoringMeta($cfg),
                ], 200);
            }

            // charter type
            $charter_type_id_query = '';
            $explodedIds = explode(',', $vessel_charter_search_entry->charter_type_id);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($charter_type_id_query)) $charter_type_id_query .= ' OR ';
                    $charter_type_id_query .= ' FIND_IN_SET("' . $id . '" , charter_type_id) ';
                }
            }

            // vessel type (expanded via compatibility matrix in hybrid mode)
            $vessel_type_id_query = SearchQueryHelper::findInSetQuery(
                'vessel_type_id',
                $vessel_charter_search_entry->vessel_type_id,
                'vessel',
                $cfg
            );

            // loading region
            $loading_region_id_query = '';
            $explodedIds = explode(',', $vessel_charter_search_entry->loading_region_ids);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_region_id_query)) $loading_region_id_query .= ' OR ';
                    $loading_region_id_query .= ' FIND_IN_SET("' . $id . '" , loading_region_ids) ';
                }
            }

            // loading country
            $loading_country_id_query = '';
            $explodedIds = $vessel_charter_search_entry->loading_country_ids ? explode(',', $vessel_charter_search_entry->loading_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_country_id_query)) $loading_country_id_query .= ' OR ';
                    $loading_country_id_query .= ' FIND_IN_SET("' . $id . '" , loading_country_ids) ';
                }
            }

            // loading port
            $loading_port_id_query = '';
            $explodedIds = $vessel_charter_search_entry->loading_ports_ids ? explode(',', $vessel_charter_search_entry->loading_ports_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_port_id_query)) $loading_port_id_query .= ' OR ';
                    $loading_port_id_query .= ' FIND_IN_SET("' . $id . '" , loading_ports_ids) ';
                }
            }

            // discharge region
            $discharge_region_id_query = '';
            $explodedIds = $vessel_charter_search_entry->discharge_region_ids ? explode(',', $vessel_charter_search_entry->discharge_region_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_region_id_query)) $discharge_region_id_query .= ' OR ';
                    $discharge_region_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_region_ids) ';
                }
            }

            // discharge country
            $discharge_country_id_query = '';
            $explodedIds = $vessel_charter_search_entry->discharge_country_ids ? explode(',', $vessel_charter_search_entry->discharge_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_country_id_query)) $discharge_country_id_query .= ' OR ';
                    $discharge_country_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_country_ids) ';
                }
            }

            // discharge port
            $discharge_port_id_query = '';
            $explodedIds = $vessel_charter_search_entry->discharge_ports_ids ? explode(',', $vessel_charter_search_entry->discharge_ports_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_port_id_query)) $discharge_port_id_query .= ' OR ';
                    $discharge_port_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_ports_ids) ';
                }
            }

            // DWT range
            $dwt_range_query = '';
            if ($vessel_charter_search_entry->dwt_from && $vessel_charter_search_entry->dwt_to) {
                $dwt_range_query = '( dwt BETWEEN "' . $vessel_charter_search_entry->dwt_from . '" AND "' . $vessel_charter_search_entry->dwt_to . '" )';
            }

            // final query
            $exact_search_query = '';
            if (!empty($charter_type_id_query)) {
                $exact_search_query = '(' . $charter_type_id_query . ')';
            }
            if (!empty($vessel_type_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['vessel_type'] ?? 'AND') . ' (' . $vessel_type_id_query . ')';
            }
            if (!empty($loading_region_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['loading_region'] ?? 'AND') . ' (' . $loading_region_id_query . ')';
            }
            if (!empty($loading_country_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['loading_country'] ?? 'AND') . ' (' . $loading_country_id_query . ')';
            }
            if (!empty($loading_port_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['loading_port'] ?? 'AND') . ' (' . $loading_port_id_query . ')';
            }
            if (!empty($discharge_region_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['discharge_region'] ?? 'AND') . ' (' . $discharge_region_id_query . ')';
            }
            if (!empty($discharge_country_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['discharge_country'] ?? 'AND') . ' (' . $discharge_country_id_query . ')';
            }
            if (!empty($discharge_port_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['discharge_port'] ?? 'AND') . ' (' . $discharge_port_id_query . ')';
            }
            if (!empty($vessel_charter_search_entry->laycan_date_from)) {
                $exact_search_query .= ' ' . ($ops_exact['laycan_date'] ?? 'AND') . ' ( laycan_date_from = "' . $vessel_charter_search_entry->laycan_date_from . '" )';
            }
            if (!empty($vessel_charter_search_entry->laycan_date_to)) {
                $exact_search_query .= ' ' . ($ops_exact['laycan_date'] ?? 'AND') . ' ( laycan_date_to = "' . $vessel_charter_search_entry->laycan_date_to . '" )';
            }
            if (!empty($dwt_range_query)) {
                $exact_search_query .= ' ' . ($ops_exact['dwt'] ?? 'AND') . ' ' . $dwt_range_query;
            }

            $similar_search_query = '';
            if (!empty($charter_type_id_query)) {
                $similar_search_query = '(' . $charter_type_id_query . ')';
            }
            if (!empty($vessel_type_id_query)) {
                $similar_search_query .= ' ' . ($ops['vessel_type'] ?? 'AND') . ' (' . $vessel_type_id_query . ')';
            }
            if (!empty($loading_region_id_query)) {
                $similar_search_query .= ' ' . ($ops['loading_region'] ?? 'AND') . ' (' . $loading_region_id_query . ')';
            }
            if (!empty($loading_country_id_query)) {
                $similar_search_query .= ' ' . ($ops['loading_country'] ?? 'OR') . ' (' . $loading_country_id_query . ')';
            }
            if (!empty($loading_port_id_query)) {
                $similar_search_query .= ' ' . ($ops['loading_port'] ?? 'OR') . ' (' . $loading_port_id_query . ')';
            }
            if (!empty($discharge_region_id_query)) {
                $similar_search_query .= ' ' . ($ops['discharge_region'] ?? 'OR') . ' (' . $discharge_region_id_query . ')';
            }
            if (!empty($discharge_country_id_query)) {
                $similar_search_query .= ' ' . ($ops['discharge_country'] ?? 'OR') . ' (' . $discharge_country_id_query . ')';
            }
            if (!empty($discharge_port_id_query)) {
                $similar_search_query .= ' ' . ($ops['discharge_port'] ?? 'OR') . ' (' . $discharge_port_id_query . ')';
            }
            if (!empty($vessel_charter_search_entry->laycan_date_from)) {
                $similar_search_query .= ' ' . ($ops['laycan_date'] ?? 'OR') . ' ( laycan_date_from = "' . $vessel_charter_search_entry->laycan_date_from . '" )';
            }
            if (!empty($vessel_charter_search_entry->laycan_date_to)) {
                $similar_search_query .= ' ' . ($ops['laycan_date'] ?? 'OR') . ' ( laycan_date_to = "' . $vessel_charter_search_entry->laycan_date_to . '" )';
            }
            if (!empty($dwt_range_query)) {
                $similar_search_query .= ' ' . ($ops['dwt'] ?? 'OR') . ' ( ' . $dwt_range_query . ' )';
            }

            $vessel_charter_search_result_exact = VesselCharter::with(['company'])
                ->select($this->QUERY_COLUMNS)
                ->whereRaw($exact_search_query)
                ->where(function ($query) {
                    $query->whereRaw('laycan_date_to >= "' . now() . '"')
                        ->orWhereRaw('(laycan_date_to IS NULL OR laycan_date_to = 0) AND DATE_ADD(laycan_date_from, INTERVAL 30 DAY) >= "' . now() . '"');
                })
                ->orderBy($sortBy, $sortOrder)
                ->get();

            $exact_match_vessel_charter_ids = $vessel_charter_search_result_exact->pluck('id')->toArray();

            $vessel_charter_search_results_similar = VesselCharter::with(['company'])->select($this->QUERY_COLUMNS)->whereRaw('(' . $similar_search_query . ')')
                ->whereRaw('(  laycan_date_to >= "' . now() . '" )')
                ->orWhereRaw('(  (laycan_date_to IS NULL  OR laycan_date_to = 0) AND DATE_ADD(laycan_date_from, INTERVAL 30 DAY) >= "' . now() . '")');

            if (!empty($exact_match_vessel_charter_ids)) {
                $vessel_charter_search_results_similar->whereNotIn('id', $exact_match_vessel_charter_ids);
            }

            $vessel_charter_search_results_similar = $vessel_charter_search_results_similar
                ->orderBy($sortBy, $sortOrder)
                ->get();

            $ranked = SearchResultRanker::rank(
                $vessel_charter_search_result_exact,
                $vessel_charter_search_results_similar,
                $cfg,
                fn ($listing, $settings) => SearchScoreEngine::scoreVessel($vessel_charter_search_entry, $listing, $settings)
            );

            return Helper::apiResponse(true, 'Search results fetched!', [
                'exact' => $ranked['exact'],
                'similar' => $ranked['similar'],
                'available_columns' => $columns,
                'scoring' => SearchQueryHelper::scoringMeta($cfg),
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    // send and/or create chat
    public function sendMessage(Request $request)
    {
        if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');
        return Helper::sendOrCreateChatForSearch($request, 2);
    }

    public function export(Request $request)
    {
        try {
            if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');

            $validator = Validator::make($request->all(), [
                'vessel_charter_search_id' => 'required|max:255',
                'file_type' => 'required|max:255',
                'export_type' => 'required|max:255'
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $results = self::results($request)->getData()->data;
            if (empty($results)) {
                return Helper::apiResponse(false, 'No records found');
            }

            $results->search = VesselCharterSearchEntries::with([
                'LDRegions',
                'LDCountries',
                'LDPorts',
                'DCRegions',
                'DCCountries',
                'DCPorts',
            ])->where('id', $request->get('vessel_charter_search_id'))->first();

            $toExport = new VesselCharterSearchResultsExport($results);

            $exportType = $request->get('export_type');
            $fileType = $request->get('file_type');
            $fileName = 'vessel_charter_export_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
            $exportExtension = \Maatwebsite\Excel\Excel::XLSX;

            if ($fileType == 'csv') {
                $fileName = 'vessel_charter_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
                $exportExtension = \Maatwebsite\Excel\Excel::CSV;
            }

            $excelGen = Excel::download($toExport, $fileName, $exportExtension);

            if ($exportType == 'download') {
                return $excelGen;
            } else if ($exportType == 'email') {
                if (auth()->check()) {
                    $user = auth()->user();
                    if (!empty($user->email)) {
                        Mail::send([], [], function ($message) use ($user, $excelGen, $fileName) {
                            $message->from('searchresults@shipsearch.com');
                            // $message->to('hassan@crosswayconsulting.com');
                            $message->to($user->email);
                            $message->subject('Ship Search | Search Results');
                            $message->text('Your Ship Search search results have been exported. Please see the attachment.');
                            $message->attach($excelGen->getFile(), ['as' => $fileName]);
                        });
                        return Helper::apiResponse(true, 'Export email sent!', [], 200);
                    }
                }
            }

            return Helper::apiResponse(false, 'Unable to export', []);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}

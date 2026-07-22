<?php

namespace App\Http\Controllers;

use App\Exports\CargoSearchResultsExport;
use App\Helpers\Helper;
use App\Models\CargoSearchEntries;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\ChatMessages;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\User;
use App\Models\SearchSettings;
use App\Models\UserHasChat;
use App\Models\v1\Cargo;
use App\Services\Search\SearchQueryHelper;
use App\Services\Search\SearchResultRanker;
use App\Services\Search\SearchScoreEngine;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class CargoSearchEntriesController extends Controller
{

    private $user_identifier;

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
            // 'company_id'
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

    protected $QUERY_COLUMNS = self::CARGO_COLUMNS['guest'];
    protected $USER_ROLE = 'guest';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check()) {
                $this->user_identifier = auth()->user()->id;
                $this->USER_ROLE = Helper::getUserRole(auth()->user());
                $this->QUERY_COLUMNS = self::CARGO_COLUMNS[$this->USER_ROLE];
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
            $user_cargo_searches = CargoSearchEntries::where('user_identifier', $this->user_identifier)->get();
            return Helper::apiResponse(true, 'Searches fetched!', $user_cargo_searches, 200);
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

            $search_counts = CargoSearchEntries::where('user_identifier', $this->user_identifier)->count();
            $cfg = SearchSettings::forType(1);
            $limit = $cfg['search_limit'] ?? 10;

            if ($search_counts >= $limit && $this->USER_ROLE != 'intermediate_role') {
                return Helper::apiResponse(false, 'Limit exceeded. Delete some searches to create a new one.');
            }

            $rules = [
                'cargo_type_id' => 'required|max:255',
                'laycan_date_from' => 'required|max:255',
                'loading_region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'laycan_date_to' => 'max:255',
                'loading_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'loading_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_region_ids' => ' max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'user_identifier' => 'max:255'
            ];

            if (!$this->user_identifier) {
                $rules['user_identifier'] = 'required|max:255';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $created = CargoSearchEntries::create([
                'cargo_type_id' => $request->get('cargo_type_id'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'laycan_date_to' => $request->get('laycan_date_to') ?? 0,
                'loading_country_ids' => $request->get('loading_country_ids') ?? 0,
                'loading_ports_ids' => $request->get('loading_ports_ids') ?? 0,
                'discharge_region_ids' => $request->get('discharge_region_ids'),
                'discharge_country_ids' => $request->get('discharge_country_ids') ?? 0,
                'discharge_ports_ids' => $request->get('discharge_ports_ids') ?? 0,
                'user_identifier' => $this->user_identifier,
            ]);

            // LD
            $exploded_ld_region_ids = array_filter(array_map('intval', explode(',', $request->get('loading_region_ids'))));
            $exploded_ld_country_ids = array_filter(array_map('intval', explode(',', $request->get('loading_country_ids'))));
            $exploded_ld_port_ids = array_filter(array_map('intval', explode(',', $request->get('loading_ports_ids'))));

            Helper::attachOrSyncSearchRegion(1, 'LD', $exploded_ld_region_ids, $created, 'attach');
            Helper::attachOrSyncSearchCountry(1, 'LD', $exploded_ld_country_ids, $created, 'attach');
            Helper::attachOrSyncSearchPort(1, 'LD', $exploded_ld_port_ids, $created, 'attach');

            // DC
            $exploded_dc_region_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_region_ids'))));
            $exploded_dc_country_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_country_ids'))));
            $exploded_dc_port_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_ports_ids'))));

            Helper::attachOrSyncSearchRegion(1, 'DC', $exploded_dc_region_ids, $created, 'attach');
            Helper::attachOrSyncSearchCountry(1, 'DC', $exploded_dc_country_ids, $created, 'attach');
            Helper::attachOrSyncSearchPort(1, 'DC', $exploded_dc_port_ids, $created, 'attach');



            return Helper::apiResponse(true, 'Search entry created successfully!', ['id' => $created->id], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CargoSearchEntries $cargoSearchEntries)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CargoSearchEntries $cargoSearchEntries)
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
                'cargo_type_id' => 'required|max:255',
                'laycan_date_from' => 'required|max:255',
                'loading_region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'laycan_date_to' => 'max:255',
                'loading_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'loading_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_region_ids' => ' max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'discharge_ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'user_identifier' => 'max:255'
            ];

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

            $search_entry = CargoSearchEntries::where('id', $request->get('id'))->select();
            $search_entry_count = $search_entry->count();
            if (empty($search_entry_count)) {
                return Helper::apiResponse(false, 'Record not found');
            }

            $search_entry->update([
                'cargo_type_id' => $request->get('cargo_type_id'),
                'laycan_date_from' => $request->get('laycan_date_from'),
                'loading_region_ids' => $request->get('loading_region_ids'),
                'laycan_date_to' => $request->get('laycan_date_to') ?? 0,
                'loading_country_ids' => $request->get('loading_country_ids') ?? 0,
                'loading_ports_ids' => $request->get('loading_ports_ids') ?? 0,
                'discharge_region_ids' => $request->get('discharge_region_ids'),
                'discharge_country_ids' => $request->get('discharge_country_ids') ?? 0,
                'discharge_ports_ids' => $request->get('discharge_ports_ids') ?? 0,
                'user_identifier' => $this->user_identifier,
            ]);

            $updated = CargoSearchEntries::where('id', $request->get('id'))->first();

            // LD
            $exploded_ld_region_ids = array_filter(array_map('intval', explode(',', $request->get('loading_region_ids'))));
            $exploded_ld_country_ids = array_filter(array_map('intval', explode(',', $request->get('loading_country_ids'))));
            $exploded_ld_port_ids = array_filter(array_map('intval', explode(',', $request->get('loading_ports_ids'))));

            Helper::attachOrSyncSearchRegion(1, 'LD', $exploded_ld_region_ids, $updated, 'sync');
            Helper::attachOrSyncSearchCountry(1, 'LD', $exploded_ld_country_ids, $updated, 'sync');
            Helper::attachOrSyncSearchPort(1, 'LD', $exploded_ld_port_ids, $updated, 'sync');

            // DC
            $exploded_dc_region_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_region_ids'))));
            $exploded_dc_country_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_country_ids'))));
            $exploded_dc_port_ids = array_filter(array_map('intval', explode(',', $request->get('discharge_ports_ids'))));

            Helper::attachOrSyncSearchRegion(1, 'DC', $exploded_dc_region_ids, $updated, 'sync');
            Helper::attachOrSyncSearchCountry(1, 'DC', $exploded_dc_country_ids, $updated, 'sync');
            Helper::attachOrSyncSearchPort(1, 'DC', $exploded_dc_port_ids, $updated, 'sync');

            $search_entry = CargoSearchEntries::where('id', $request->get('id'))->first();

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
            $deleted_records = CargoSearchEntries::whereIn('id', $search_ids_array)->select();
            $deleted_records_count = $deleted_records->count();
            if (empty($deleted_records_count)) {
                return Helper::apiResponse(false, 'Records not found');
            }
            $deleted_records->delete();
            SearchHasRegion::where('type', 1)->whereIn('search_id', $search_ids_array)->delete();
            SearchHasCountry::where('type', 1)->whereIn('search_id', $search_ids_array)->delete();
            SearchHasPort::where('type', 1)->whereIn('search_id', $search_ids_array)->delete();
            return Helper::apiResponse(true, 'Cargo search entries deleted successfully', [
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
                'cargo_search_id' => 'required|max:255'
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $columns = Schema::getColumnListing('cargos');
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'asc');

            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }
            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'asc';
            }

            $cargo_search_id = $request->get('cargo_search_id');
            $cargo_search_entry = CargoSearchEntries::where('id', $cargo_search_id)->first();
            $cfg = SearchSettings::forType(1);
            $ops = $cfg['similar_operators'] ?? [];
            $ops_exact = $cfg['exact_operators'] ?? [];
            $mode = SearchSettings::resolveMode($cfg);

            if (empty($cargo_search_entry)) {
                return Helper::apiResponse(false, 'Cargo search entry not found!');
            }

            if ($mode === SearchSettings::MODE_SCORING_ONLY) {
                $candidates = Cargo::with(['company'])
                    ->select($this->QUERY_COLUMNS)
                    ->where('laycan_date_to', '>=', now())
                    ->orderBy($sortBy, $sortOrder)
                    ->limit(SearchQueryHelper::candidateLimit($cfg))
                    ->get();

                $ranked = SearchResultRanker::rank(
                    [],
                    $candidates,
                    $cfg,
                    fn ($listing, $settings) => SearchScoreEngine::scoreCargo($cargo_search_entry, $listing, $settings)
                );

                return Helper::apiResponse(true, 'Search results fetched!', [
                    'exact' => $ranked['exact'],
                    'similar' => $ranked['similar'],
                    'available_columns' => $columns,
                    'scoring' => SearchQueryHelper::scoringMeta($cfg),
                ], 200);
            }

            // cargo type (expanded via compatibility matrix in hybrid mode)
            $cargo_type_id_query = SearchQueryHelper::findInSetQuery(
                'cargo_type_id',
                $cargo_search_entry->cargo_type_id,
                'cargo',
                $cfg
            );

            // loading region
            $loading_region_id_query = '';
            $explodedIds = explode(',', $cargo_search_entry->loading_region_ids);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_region_id_query)) $loading_region_id_query .= ' OR ';
                    $loading_region_id_query .= ' FIND_IN_SET("' . $id . '" , loading_region_ids) ';
                }
            }

            // loading country
            $loading_country_id_query = '';
            $explodedIds = $cargo_search_entry->loading_country_ids ? explode(',', $cargo_search_entry->loading_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_country_id_query)) $loading_country_id_query .= ' OR ';
                    $loading_country_id_query .= ' FIND_IN_SET("' . $id . '" , loading_country_ids) ';
                }
            }

            // loading port
            $loading_port_id_query = '';
            $explodedIds = $cargo_search_entry->loading_ports_ids ? explode(',', $cargo_search_entry->loading_ports_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($loading_port_id_query)) $loading_port_id_query .= ' OR ';
                    $loading_port_id_query .= ' FIND_IN_SET("' . $id . '" , loading_port_ids) ';
                }
            }

            // discharge region
            $discharge_region_id_query = '';
            $explodedIds = explode(',', $cargo_search_entry->discharge_region_ids);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_region_id_query)) $discharge_region_id_query .= ' OR ';
                    $discharge_region_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_region_ids) ';
                }
            }

            // discharge country
            $discharge_country_id_query = '';
            $explodedIds = $cargo_search_entry->discharge_country_ids ? explode(',', $cargo_search_entry->discharge_country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_country_id_query)) $discharge_country_id_query .= ' OR ';
                    $discharge_country_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_country_ids) ';
                }
            }

            // discharge port
            $discharge_port_id_query = '';
            $explodedIds = $cargo_search_entry->discharge_ports_ids ? explode(',', $cargo_search_entry->discharge_ports_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($discharge_port_id_query)) $discharge_port_id_query .= ' OR ';
                    $discharge_port_id_query .= ' FIND_IN_SET("' . $id . '" , discharge_port_ids) ';
                }
            }

            // final query
            $exact_search_query = '';
            if (!empty($cargo_type_id_query)) {
                $exact_search_query = '(' . $cargo_type_id_query . ')';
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
            if (!empty($cargo_search_entry->laycan_date_from)) {
                $exact_search_query .= ' ' . ($ops_exact['laycan_date'] ?? 'AND') . ' ( laycan_date_from = "' . $cargo_search_entry->laycan_date_from . '" )';
            }
            if (!empty($cargo_search_entry->laycan_date_to)) {
                $exact_search_query .= ' ' . ($ops_exact['laycan_date'] ?? 'AND') . ' ( laycan_date_to = "' . $cargo_search_entry->laycan_date_to . '" )';
            }

            $similar_search_query = '';
            if (!empty($cargo_type_id_query)) {
                $similar_search_query = '(' . $cargo_type_id_query . ')';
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
            if (!empty($cargo_search_entry->laycan_date_from)) {
                $similar_search_query .= ' ' . ($ops['laycan_date'] ?? 'OR') . ' ( laycan_date_from = "' . $cargo_search_entry->laycan_date_from . '" )';
            }
            if (!empty($cargo_search_entry->laycan_date_to)) {
                $similar_search_query .= ' ' . ($ops['laycan_date'] ?? 'OR') . ' ( laycan_date_to = "' . $cargo_search_entry->laycan_date_to . '" )';
            }

            $cargo_search_results_exact = Cargo::with(['company'])
                ->select($this->QUERY_COLUMNS)
                ->whereRaw($exact_search_query)
                ->where('laycan_date_to', '>=', now())
                ->orderBy($sortBy, $sortOrder)
                ->get();

            $exact_match_cargo_ids = $cargo_search_results_exact->pluck('id')->toArray();

            $cargo_search_results_similar = Cargo::with(['company'])->select($this->QUERY_COLUMNS)->whereRaw('(' . $similar_search_query . ')')->where('laycan_date_to', '>=', now());

            if (!empty($exact_match_cargo_ids)) {
                $cargo_search_results_similar->whereNotIn('id', $exact_match_cargo_ids);
            }

            $cargo_search_results_similar = $cargo_search_results_similar
                ->orderBy($sortBy, $sortOrder)
                ->get();

            $ranked = SearchResultRanker::rank(
                $cargo_search_results_exact,
                $cargo_search_results_similar,
                $cfg,
                fn ($listing, $settings) => SearchScoreEngine::scoreCargo($cargo_search_entry, $listing, $settings)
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
        return Helper::sendOrCreateChatForSearch($request, 1);
    }

    public function export(Request $request)
    {
        try {
            if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');
            $validator = Validator::make($request->all(), [
                'cargo_search_id' => 'required|max:255',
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

            $results->search = CargoSearchEntries::with([
                'LDRegions',
                'LDCountries',
                'LDPorts',
                'DCRegions',
                'DCCountries',
                'DCPorts',
            ])->where('id', $request->get('cargo_search_id'))->first();

            $toExport = new CargoSearchResultsExport($results);

            $exportType = $request->get('export_type');
            $fileType = $request->get('file_type');
            $fileName = 'cargo_export_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
            $exportExtension = \Maatwebsite\Excel\Excel::XLSX;

            if ($fileType == 'csv') {
                $fileName = 'cargo_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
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

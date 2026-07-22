<?php

namespace App\Http\Controllers;

use App\Exports\SalesPurchaseSearchResultsExport;
use App\Helpers\Helper;
use App\Models\SalesPurchaseSearchEntries;
use App\Http\Controllers\Controller;
use App\Models\SalesPurchase;
use App\Models\SearchHasCountry;
use App\Models\SearchHasPort;
use App\Models\SearchHasRegion;
use App\Models\SearchSettings;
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

class SalesPurchaseSearchEntriesController extends Controller
{
    private $user_identifier;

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
            // 'company_id'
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
            if (auth()->check()) {
                $this->user_identifier = auth()->user()->id;
                $this->USER_ROLE = Helper::getUserRole(auth()->user());
                $this->QUERY_COLUMNS = self::SALES_COLUMN[$this->USER_ROLE];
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
            $user_sales_purchase_searches = SalesPurchaseSearchEntries::where('user_identifier', $this->user_identifier)->get();
            return Helper::apiResponse(true, 'Searches fetched!', $user_sales_purchase_searches, 200);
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

            $search_counts = SalesPurchaseSearchEntries::where('user_identifier', $this->user_identifier)->count();
            $cfg = SearchSettings::forType(3);
            $limit = $cfg['search_limit'] ?? 10;

            if ($search_counts >= $limit && $this->USER_ROLE != 'intermediate_role') {
                return Helper::apiResponse(false, 'Limit exceeded. Delete some searches to create a new one.');
            }

            $rules = [
                'vessel_type_id' => 'required|max:255',
                'region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'date_available' => 'required|max:255',
                'ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'last_date_of_operation' => 'max:255',
                'light_weight' => 'max:255',
                'dwt_from' => 'required|max:255',
                'dwt_to' => 'required|max:255',
                'user_identifier' => 'required|max:255',
            ];

            if (!$this->user_identifier) {
                $rules['user_identifier'] = 'required|max:255';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $created = SalesPurchaseSearchEntries::create([
                'vessel_type_id' => $request->get('vessel_type_id'),
                'region_ids' => $request->get('region_ids'),
                'date_available' => $request->get('date_available'),
                'ports_ids' => $request->get('ports_ids') ?? 0,
                'country_ids' => $request->get('country_ids') ?? 0,
                'last_date_of_operation' => $request->get('last_date_of_operation') ?? 0,
                'light_weight' => $request->get('light_weight') ?? 0,
                'dwt_from' => $request->get('dwt_from') ?? 0,
                'dwt_to' => $request->get('dwt_to') ?? 0,
                'user_identifier' => $this->user_identifier,
            ]);

            // LD
            $exploded_ld_region_ids = array_filter(array_map('intval', explode(',', $request->get('region_ids'))));
            $exploded_ld_country_ids = array_filter(array_map('intval', explode(',', $request->get('country_ids'))));
            $exploded_ld_port_ids = array_filter(array_map('intval', explode(',', $request->get('ports_ids'))));

            Helper::attachOrSyncSearchRegion(3, 'LD', $exploded_ld_region_ids, $created, 'attach');
            Helper::attachOrSyncSearchCountry(3, 'LD', $exploded_ld_country_ids, $created, 'attach');
            Helper::attachOrSyncSearchPort(3, 'LD', $exploded_ld_port_ids, $created, 'attach');

            return Helper::apiResponse(true, 'Search entry created successfully!', ['id' => $created->id], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(SalesPurchaseSearchEntries $salesPurchaseSearchEntries)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SalesPurchaseSearchEntries $salesPurchaseSearchEntries)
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
                'vessel_type_id' => 'required|max:255',
                'region_ids' => 'required|max:255|regex:/^[\d\s,]*$/',
                'date_available' => 'required|max:255',
                'ports_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'country_ids' => 'max:255|regex:/^[\d\s,]*$/|nullable',
                'last_date_of_operation' => 'max:255',
                'light_weight' => 'max:255',
                'dwt_from' => 'required|max:255',
                'dwt_to' => 'required|max:255',
                'user_identifier' => 'required|max:255',
            ];

            if (!$this->user_identifier) {
                $rules['user_identifier'] = 'required';
            }

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            if (!$this->user_identifier) {
                $this->user_identifier = $request->get('user_identifier');
            }

            $search_entry = SalesPurchaseSearchEntries::where('id', $request->get('id'))->select();
            $search_entry_count = $search_entry->count();
            if (empty($search_entry_count)) {
                return Helper::apiResponse(false, 'Record not found');
            }

            $search_entry->update([
                'vessel_type_id' => $request->get('vessel_type_id'),
                'region_ids' => $request->get('region_ids'),
                'date_available' => $request->get('date_available'),
                'ports_ids' => $request->get('ports_ids') ?? 0,
                'country_ids' => $request->get('country_ids') ?? 0,
                'last_date_of_operation' => $request->get('last_date_of_operation') ?? 0,
                'light_weight' => $request->get('light_weight') ?? 0,
                'dwt_from' => $request->get('dwt_from') ?? 0,
                'dwt_to' => $request->get('dwt_to') ?? 0,
                'user_identifier' => $this->user_identifier,
            ]);

            $updated = SalesPurchaseSearchEntries::where('id', $request->get('id'))->first();

            // LD
            $exploded_ld_region_ids = array_filter(array_map('intval', explode(',', $request->get('region_ids'))));
            $exploded_ld_country_ids = array_filter(array_map('intval', explode(',', $request->get('country_ids'))));
            $exploded_ld_port_ids = array_filter(array_map('intval', explode(',', $request->get('ports_ids'))));

            Helper::attachOrSyncSearchRegion(3, 'LD', $exploded_ld_region_ids, $updated, 'attach');
            Helper::attachOrSyncSearchCountry(3, 'LD', $exploded_ld_country_ids, $updated, 'attach');
            Helper::attachOrSyncSearchPort(3, 'LD', $exploded_ld_port_ids, $updated, 'attach');

            $search_entry = SalesPurchaseSearchEntries::where('id', $request->get('id'))->first();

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
            $deleted_records = SalesPurchaseSearchEntries::whereIn('id', $search_ids_array)->select();
            $deleted_records_count = $deleted_records->count();
            if (empty($deleted_records_count)) {
                return Helper::apiResponse(false, 'Records not found');
            }
            $deleted_records->delete();
            SearchHasRegion::where('type', 3)->whereIn('search_id', $search_ids_array)->delete();
            SearchHasCountry::where('type', 3)->whereIn('search_id', $search_ids_array)->delete();
            SearchHasPort::where('type', 3)->whereIn('search_id', $search_ids_array)->delete();
            return Helper::apiResponse(true, 'Sales purchase search entries deleted successfully', [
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
                'sales_purchase_search_id' => 'required|max:255'
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $columns = Schema::getColumnListing('sales_purchases');

            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'asc');

            if (!in_array($sortBy, $columns)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'asc';
            }

            $sales_purchase_search_id = $request->get('sales_purchase_search_id');
            $sales_purchase_search_entry = SalesPurchaseSearchEntries::where('id', $sales_purchase_search_id)->first();
            $cfg = SearchSettings::forType(3);
            $ops = $cfg['similar_operators'] ?? [];
            $ops_exact = $cfg['exact_operators'] ?? [];
            $mode = SearchSettings::resolveMode($cfg);

            if (empty($sales_purchase_search_entry)) {
                return Helper::apiResponse(false, 'Sales purchase search entry not found!');
            }

            if ($mode === SearchSettings::MODE_SCORING_ONLY) {
                $candidates = SalesPurchase::with(['company'])
                    ->select($this->QUERY_COLUMNS)
                    ->orderBy($sortBy, $sortOrder)
                    ->limit(SearchQueryHelper::candidateLimit($cfg))
                    ->get();

                $ranked = SearchResultRanker::rank(
                    [],
                    $candidates,
                    $cfg,
                    fn ($listing, $settings) => SearchScoreEngine::scoreSales($sales_purchase_search_entry, $listing, $settings)
                );

                return Helper::apiResponse(true, 'Search results fetched!', [
                    'exact' => $ranked['exact'],
                    'similar' => $ranked['similar'],
                    'available_columns' => $columns,
                    'scoring' => SearchQueryHelper::scoringMeta($cfg),
                ], 200);
            }

            // vessel type (expanded via compatibility matrix in hybrid mode)
            $vessel_type_id_query = SearchQueryHelper::findInSetQuery(
                'vessel_type_id',
                $sales_purchase_search_entry->vessel_type_id,
                'vessel',
                $cfg
            );

            // loading region
            $region_id_query = '';
            $explodedIds = explode(',', $sales_purchase_search_entry->region_ids);
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($region_id_query)) $region_id_query .= ' OR ';
                    $region_id_query .= ' FIND_IN_SET("' . $id . '" , region_id) ';
                }
            }

            // loading country
            $country_id_query = '';
            $explodedIds = $sales_purchase_search_entry->country_ids ? explode(',', $sales_purchase_search_entry->country_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($country_id_query)) $country_id_query .= ' OR ';
                    $country_id_query .= ' FIND_IN_SET("' . $id . '" , country_id) ';
                }
            }

            // loading port
            $port_id_query = '';
            $explodedIds = $sales_purchase_search_entry->ports_ids ? explode(',', $sales_purchase_search_entry->ports_ids) : [];
            if (!empty($explodedIds)) {
                foreach ($explodedIds as $id) {
                    if (!empty($port_id_query)) $port_id_query .= ' OR ';
                    $port_id_query .= ' FIND_IN_SET("' . $id . '" , port_id) ';
                }
            }

            // DWT range
            $dwt_range_query = '';
            if ($sales_purchase_search_entry->dwt_from && $sales_purchase_search_entry->dwt_to) {
                $dwt_range_query = '( dwt BETWEEN "' . $sales_purchase_search_entry->dwt_from . '" AND "' . $sales_purchase_search_entry->dwt_to . '" )';
            }


            // final query
            $exact_search_query = '';
            if (!empty($vessel_type_id_query)) {
                $exact_search_query = '(' . $vessel_type_id_query . ')';
            }
            if (!empty($region_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['region'] ?? 'AND') . ' (' . $region_id_query . ')';
            }
            if (!empty($country_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['country'] ?? 'AND') . ' (' . $country_id_query . ')';
            }
            if (!empty($port_id_query)) {
                $exact_search_query .= ' ' . ($ops_exact['port'] ?? 'AND') . ' (' . $port_id_query . ')';
            }
            if (!empty($dwt_range_query)) {
                $exact_search_query .= ' ' . ($ops_exact['dwt'] ?? 'AND') . ' ' . $dwt_range_query;
            }
            if (!empty($sales_purchase_search_entry->date_available)) {
                $exact_search_query .= ' ' . ($ops_exact['date_available'] ?? 'AND') . ' ( date_available = "' . $sales_purchase_search_entry->date_available . '" )';
            }
            if (!empty($sales_purchase_search_entry->last_date_of_operation)) {
                $exact_search_query .= ' ' . ($ops_exact['last_operation_date'] ?? 'AND') . ' ( last_operation_date = "' . $sales_purchase_search_entry->last_date_of_operation . '" )';
            }
            if (!empty($sales_purchase_search_entry->light_weight)) {
                $exact_search_query .= ' ' . ($ops_exact['light_weight'] ?? 'AND') . ' ( light_weight = "' . $sales_purchase_search_entry->light_weight . '" )';
            }

            $similar_search_query = '';
            if (!empty($vessel_type_id_query)) {
                $similar_search_query = '(' . $vessel_type_id_query . ')';
            }
            if (!empty($region_id_query)) {
                $similar_search_query .= ' ' . ($ops['region'] ?? 'AND') . ' (' . $region_id_query . ')';
            }
            if (!empty($country_id_query)) {
                $similar_search_query .= ' ' . ($ops['country'] ?? 'OR') . ' (' . $country_id_query . ')';
            }
            if (!empty($port_id_query)) {
                $similar_search_query .= ' ' . ($ops['port'] ?? 'OR') . ' (' . $port_id_query . ')';
            }
            if (!empty($dwt_range_query)) {
                $similar_search_query .= ' ' . ($ops['dwt'] ?? 'OR') . ' ' . $dwt_range_query;
            }
            if (!empty($sales_purchase_search_entry->date_available)) {
                $similar_search_query .= ' ' . ($ops['date_available'] ?? 'OR') . ' ( date_available = "' . $sales_purchase_search_entry->date_available . '" )';
            }
            if (!empty($sales_purchase_search_entry->last_date_of_operation)) {
                $similar_search_query .= ' ' . ($ops['last_operation_date'] ?? 'OR') . ' ( last_operation_date = "' . $sales_purchase_search_entry->last_date_of_operation . '" )';
            }
            if (!empty($sales_purchase_search_entry->light_weight)) {
                $similar_search_query .= ' ' . ($ops['light_weight'] ?? 'OR') . ' ( light_weight = "' . $sales_purchase_search_entry->light_weight . '" )';
            }


            $sales_purchase_search_result_exact = SalesPurchase::with(['company'])
                ->select($this->QUERY_COLUMNS)
                ->whereRaw($exact_search_query)
                ->orderBy($sortBy, $sortOrder)
                ->get();

            $exact_match_sales_purchase_ids = $sales_purchase_search_result_exact->pluck('id')->toArray();

            $sales_purchase_search_results_similar = SalesPurchase::with(['company'])->select($this->QUERY_COLUMNS)->whereRaw('(' . $similar_search_query . ')');

            if (!empty($exact_match_sales_purchase_ids)) {
                $sales_purchase_search_results_similar->whereNotIn('id', $exact_match_sales_purchase_ids);
            }

            $sales_purchase_search_results_similar = $sales_purchase_search_results_similar
                ->orderBy($sortBy, $sortOrder)
                ->get();

            $ranked = SearchResultRanker::rank(
                $sales_purchase_search_result_exact,
                $sales_purchase_search_results_similar,
                $cfg,
                fn ($listing, $settings) => SearchScoreEngine::scoreSales($sales_purchase_search_entry, $listing, $settings)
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
        return Helper::sendOrCreateChatForSearch($request, 3);
    }

    public function export(Request $request)
    {
        try {
            if ($this->USER_ROLE == 'guest') return Helper::apiResponse(false, 'Unable to process request. Guest API calls are blocked!');

            $validator = Validator::make($request->all(), [
                'sales_purchase_search_id' => 'required|max:255',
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

            $results->search = SalesPurchaseSearchEntries::with([
                'LDRegions',
                'LDCountries',
                'LDPorts',
            ])->where('id', $request->get('sales_purchase_search_id'))->first();

            $toExport = new SalesPurchaseSearchResultsExport($results);

            $exportType = $request->get('export_type');
            $fileType = $request->get('file_type');
            $fileName = 'sales_purchase_export_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
            $exportExtension = \Maatwebsite\Excel\Excel::XLSX;

            if ($fileType == 'csv') {
                $fileName = 'sales_purchase_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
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

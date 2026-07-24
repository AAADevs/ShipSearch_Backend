<?php

namespace App\Http\Controllers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Services\Tools\DemurrageCalculatorService;
use App\Services\Tools\LaytimeCalculatorService;
use App\Services\Tools\QuickCalculatorsService;
use App\Services\Tools\ScenarioAnalysisService;
use App\Services\Tools\VoyageEstimatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ToolsController extends Controller
{
    public function __construct(
        private readonly QuickCalculatorsService $quick,
        private readonly VoyageEstimatorService $voyageEstimator,
        private readonly ScenarioAnalysisService $scenarioAnalysis,
        private readonly LaytimeCalculatorService $laytime,
        private readonly DemurrageCalculatorService $demurrage,
    ) {
    }

    public function voyageDuration(Request $request)
    {
        return $this->runCalc($request, [
            'distance_nm' => 'required|numeric|min:0',
            'speed_knots' => 'required|numeric|gt:0',
        ], fn ($data) => $this->quick->voyageDuration((float) $data['distance_nm'], (float) $data['speed_knots']));
    }

    public function bunker(Request $request)
    {
        return $this->runCalc($request, [
            'consumption_tpd' => 'required|numeric|min:0',
            'days' => 'required|numeric|min:0',
            'price_per_tonne' => 'required|numeric|min:0',
        ], fn ($data) => $this->quick->bunker(
            (float) $data['consumption_tpd'],
            (float) $data['days'],
            (float) $data['price_per_tonne']
        ));
    }

    public function freight(Request $request)
    {
        return $this->runCalc($request, [
            'cargo_mt' => 'required|numeric|min:0',
            'rate_per_mt' => 'required|numeric|min:0',
        ], fn ($data) => $this->quick->freight((float) $data['cargo_mt'], (float) $data['rate_per_mt']));
    }

    public function commission(Request $request)
    {
        return $this->runCalc($request, [
            'freight' => 'required|numeric|min:0',
            'commission_pct' => 'required|numeric|min:0',
        ], fn ($data) => $this->quick->commission((float) $data['freight'], (float) $data['commission_pct']));
    }

    public function hire(Request $request)
    {
        return $this->runCalc($request, [
            'hire_per_day' => 'required|numeric|min:0',
            'days' => 'required|numeric|min:0',
        ], fn ($data) => $this->quick->hire((float) $data['hire_per_day'], (float) $data['days']));
    }

    public function profit(Request $request)
    {
        return $this->runCalc($request, [
            'revenue' => 'required|numeric',
            'expenses' => 'required|numeric',
        ], fn ($data) => $this->quick->profit((float) $data['revenue'], (float) $data['expenses']));
    }

    public function co2(Request $request)
    {
        return $this->runCalc($request, [
            'fuel_tonnes' => 'required|numeric|min:0',
            'emission_factor' => 'nullable|numeric|min:0',
            'fuel_type' => 'nullable|string|in:residual_fo,mgo',
        ], fn ($data) => $this->quick->co2(
            (float) $data['fuel_tonnes'],
            isset($data['emission_factor']) ? (float) $data['emission_factor'] : null,
            $data['fuel_type'] ?? 'residual_fo'
        ));
    }

    public function tce(Request $request)
    {
        return $this->runCalc($request, [
            'net_voyage_revenue' => 'required|numeric',
            'voyage_days' => 'required|numeric|gt:0',
        ], fn ($data) => $this->quick->tce((float) $data['net_voyage_revenue'], (float) $data['voyage_days']));
    }

    public function units(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'from' => 'required|string',
                'to' => 'required|string',
                'value' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $data = $this->quick->convertUnits(
                $request->get('from'),
                $request->get('to'),
                (float) $request->get('value')
            );

            return Helper::apiResponse(true, 'Converted!', $data, 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function voyageEstimate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'compute_days' => 'nullable|boolean',
                'vessel' => 'nullable|array',
                'speeds' => 'nullable|array',
                'consumption' => 'nullable|array',
                'legs' => 'nullable|array',
                'ports' => 'nullable|array',
                'cargo' => 'nullable|array',
                'costs' => 'nullable|array',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $result = $this->voyageEstimator->estimate($request->all());

            return Helper::apiResponse(true, 'Voyage estimate calculated!', $result, 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function voyageEstimateDemo()
    {
        try {
            $input = VoyageEstimatorService::figure2ManualDemoInput();
            $result = $this->voyageEstimator->estimate($input);

            return Helper::apiResponse(true, 'Demo estimate (Figure 2 Manual)!', [
                'input' => $input,
                'result' => $result,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function scenario(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'baseline' => 'required|array',
                'scenarios' => 'required|array|min:1',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $result = $this->scenarioAnalysis->compare(
                $request->get('baseline'),
                $request->get('scenarios')
            );

            return Helper::apiResponse(true, 'Scenario comparison calculated!', $result, 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function laytime(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'commence_at' => 'required|date',
                'complete_at' => 'required|date|after:commence_at',
                'nor_at' => 'nullable|date',
                'terms' => 'nullable',
                'allowed_hours' => 'nullable|numeric|min:0',
                'quantity_mt' => 'nullable|numeric|min:0',
                'load_rate_tpd' => 'nullable|numeric|min:0',
                'interruptions' => 'nullable|array',
                'interruptions.*.start' => 'required_with:interruptions|date',
                'interruptions.*.end' => 'required_with:interruptions|date',
                'interruptions.*.reason' => 'nullable|string|max:64',
                'holidays' => 'nullable|array',
                'holidays.*' => 'date',
                'demurrage_rate_per_day' => 'nullable|numeric|min:0',
                'despatch_rate_per_day' => 'nullable|numeric|min:0',
                'wibon' => 'nullable|boolean',
                'wifpon' => 'nullable|boolean',
                'cqd' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $result = $this->laytime->calculate($request->all());

            return Helper::apiResponse(true, 'Laytime calculated!', $result, 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    public function demurrage(Request $request)
    {
        return $this->runCalc($request, [
            'allowed_hours' => 'required|numeric|min:0',
            'used_hours' => 'required|numeric|min:0',
            'demurrage_rate_per_day' => 'required|numeric|min:0',
            'despatch_rate_per_day' => 'nullable|numeric|min:0',
        ], fn ($data) => $this->demurrage->calculate($data));
    }

    public function laytimeDemo()
    {
        try {
            $input = [
                'nor_at' => '2026-07-01T08:00:00',
                'commence_at' => '2026-07-01T14:00:00',
                'complete_at' => '2026-07-07T02:00:00',
                'terms' => ['SHEX', 'WWD'],
                'allowed_hours' => 120,
                'demurrage_rate_per_day' => 18000,
                'despatch_rate_per_day' => 9000,
                'wibon' => true,
                'interruptions' => [
                    [
                        'start' => '2026-07-03T10:00:00',
                        'end' => '2026-07-03T18:00:00',
                        'reason' => 'rain',
                    ],
                ],
                'holidays' => [],
            ];
            $result = $this->laytime->calculate($input);

            return Helper::apiResponse(true, 'Demo laytime calculated!', [
                'input' => $input,
                'result' => $result,
            ], 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }

    private function runCalc(Request $request, array $rules, callable $fn)
    {
        try {
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $data = $fn($validator->validated());

            return Helper::apiResponse(true, 'Calculated!', $data, 200);
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}

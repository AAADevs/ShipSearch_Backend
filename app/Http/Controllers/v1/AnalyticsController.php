<?php

namespace App\Http\Controllers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Services\Analytics\DashboardAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use Throwable;

class AnalyticsController extends Controller
{
    public function __construct(private readonly DashboardAnalyticsService $analytics)
    {
    }

    /**
     * Load-board style dashboard analytics cards.
     *
     * Query params:
     * - scope: platform|company|user (default: platform)
     * - period_days: int 1-90 (default: 7)
     */
    public function dashboard(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'scope' => 'nullable|string|in:platform,company,user',
                'period_days' => 'nullable|integer|min:1|max:90',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $scope = $request->get('scope', DashboardAnalyticsService::SCOPE_PLATFORM);
            $periodDays = (int) $request->get('period_days', 7);

            $data = $this->analytics->dashboard($scope, $periodDays);

            return Helper::apiResponse(true, 'Analytics fetched!', $data, 200);
        } catch (InvalidArgumentException $e) {
            return Helper::apiResponse(false, $e->getMessage());
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}

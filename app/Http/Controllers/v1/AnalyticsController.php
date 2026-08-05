<?php

namespace App\Http\Controllers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Services\Analytics\DashboardAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
     * Guests: platform data only (no 401).
     * Authenticated: platform, organization, and user data.
     *
     * Query params:
     * - period_days: int 1-90 (default: 7)
     */
    public function dashboard(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'period_days' => 'nullable|integer|min:1|max:90',
            ]);

            if ($validator->fails()) {
                return Helper::apiResponse(false, $validator->getMessageBag()->first());
            }

            $periodDays = (int) $request->get('period_days', 7);
            $data = $this->analytics->dashboardForViewer(Auth::check(), $periodDays);

            return Helper::apiResponse(true, 'Analytics fetched!', $data, 200);
        } catch (InvalidArgumentException $e) {
            return Helper::apiResponse(false, $e->getMessage());
        } catch (Throwable $th) {
            return Helper::apiResponse(false, $th->getMessage());
        }
    }
}

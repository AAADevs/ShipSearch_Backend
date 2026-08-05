<?php

namespace App\Services\Analytics;

use App\Models\CargoVesselMatch;
use App\Models\SalesPurchase;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use App\Services\Matching\MatchingService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

class DashboardAnalyticsService
{
    public const SCOPE_PLATFORM = 'platform';
    public const SCOPE_COMPANY = 'company';
    public const SCOPE_USER = 'user';

    public const SCOPES = [
        self::SCOPE_PLATFORM,
        self::SCOPE_COMPANY,
        self::SCOPE_USER,
    ];

    /**
     * Build dashboard analytics for the current viewer.
     *
     * Guests receive only `platform`. Authenticated users receive
     * `platform`, `organization` (company scope), and `user`.
     */
    public function dashboardForViewer(bool $authenticated, int $periodDays = 7): array
    {
        $periodDays = max(1, min($periodDays, 90));

        $payload = [
            'period_days' => $periodDays,
            'period_label' => "Last {$periodDays} days",
            'platform' => $this->dashboard(self::SCOPE_PLATFORM, $periodDays),
        ];

        if (!$authenticated) {
            $payload['available_scopes'] = [self::SCOPE_PLATFORM];

            return $payload;
        }

        $user = Auth::user();
        $payload['organization'] = !empty($user?->company_id)
            ? $this->dashboard(self::SCOPE_COMPANY, $periodDays)
            : null;
        $payload['user'] = $this->dashboard(self::SCOPE_USER, $periodDays);
        $payload['available_scopes'] = [
            self::SCOPE_PLATFORM,
            'organization',
            self::SCOPE_USER,
        ];

        return $payload;
    }

    public function dashboard(string $scope = self::SCOPE_PLATFORM, int $periodDays = 7): array
    {
        $scope = strtolower($scope);
        if (!in_array($scope, self::SCOPES, true)) {
            throw new InvalidArgumentException('Invalid scope. Allowed: platform, company, user.');
        }

        $periodDays = max(1, min($periodDays, 90));
        $user = Auth::user();

        if ($scope === self::SCOPE_COMPANY && empty($user?->company_id)) {
            throw new InvalidArgumentException('Company scope requires the user to belong to a company.');
        }

        $now = Carbon::now();
        $periodStart = $now->copy()->subDays($periodDays);
        $previousStart = $now->copy()->subDays($periodDays * 2);

        $cargoQuery = $this->applyListingScope(Cargo::query(), $scope, $user);
        $vesselQuery = $this->applyListingScope(VesselCharter::query(), $scope, $user);
        $saleQuery = $this->applyListingScope(SalesPurchase::query(), $scope, $user);

        $activeCargoCount = (clone $cargoQuery)
            ->where('laycan_date_to', '>=', $now)
            ->count();

        $activeVesselCount = (clone $vesselQuery)
            ->where(function (Builder $q) use ($now) {
                $q->where('laycan_date_to', '>=', $now)
                    ->orWhere(function (Builder $inner) use ($now) {
                        $inner->where(function (Builder $nullLaycan) {
                            $nullLaycan->whereNull('laycan_date_to')
                                ->orWhere('laycan_date_to', 0)
                                ->orWhere('laycan_date_to', '');
                        })->whereRaw('DATE_ADD(laycan_date_from, INTERVAL 30 DAY) >= ?', [$now]);
                    });
            })
            ->count();

        // Sales board currently has no laycan-style expiry filter.
        $activeSaleCount = (clone $saleQuery)->count();

        $cargoPeriodNew = (clone $cargoQuery)->where('created_at', '>=', $periodStart)->count();
        $cargoPreviousNew = (clone $cargoQuery)
            ->where('created_at', '>=', $previousStart)
            ->where('created_at', '<', $periodStart)
            ->count();

        $vesselPeriodNew = (clone $vesselQuery)->where('created_at', '>=', $periodStart)->count();
        $vesselPreviousNew = (clone $vesselQuery)
            ->where('created_at', '>=', $previousStart)
            ->where('created_at', '<', $periodStart)
            ->count();

        $salePeriodNew = (clone $saleQuery)->where('created_at', '>=', $periodStart)->count();
        $salePreviousNew = (clone $saleQuery)
            ->where('created_at', '>=', $previousStart)
            ->where('created_at', '<', $periodStart)
            ->count();

        $cargoMatchPeriod = $this->matchCount(
            MatchingService::DIRECTION_CARGO_TO_VESSEL,
            $scope,
            $user,
            $periodStart,
            $now
        );
        $cargoMatchPrevious = $this->matchCount(
            MatchingService::DIRECTION_CARGO_TO_VESSEL,
            $scope,
            $user,
            $previousStart,
            $periodStart
        );

        $vesselMatchPeriod = $this->matchCount(
            MatchingService::DIRECTION_VESSEL_TO_CARGO,
            $scope,
            $user,
            $periodStart,
            $now
        );
        $vesselMatchPrevious = $this->matchCount(
            MatchingService::DIRECTION_VESSEL_TO_CARGO,
            $scope,
            $user,
            $previousStart,
            $periodStart
        );

        $periodLabel = "Last {$periodDays} days";

        return [
            'scope' => $scope,
            'period_days' => $periodDays,
            'period_label' => $periodLabel,
            'available_scopes' => self::SCOPES,
            'cards' => [
                $this->card(
                    key: 'active_cargo_listings',
                    label: 'Active Cargo Listings',
                    count: $activeCargoCount,
                    periodCount: $cargoPeriodNew,
                    previousPeriodCount: $cargoPreviousNew,
                    periodDays: $periodDays,
                    periodLabel: $periodLabel,
                    linkLabel: 'View all cargoes',
                    linkHint: 'cargo_board'
                ),
                $this->card(
                    key: 'vessel_for_charter',
                    label: 'Vessel for Charter',
                    count: $activeVesselCount,
                    periodCount: $vesselPeriodNew,
                    previousPeriodCount: $vesselPreviousNew,
                    periodDays: $periodDays,
                    periodLabel: $periodLabel,
                    linkLabel: 'View all vessels',
                    linkHint: 'vessel_charter_board'
                ),
                $this->card(
                    key: 'ships_for_sale',
                    label: 'Ships for Sale',
                    count: $activeSaleCount,
                    periodCount: $salePeriodNew,
                    previousPeriodCount: $salePreviousNew,
                    periodDays: $periodDays,
                    periodLabel: $periodLabel,
                    linkLabel: 'View all ships',
                    linkHint: 'sales_board'
                ),
                $this->card(
                    key: 'new_cargo_matches',
                    label: 'New Cargo Matches',
                    count: $cargoMatchPeriod,
                    periodCount: $cargoMatchPeriod,
                    previousPeriodCount: $cargoMatchPrevious,
                    periodDays: $periodDays,
                    periodLabel: $periodLabel,
                    linkLabel: 'View matches',
                    linkHint: 'cargo_matches',
                    usePeriodCountAsPrimary: true
                ),
                $this->card(
                    key: 'new_vessel_matches',
                    label: 'New Vessel Matches',
                    count: $vesselMatchPeriod,
                    periodCount: $vesselMatchPeriod,
                    previousPeriodCount: $vesselMatchPrevious,
                    periodDays: $periodDays,
                    periodLabel: $periodLabel,
                    linkLabel: 'View matches',
                    linkHint: 'vessel_matches',
                    usePeriodCountAsPrimary: true
                ),
            ],
        ];
    }

    private function applyListingScope(Builder $query, string $scope, $user): Builder
    {
        return match ($scope) {
            self::SCOPE_USER => $query->where('posted_by_id', $user->id),
            self::SCOPE_COMPANY => $query->where('company_id', $user->company_id),
            default => $query,
        };
    }

    private function matchCount(
        string $direction,
        string $scope,
        $user,
        Carbon $from,
        Carbon $to
    ): int {
        $query = CargoVesselMatch::query()
            ->where('direction', $direction)
            ->where('computed_at', '>=', $from)
            ->where('computed_at', '<', $to);

        if ($scope === self::SCOPE_PLATFORM) {
            return $query->count();
        }

        if ($direction === MatchingService::DIRECTION_CARGO_TO_VESSEL) {
            $cargoIds = $this->applyListingScope(Cargo::query(), $scope, $user)
                ->pluck('cargo_id')
                ->filter()
                ->all();

            if (empty($cargoIds)) {
                return 0;
            }

            return $query->whereIn('cargo_id', $cargoIds)->count();
        }

        $vesselIds = $this->applyListingScope(VesselCharter::query(), $scope, $user)
            ->pluck('vessel_id')
            ->filter()
            ->all();

        if (empty($vesselIds)) {
            return 0;
        }

        return $query->whereIn('vessel_id', $vesselIds)->count();
    }

    private function card(
        string $key,
        string $label,
        int $count,
        int $periodCount,
        int $previousPeriodCount,
        int $periodDays,
        string $periodLabel,
        string $linkLabel,
        string $linkHint,
        bool $usePeriodCountAsPrimary = false
    ): array {
        $primary = $usePeriodCountAsPrimary ? $periodCount : $count;
        $changePercent = $this->percentChange($periodCount, $previousPeriodCount);

        return [
            'key' => $key,
            'label' => $label,
            'count' => $primary,
            'total_active' => $usePeriodCountAsPrimary ? null : $count,
            'period_count' => $periodCount,
            'previous_period_count' => $previousPeriodCount,
            'change_percent' => $changePercent,
            'trend' => $this->trend($changePercent),
            'period_days' => $periodDays,
            'period_label' => $periodLabel,
            'link_label' => $linkLabel,
            'link_hint' => $linkHint,
        ];
    }

    private function percentChange(int $current, int $previous): ?float
    {
        if ($previous === 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function trend(?float $changePercent): string
    {
        if ($changePercent === null || $changePercent == 0.0) {
            return 'flat';
        }

        return $changePercent > 0 ? 'up' : 'down';
    }
}

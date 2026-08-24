<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\DonationItem;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\Warehouse;
use App\Services\AlertCenterService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AlertCenterService $alertCenter): View
    {
        $user = auth()->user();
        $alertSettings = $alertCenter->settings();
        $warningDays = $alertSettings['expiry_warning_days'];
        $lowStockThreshold = $alertSettings['low_stock_threshold'];

        $stats = Cache::remember('dashboard.stats', 300, function () {
            return [
                'warehouses' => Warehouse::active()->count(),
                'families' => Family::count(),
                'items' => Inventory::inActiveWarehouse()->count(),
                'totalStock' => (int) Inventory::inActiveWarehouse()->sum('quantity'),
                'distributions' => Distribution::completed()->count(),
                'distributionsToday' => Distribution::completed()->whereDate('distribution_date', today())->count(),
            ];
        });

        $lowStock = $user->hasPermission('inventories.view') ? Inventory::inActiveWarehouse()->with('warehouse')
            ->where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity')
            ->limit(5)
            ->get() : collect();

        $expiringSoon = $user->hasPermission('inventories.view') ? Inventory::inActiveWarehouse()->with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($warningDays))
            ->where('expiry_date', '>=', now()->startOfDay())
            ->orderBy('expiry_date')
            ->limit(5)
            ->get() : collect();

        $expired = $user->hasPermission('inventories.view') ? Inventory::inActiveWarehouse()->with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now()->startOfDay())
            ->orderBy('expiry_date')
            ->limit(5)
            ->get() : collect();

        $recentDistributions = $user->hasPermission('distributions.view') ? Distribution::completed()->with(['family', 'item.warehouse'])
            ->when(! $user->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->limit(5)
            ->get() : collect();

        $distributionTrend = $user->hasPermission('distributions.view') ? Distribution::query()
            ->completed()
            ->when(! $user->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $user->id))
            ->selectRaw('DATE(distribution_date) as day, COUNT(*) as total')
            ->whereDate('distribution_date', '>=', now()->subDays(6))
            ->groupBy('day')->orderBy('day')->pluck('total', 'day') : collect();
        $visibleDistributionsToday = $user->hasPermission('distributions.view')
            ? Distribution::query()
                ->completed()
                ->whereDate('distribution_date', today())
                ->when(! $user->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $user->id))
                ->count()
            : 0;

        $alerts = $user->hasPermission('alerts.view') ? $alertCenter->alerts() : collect();

        $kpis = $user->hasPermission('distributions.view')
            ? $this->distributionKpis($user)
            : null;

        $inventoryHealth = $user->hasPermission('inventories.view')
            ? $this->inventoryHealth($stats['items'], $lowStockThreshold, $warningDays)
            : null;

        $donationBalance = $user->hasPermission('donations.view') && $user->hasPermission('distributions.view')
            ? $this->donationBalance($user)
            : null;

        return view('dashboard', [
            'stats' => $stats,
            'lowStock' => $lowStock,
            'expiringSoon' => $expiringSoon,
            'expired' => $expired,
            'recentDistributions' => $recentDistributions,
            'maxPerMonth' => config('aid.max_distributions_per_family_per_month', 0),
            'warningDays' => $warningDays,
            'lowStockThreshold' => $lowStockThreshold,
            'distributionTrend' => $distributionTrend,
            'visibleDistributionsToday' => $visibleDistributionsToday,
            'alertSummary' => $alertCenter->summary($alerts),
            'priorityAlerts' => $alerts->take(4),
            'kpis' => $kpis,
            'inventoryHealth' => $inventoryHealth,
            'donationBalance' => $donationBalance,
        ]);
    }

    /**
     * Month-over-month distribution volume, family coverage, top items and
     * the warehouse breakdown for the running month — scoped to the user's
     * own records unless they hold `distributions.view_all`.
     */
    private function distributionKpis($user): array
    {
        $scopeToOwner = ! $user->hasPermission('distributions.view_all');
        $monthStart = now()->startOfMonth()->toDateString();
        $lastMonthStart = now()->subMonthNoOverflow()->startOfMonth()->toDateString();
        $lastMonthEnd = now()->subMonthNoOverflow()->endOfMonth()->toDateString();
        $today = now()->toDateString();

        $baseQuery = fn () => Distribution::query()
            ->completed()
            ->when($scopeToOwner, fn ($query) => $query->where('user_id', $user->id));

        $unitsThisMonth = (int) $baseQuery()
            ->whereBetween('distribution_date', [$monthStart, $today])->sum('quantity_distributed');
        $unitsLastMonth = (int) $baseQuery()
            ->whereBetween('distribution_date', [$lastMonthStart, $lastMonthEnd])->sum('quantity_distributed');
        $changePercent = $unitsLastMonth > 0
            ? (int) round((($unitsThisMonth - $unitsLastMonth) / $unitsLastMonth) * 100)
            : ($unitsThisMonth > 0 ? 100 : 0);

        $familiesServed = (int) $baseQuery()
            ->whereBetween('distribution_date', [$monthStart, $today])
            ->distinct('family_id')->count('family_id');
        $totalFamilies = Family::count();
        $coveragePercent = $totalFamilies > 0 ? (int) round(($familiesServed / $totalFamilies) * 100) : 0;

        $topItems = $baseQuery()
            ->select('item_id', DB::raw('SUM(quantity_distributed) as total'))
            ->whereBetween('distribution_date', [$monthStart, $today])
            ->groupBy('item_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('item:id,item_name')
            ->get();
        $topItemsPeak = max(1, (int) ($topItems->first()->total ?? 0));

        $warehouseBreakdown = DB::table('distributions')
            ->join('inventories', 'distributions.item_id', '=', 'inventories.id')
            ->join('warehouses', 'inventories.warehouse_id', '=', 'warehouses.id')
            ->when($scopeToOwner, fn ($query) => $query->where('distributions.user_id', $user->id))
            ->where('distributions.status', 'completed')
            ->whereBetween('distributions.distribution_date', [$monthStart, $today])
            ->selectRaw('warehouses.warehouse_name, SUM(distributions.quantity_distributed) as total')
            ->groupBy('warehouses.warehouse_name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
        $warehousePeak = max(1, (int) ($warehouseBreakdown->first()->total ?? 0));

        return compact(
            'unitsThisMonth', 'unitsLastMonth', 'changePercent',
            'familiesServed', 'totalFamilies', 'coveragePercent',
            'topItems', 'topItemsPeak', 'warehouseBreakdown', 'warehousePeak',
        );
    }

    /** Stock-health mix across the whole inventory, for a single-glance ring. */
    private function inventoryHealth(int $totalItems, int $lowStockThreshold, int $warningDays): array
    {
        $outOfStock = Inventory::inActiveWarehouse()->where('quantity', '<=', 0)->count();
        $lowStock = Inventory::inActiveWarehouse()->where('quantity', '>', 0)->where('quantity', '<=', $lowStockThreshold)->count();
        $healthy = max(0, $totalItems - $outOfStock - $lowStock);

        $expired = Inventory::inActiveWarehouse()->whereNotNull('expiry_date')->where('expiry_date', '<', now()->startOfDay())->count();
        $expiringSoon = Inventory::inActiveWarehouse()->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now()->startOfDay(), now()->addDays($warningDays)])->count();

        $healthyPercent = $totalItems > 0 ? (int) round(($healthy / $totalItems) * 100) : 100;

        return compact('outOfStock', 'lowStock', 'healthy', 'healthyPercent', 'expired', 'expiringSoon');
    }

    /**
     * Units received via donations vs. units distributed, for the running month
     * plus the preceding five — one grouped query per series gives both the
     * month-over-month change and the sparkline trend without N extra queries.
     */
    private function donationBalance($user): array
    {
        $today = now();
        $rangeStart = $today->copy()->subMonthsNoOverflow(5)->startOfMonth();

        // Grouped in PHP rather than SQL (DATE_FORMAT is MySQL-only and the test
        // suite runs on SQLite) — the row counts here are small enough that this
        // costs nothing meaningful.
        $receivedByMonth = DonationItem::query()
            ->join('donations', 'donations.id', '=', 'donation_items.donation_id')
            ->where('donations.status', 'received')
            ->where('donations.donation_date', '>=', $rangeStart)
            ->get(['donations.donation_date as date', 'donation_items.quantity'])
            ->groupBy(fn ($row) => \Illuminate\Support\Carbon::parse($row->date)->format('Y-m'))
            ->map(fn ($rows) => $rows->sum('quantity'));

        $distributedByMonth = Distribution::query()
            ->completed()
            ->when(! $user->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $user->id))
            ->where('distribution_date', '>=', $rangeStart)
            ->get(['distribution_date', 'quantity_distributed'])
            ->groupBy(fn ($row) => \Illuminate\Support\Carbon::parse($row->distribution_date)->format('Y-m'))
            ->map(fn ($rows) => $rows->sum('quantity_distributed'));

        $months = collect(range(5, 0))->map(fn ($i) => $today->copy()->subMonthsNoOverflow($i)->format('Y-m'));
        $receivedTrend = $months->map(fn ($ym) => (int) ($receivedByMonth[$ym] ?? 0))->values()->all();
        $distributedTrend = $months->map(fn ($ym) => (int) ($distributedByMonth[$ym] ?? 0))->values()->all();

        $received = end($receivedTrend);
        $distributed = end($distributedTrend);
        $receivedLastMonth = $receivedTrend[count($receivedTrend) - 2] ?? 0;
        $distributedLastMonth = $distributedTrend[count($distributedTrend) - 2] ?? 0;

        $receivedChangePercent = $receivedLastMonth > 0
            ? (int) round((($received - $receivedLastMonth) / $receivedLastMonth) * 100)
            : ($received > 0 ? 100 : 0);
        $distributedChangePercent = $distributedLastMonth > 0
            ? (int) round((($distributed - $distributedLastMonth) / $distributedLastMonth) * 100)
            : ($distributed > 0 ? 100 : 0);

        $peak = max(1, $received, $distributed);

        // A drop/rise at or beyond this magnitude is flagged "severe" in the UI (bold
        // badge, warning border) so an unusual swing stands out from routine variation.
        $severeChangeThreshold = 50;

        return compact(
            'received', 'distributed', 'peak',
            'receivedChangePercent', 'distributedChangePercent',
            'receivedTrend', 'distributedTrend',
        ) + [
            'receivedSpark' => $this->sparkline($receivedTrend),
            'distributedSpark' => $this->sparkline($distributedTrend),
            'receivedTrendDirection' => $this->trendDirection($receivedChangePercent),
            'distributedTrendDirection' => $this->trendDirection($distributedChangePercent),
            'receivedSeverity' => abs($receivedChangePercent) >= $severeChangeThreshold ? 'severe' : 'normal',
            'distributedSeverity' => abs($distributedChangePercent) >= $severeChangeThreshold ? 'severe' : 'normal',
            // The sparkline itself only turns red/green for a severe swing — a routine
            // 10% dip keeps the tile's own color instead of reading as an alarm.
            'receivedSparkTone' => abs($receivedChangePercent) >= $severeChangeThreshold ? $this->trendDirection($receivedChangePercent) : 'neutral',
            'distributedSparkTone' => abs($distributedChangePercent) >= $severeChangeThreshold ? $this->trendDirection($distributedChangePercent) : 'neutral',
            'receivedLastMonth' => $receivedLastMonth,
            'distributedLastMonth' => $distributedLastMonth,
            'lastMonthLabel' => $this->arabicMonthName($today->copy()->subMonthNoOverflow()),
            'currentMonthLabel' => $this->arabicMonthName($today),
        ];
    }

    /** Gregorian month name in Arabic, since the app doesn't run under an Arabic Carbon locale. */
    private function arabicMonthName(\Illuminate\Support\Carbon $date): string
    {
        $months = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو',
            7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];

        return $months[(int) $date->format('n')];
    }

    /**
     * SVG smooth-path string (viewBox 0 0 120 56) for a KPI tile's mini trend line.
     *
     * Scaled against the series' own min/max (not against 0) so the line always uses the
     * full chart height to show relative month-to-month movement — scaling from 0 flattens
     * series that never approach zero, and exaggerates a single outlier month into a sharp
     * spike. Points are joined with quadratic curves through their midpoints (a common
     * no-library "smoothing" trick) so the line reads as a soft curve, ending in a dot that
     * marks the current month.
     */
    private function sparkline(array $trend): array
    {
        $min = min($trend);
        $range = max(1, max($trend) - $min);
        $count = count($trend);
        // Symmetric 8px padding above and below (viewBox height 56, midpoint 28) so the
        // drawn band sits vertically centered in the chart area, not hugging one edge.
        $top = 8;
        $bottom = 48;
        // A little horizontal padding too — without it the first point sits exactly on
        // x=0, so its round line-cap gets clipped in half by the viewBox edge instead of
        // rendering as a full rounded tip.
        $xPad = 3;

        $points = [];
        foreach ($trend as $i => $value) {
            $x = $count > 1 ? round($xPad + $i * ((120 - 2 * $xPad) / ($count - 1))) : 60;
            $y = $bottom - (int) round((($value - $min) / $range) * ($bottom - $top));
            $points[] = [$x, $y];
        }

        [$startX, $startY] = $points[0];
        $path = "M {$startX},{$startY}";
        for ($i = 1; $i < $count; $i++) {
            [$prevX, $prevY] = $points[$i - 1];
            [$x, $y] = $points[$i];

            if ($i === $count - 1) {
                $path .= " L {$x},{$y}";
            } else {
                $midX = ($prevX + $x) / 2;
                $midY = ($prevY + $y) / 2;
                $path .= " Q {$prevX},{$prevY} {$midX},{$midY}";
            }
        }

        [$lastX, $lastY] = end($points);

        // Mark the period's highest month distinctly from the current-month dot, unless
        // the current month happens to be the peak itself (then one dot already covers it).
        $peakIndex = array_keys($trend, max($trend), true)[0];
        $peakPoint = $peakIndex === $count - 1 ? null : $points[$peakIndex];

        return [
            'path' => $path,
            'lastX' => $lastX,
            'lastY' => $lastY,
            'peakX' => $peakPoint[0] ?? null,
            'peakY' => $peakPoint[1] ?? null,
        ];
    }

    /** 'up' | 'down' | 'flat', driving both the trend badge color and its arrow glyph. */
    private function trendDirection(int $changePercent): string
    {
        return $changePercent > 0 ? 'up' : ($changePercent < 0 ? 'down' : 'flat');
    }
}

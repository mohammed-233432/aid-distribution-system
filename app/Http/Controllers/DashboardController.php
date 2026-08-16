<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\Warehouse;
use App\Services\AlertCenterService;
use Illuminate\Support\Facades\Cache;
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
                'warehouses' => Warehouse::count(),
                'families' => Family::count(),
                'items' => Inventory::count(),
                'totalStock' => (int) Inventory::sum('quantity'),
                'distributions' => Distribution::count(),
                'distributionsToday' => Distribution::whereDate('distribution_date', today())->count(),
            ];
        });

        $lowStock = $user->hasPermission('inventories.view') ? Inventory::with('warehouse')
            ->where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity')
            ->limit(5)
            ->get() : collect();

        $expiringSoon = $user->hasPermission('inventories.view') ? Inventory::with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($warningDays))
            ->where('expiry_date', '>=', now()->startOfDay())
            ->orderBy('expiry_date')
            ->limit(5)
            ->get() : collect();

        $expired = $user->hasPermission('inventories.view') ? Inventory::with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now()->startOfDay())
            ->orderBy('expiry_date')
            ->limit(5)
            ->get() : collect();

        $recentDistributions = $user->hasPermission('distributions.view') ? Distribution::with(['family', 'item.warehouse'])
            ->when(! $user->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->limit(5)
            ->get() : collect();

        $distributionTrend = $user->hasPermission('distributions.view') ? Distribution::query()
            ->when(! $user->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $user->id))
            ->selectRaw('DATE(distribution_date) as day, COUNT(*) as total')
            ->whereDate('distribution_date', '>=', now()->subDays(6))
            ->groupBy('day')->orderBy('day')->pluck('total', 'day') : collect();
        $visibleDistributionsToday = $user->hasPermission('distributions.view')
            ? Distribution::query()
                ->whereDate('distribution_date', today())
                ->when(! $user->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $user->id))
                ->count()
            : 0;

        $alerts = $user->hasPermission('alerts.view') ? $alertCenter->alerts() : collect();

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
        ]);
    }
}

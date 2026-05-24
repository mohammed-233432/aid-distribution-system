<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\Warehouse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $warningDays = config('aid.expiry_warning_days', 30);

        $lowStock = Inventory::with('warehouse')
            ->where('quantity', '<', 50)
            ->orderBy('quantity')
            ->limit(5)
            ->get();

        $expiringSoon = Inventory::with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($warningDays))
            ->where('expiry_date', '>=', now()->startOfDay())
            ->orderBy('expiry_date')
            ->limit(5)
            ->get();

        $expired = Inventory::with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now()->startOfDay())
            ->orderBy('expiry_date')
            ->limit(5)
            ->get();

        $recentDistributions = Distribution::with(['family', 'item.warehouse'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'stats' => [
                'warehouses' => Warehouse::count(),
                'families' => Family::count(),
                'items' => Inventory::count(),
                'totalStock' => Inventory::sum('quantity'),
                'distributions' => Distribution::count(),
                'distributionsToday' => Distribution::whereDate('distribution_date', today())->count(),
            ],
            'lowStock' => $lowStock,
            'expiringSoon' => $expiringSoon,
            'expired' => $expired,
            'recentDistributions' => $recentDistributions,
            'maxPerMonth' => config('aid.max_distributions_per_family_per_month', 0),
            'warningDays' => $warningDays,
        ]);
    }
}

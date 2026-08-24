<?php

namespace App\Http\Controllers;

use App\Models\InventoryBatch;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryBatchController extends Controller
{
    public function index(Request $request): View
    {
        $query = InventoryBatch::query()
            ->whereHas('inventory.warehouse', fn ($warehouses) => $warehouses->active())
            ->with(['inventory.warehouse', 'source', 'createdBy']);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($rows) use ($search) {
                $rows->where('batch_number', 'like', "%{$search}%")
                    ->orWhereHas('inventory', fn ($items) => $items->where('item_name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('warehouse_id')) {
            $query->whereHas('inventory', fn ($items) => $items->where('warehouse_id', $request->integer('warehouse_id')));
        }

        if ($request->filled('inventory_id')) {
            $query->where('inventory_id', $request->integer('inventory_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        match ($request->input('expiry')) {
            'expired' => $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<', today()),
            'soon' => $query->whereBetween('expiry_date', [today(), today()->addDays(config('aid.expiry_warning_days', 30))]),
            'valid' => $query->where(fn ($rows) => $rows->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', today())),
            default => null,
        };

        $batches = $query->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date')
            ->latest('id')
            ->paginate(config('aid.pagination_per_page', 8))
            ->withQueryString();
        $stats = [
            'available_quantity' => InventoryBatch::available()->sum('quantity_remaining'),
            'active' => InventoryBatch::available()->count(),
            'expiring' => InventoryBatch::available()->whereBetween('expiry_date', [today(), today()->addDays(config('aid.expiry_warning_days', 30))])->count(),
            'expired' => InventoryBatch::available()->whereNotNull('expiry_date')->whereDate('expiry_date', '<', today())->count(),
        ];

        return view('inventory-batches.index', [
            'batches' => $batches,
            'stats' => $stats,
            'statuses' => InventoryBatch::STATUSES,
            'warehouses' => Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']),
        ]);
    }

    public function show(InventoryBatch $inventoryBatch): View
    {
        $inventoryBatch->load([
            'inventory.warehouse',
            'source',
            'createdBy',
            'allocations' => fn ($query) => $query->with(['distribution.family', 'distribution.user'])->latest()->limit(20),
        ]);

        return view('inventory-batches.show', ['batch' => $inventoryBatch]);
    }
}

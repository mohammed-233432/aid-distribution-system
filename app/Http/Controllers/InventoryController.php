<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockTransferItem;
use App\Models\SystemSetting;
use App\Models\Warehouse;
use App\Services\AuditTrail;
use App\Services\InventoryBatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Inventory::with('warehouse')->withCount('batches')->latest();

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('search')) {
            $query->where('item_name', 'like', '%'.$request->search.'%');
        }

        $inventories = $query->paginate(config('aid.pagination_per_page', 8))->withQueryString();
        $warehouses = Warehouse::orderBy('warehouse_name')->get();
        $lowStockThreshold = SystemSetting::alertSettings()['low_stock_threshold'];

        return view('inventories.index', compact('inventories', 'warehouses', 'lowStockThreshold'));
    }

    public function create(): View
    {
        $warehouses = Warehouse::orderBy('warehouse_name')->get();

        return view('inventories.create', compact('warehouses'));
    }

    public function show(Inventory $inventory): View
    {
        $inventory->load('warehouse');
        $settings = SystemSetting::alertSettings();
        $batches = $inventory->batches()->with('createdBy')
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date')->latest('received_at')->get();
        $activeBatches = $batches->where('status', 'active')->where('quantity_remaining', '>', 0);
        $expiredBatches = $activeBatches->filter(fn ($batch) => $batch->expiry_date?->isBefore(today()) ?? false);
        $expiringBatches = $activeBatches->filter(fn ($batch) => $batch->expiry_date
            && ! $batch->expiry_date->isBefore(today())
            && $batch->expiry_date->lte(today()->addDays($settings['expiry_warning_days'])));

        $distributions = $inventory->distributions()->with(['family', 'campaign', 'user'])
            ->latest('distribution_date')->latest('id')->limit(8)->get();
        $donationItems = $inventory->donationItems()->with(['donation.organization', 'donation.campaign'])
            ->whereHas('donation', fn ($query) => $query->where('status', 'received'))
            ->latest('id')->limit(8)->get();
        $transferItems = StockTransferItem::query()
            ->where(fn ($query) => $query->where('source_inventory_id', $inventory->id)
                ->orWhere('destination_inventory_id', $inventory->id))
            ->with(['stockTransfer.sourceWarehouse', 'stockTransfer.destinationWarehouse'])
            ->latest('id')->limit(8)->get();
        $movements = $inventory->stockMovements()->with('user')->latest()->limit(15)->get();

        $trendStart = now()->subMonths(5)->startOfMonth();
        $trendRows = $inventory->distributions()->whereDate('distribution_date', '>=', $trendStart)->get();
        $distributionTrend = collect(range(5, 0))->map(function ($offset) use ($trendRows) {
            $month = now()->subMonths($offset);
            $key = $month->format('Y-m');

            return [
                'key' => $key,
                'label' => $month->format('m/Y'),
                'quantity' => (int) $trendRows->filter(fn ($row) => $row->distribution_date->format('Y-m') === $key)->sum('quantity_distributed'),
            ];
        });
        $outflowLast30Days = (int) $inventory->distributions()
            ->whereDate('distribution_date', '>=', today()->subDays(29))->sum('quantity_distributed');
        $averageDailyOutflow = $outflowLast30Days / 30;
        $estimatedRunwayDays = $averageDailyOutflow > 0 ? (int) floor($inventory->quantity / $averageDailyOutflow) : null;
        $stockState = $inventory->quantity <= 0
            ? ['key' => 'critical', 'label' => 'نافد']
            : ($inventory->quantity <= $settings['low_stock_threshold']
                ? ['key' => 'warning', 'label' => 'منخفض']
                : ['key' => 'healthy', 'label' => 'مستقر']);

        return view('inventories.show', [
            'inventory' => $inventory,
            'batches' => $batches,
            'activeBatches' => $activeBatches,
            'expiredBatches' => $expiredBatches,
            'expiringBatches' => $expiringBatches,
            'distributions' => $distributions,
            'donationItems' => $donationItems,
            'transferItems' => $transferItems,
            'movements' => $movements,
            'distributionTrend' => $distributionTrend,
            'trendPeak' => max(1, (int) $distributionTrend->max('quantity')),
            'outflowLast30Days' => $outflowLast30Days,
            'estimatedRunwayDays' => $estimatedRunwayDays,
            'stockState' => $stockState,
            'lowStockThreshold' => $settings['low_stock_threshold'],
            'expiryWarningDays' => $settings['expiry_warning_days'],
            'distributedTotal' => (int) $inventory->distributions()->sum('quantity_distributed'),
            'receivedTotal' => (int) $inventory->donationItems()->whereHas('donation', fn ($query) => $query->where('status', 'received'))->sum('quantity'),
        ]);
    }

    public function store(Request $request, InventoryBatchService $batches): RedirectResponse
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'expiry_date' => 'nullable|date',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        DB::transaction(function () use ($validated, $batches) {
            $inventory = Inventory::create($validated);
            $batches->recordIncoming(
                $inventory,
                $inventory->quantity,
                $inventory,
                sprintf('OPEN-%s-%06d', now()->format('YmdHis'), $inventory->id),
                $inventory->expiry_date,
                'الرصيد الافتتاحي للصنف',
            );
            AuditTrail::stock($inventory, 'initial_stock', $inventory->quantity, $inventory, 'إضافة صنف جديد');
            AuditTrail::log('inventory.created', $inventory, ['quantity' => $inventory->quantity]);
        });

        return redirect()->route('inventories.index')
            ->with('success', 'تم إضافة الصنف للمخزون بنجاح.');
    }

    public function edit(Inventory $inventory): View
    {
        $warehouses = Warehouse::orderBy('warehouse_name')->get();

        return view('inventories.edit', compact('inventory', 'warehouses'));
    }

    public function update(Request $request, Inventory $inventory, InventoryBatchService $batches): RedirectResponse
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'expiry_date' => 'nullable|date',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        try {
            DB::transaction(function () use ($inventory, $validated, $batches) {
                $inventory = Inventory::query()->lockForUpdate()->findOrFail($inventory->id);
                $previousQuantity = $inventory->quantity;
                $inventory->update(Arr::except($validated, ['expiry_date']));
                $change = $inventory->quantity - $previousQuantity;
                $batches->adjustManually($inventory, $previousQuantity, $inventory->quantity, $validated['expiry_date'] ?? null);

                if ($change === 0) {
                    $inventory->update(['expiry_date' => $validated['expiry_date'] ?? null]);
                } else {
                    AuditTrail::stock($inventory, 'manual_adjustment', $change, $inventory, 'تعديل يدوي للكمية');
                }
                AuditTrail::log('inventory.updated', $inventory, ['before_quantity' => $previousQuantity, 'after_quantity' => $inventory->quantity]);
            });
        } catch (\RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('inventories.show', $inventory)
            ->with('success', 'تم تحديث الصنف بنجاح.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        AuditTrail::log('inventory.deleted', $inventory, ['item_name' => $inventory->item_name, 'quantity' => $inventory->quantity]);
        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'تم حذف الصنف بنجاح.');
    }
}

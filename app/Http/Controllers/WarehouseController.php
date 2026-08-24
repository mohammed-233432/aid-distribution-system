<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\SystemSetting;
use App\Models\Warehouse;
use App\Services\AuditTrail;
use App\Support\ListReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function index(Request $request): View
    {
        $showArchived = $request->string('status')->toString() === 'archived';
        $query = Warehouse::query()
            ->when($showArchived, fn ($builder) => $builder->archived(), fn ($builder) => $builder->active())
            ->withCount([
                'inventories',
                'inventories as inventory_history_count' => fn ($inventories) => $inventories->withTrashed(),
                'donations', 'stockCounts', 'outgoingTransfers', 'incomingTransfers',
            ])
            ->withSum('inventories as available_quantity', 'quantity')
            ->with('sponsorOrganization')
            ->latest();

        $warehouses = $query->paginate(config('aid.pagination_per_page', 8))->withQueryString();
        $archivedCount = Warehouse::archived()->count();

        return view('warehouses.index', compact('warehouses', 'archivedCount', 'showArchived'));
    }

    public function create(): View
    {
        return view('warehouses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'warehouse_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);

        Warehouse::create($validated);

        return redirect()->route('warehouses.index')
            ->with('success', 'تم إضافة المخزن بنجاح.');
    }

    public function show(Warehouse $warehouse): View
    {
        $warehouse->load('inventories', 'sponsorOrganization');
        $lowStockThreshold = SystemSetting::alertSettings()['low_stock_threshold'];

        return view('warehouses.show', compact('warehouse', 'lowStockThreshold'));
    }

    public function edit(Warehouse $warehouse): View
    {
        abort_if($warehouse->isArchived(), 404);

        return view('warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse): RedirectResponse
    {
        abort_if($warehouse->isArchived(), 404);

        $validated = $request->validate([
            'warehouse_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);

        $warehouse->update($validated);

        return redirect()->route('warehouses.index')
            ->with('success', 'تم تحديث المخزن بنجاح.');
    }

    public function destroy(Request $request, Warehouse $warehouse): RedirectResponse
    {
        abort_if($warehouse->isArchived(), 404);

        $availableQuantity = (int) Inventory::query()
            ->where('warehouse_id', $warehouse->id)
            ->sum('quantity');

        if ($availableQuantity > 0) {
            return redirect()->to(ListReturn::url($request, 'warehouses.index'))
                ->with('error', "لا يمكن إيقاف المخزن قبل نقل رصيده المتاح ({$availableQuantity} وحدة). استخدم زر «نقل المحتويات» ثم أعد المحاولة.");
        }

        $hasOpenOperations = $warehouse->donations()->where('status', 'draft')->exists()
            || $warehouse->stockCounts()->whereIn('status', ['draft', 'submitted'])->exists()
            || $warehouse->outgoingTransfers()->whereIn('status', ['draft', 'in_transit'])->exists()
            || $warehouse->incomingTransfers()->whereIn('status', ['draft', 'in_transit'])->exists();

        if ($hasOpenOperations) {
            return redirect()->to(ListReturn::url($request, 'warehouses.index'))
                ->with('error', 'لا يمكن أرشفة المخزن لوجود تبرع أو جرد أو نقل غير مكتمل. أكمل العملية أو ألغها أولًا.');
        }

        $hasHistory = Inventory::withTrashed()->where('warehouse_id', $warehouse->id)->exists()
            || $warehouse->donations()->exists()
            || $warehouse->stockCounts()->exists()
            || $warehouse->outgoingTransfers()->exists()
            || $warehouse->incomingTransfers()->exists();

        if ($hasHistory) {
            $warehouse->update(['archived_at' => now()]);
            AuditTrail::log('warehouse.archived', $warehouse, ['warehouse_name' => $warehouse->warehouse_name]);
            Cache::forget('dashboard.stats');
            Cache::forget('alert-center.navigation-summary');

            return redirect()->to(ListReturn::url($request, 'warehouses.index'))
                ->with('success', 'تمت أرشفة المخزن. لن يظهر في العمليات الجديدة، وبقيت سجلاته السابقة محفوظة.')
                ->with('success_actions', [
                    ['label' => 'عرض المؤرشفة', 'url' => route('warehouses.index', ['status' => 'archived'])],
                ]);
        }

        try {
            $warehouse->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->to(ListReturn::url($request, 'warehouses.index'))
                ->with('error', 'تعذّر حذف المخزن لوجود سجلات مرتبطة به. يمكنك أرشفته بعد نقل أي رصيد متبقٍ.');
        }

        Cache::forget('dashboard.stats');
        Cache::forget('alert-center.navigation-summary');

        return redirect()->to(ListReturn::url($request, 'warehouses.index'))
            ->with('success', 'تم حذف المخزن بنجاح.');
    }

    public function restore(Request $request, int $warehouse): RedirectResponse
    {
        $warehouse = Warehouse::archived()->findOrFail($warehouse);
        $warehouse->update(['archived_at' => null]);
        AuditTrail::log('warehouse.restored', $warehouse, ['warehouse_name' => $warehouse->warehouse_name]);
        Cache::forget('dashboard.stats');
        Cache::forget('alert-center.navigation-summary');

        return redirect()->to(ListReturn::url($request, 'warehouses.index', ['status' => 'archived']))
            ->with('success', 'تمت إعادة تفعيل المخزن وأصبح متاحًا للعمليات الجديدة.')
            ->with('success_actions', [
                ['label' => 'عرض المخزن', 'url' => route('warehouses.show', $warehouse)],
                ['label' => 'الانتقال إلى النشطة', 'url' => route('warehouses.index')],
            ]);
    }
}

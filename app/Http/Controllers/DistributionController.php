<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\AidRules;
use App\Services\AuditTrail;
use App\Services\DistributionFilterService;
use App\Services\InventoryBatchService;
use App\Services\PdfExport;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DistributionController extends Controller
{
    public function receipt(Request $request, Distribution $distribution): Response
    {
        abort_unless(
            $request->user()->hasPermission('distributions.view_all') || $distribution->user_id === $request->user()->id,
            403,
            'لا يمكنك عرض سند توزيع سجله مستخدم آخر.'
        );
        $distribution->load(['family', 'item', 'user']);

        return PdfExport::download('reports.pdf-receipt', compact('distribution'), "distribution-receipt-{$distribution->id}.pdf");
    }

    public function index(Request $request, DistributionFilterService $filterService): View
    {
        $filters = $filterService->values($request);
        $distributions = $filterService->query($filters, $request->user())
            ->latest('distribution_date')
            ->latest('id')
            ->paginate(config('aid.pagination_per_page', 8))
            ->withQueryString();

        $warehouses = Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']);
        $campaigns = Campaign::withTrashed()->orderBy('name')->get(['id', 'name', 'code', 'deleted_at']);
        $items = Inventory::query()->whereHas('distributions')->orderBy('item_name')->get(['id', 'item_name', 'warehouse_id']);
        $users = User::query()->whereHas('distributions')
            ->when(! $request->user()->hasPermission('distributions.view_all'), fn ($query) => $query->whereKey($request->user()->id))
            ->orderBy('name')->get(['id', 'name', 'role']);
        $summary = $filterService->summary($filters, $request->user());
        $advancedActive = collect($filters)->only(['family', 'warehouse_id', 'campaign_id', 'item_id', 'user_id', 'quantity_min', 'quantity_max'])
            ->filter(fn ($value) => $value !== null && $value !== '')->isNotEmpty();
        $advancedActive = $advancedActive || $filters['status'] !== 'completed';

        return view('distributions.index', compact('distributions', 'warehouses', 'campaigns', 'items', 'users', 'summary', 'filters', 'advancedActive'));
    }

    public function create(Request $request): View
    {
        $selectedFamilyId = old('family_id', $request->query('family_id'));
        $selectedFamily = $selectedFamilyId ? Family::find($selectedFamilyId) : null;
        $selectedItem = old('item_id') ? Inventory::with('warehouse')
            ->withSum(['batches as distributable_quantity' => fn ($query) => $query->distributable()], 'quantity_remaining')
            ->find(old('item_id')) : null;

        if ($request->filled('qr_code') && ! $selectedFamily) {
            $selectedFamily = Family::where('qr_code', $request->qr_code)->first();
            if ($selectedFamily) {
                $selectedFamilyId = $selectedFamily->id;
            }
        }

        $warehouses = Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']);
        $campaigns = Campaign::where('status', 'active')->orderBy('name')->get(['id', 'name', 'code']);
        $selectedCampaignId = old('campaign_id', $request->integer('campaign_id') ?: null);

        // Both lists are small enough (a few hundred rows each) to render as plain <select>
        // options and let the searchable dropdown filter them client-side, instead of the
        // page firing a search request per keystroke.
        $families = Family::orderBy('family_name')->get(['id', 'family_name', 'qr_code', 'members_count']);
        $distributableItems = Inventory::inActiveWarehouse()->with('warehouse:id,warehouse_name')
            ->withSum(['batches as distributable_quantity' => fn ($query) => $query->distributable()], 'quantity_remaining')
            ->whereHas('batches', fn ($batches) => $batches->distributable())
            ->orderBy('item_name')
            ->get(['id', 'item_name', 'warehouse_id']);

        return view('distributions.create', compact(
            'selectedFamily',
            'selectedFamilyId',
            'selectedItem',
            'warehouses',
            'campaigns',
            'selectedCampaignId',
            'families',
            'distributableItems'
        ));
    }

    public function searchFamilies(Request $request): JsonResponse
    {
        $q = trim($request->string('q')->toString());

        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $families = Family::query()
            ->where(function ($query) use ($q) {
                $query->where('family_name', 'like', "%{$q}%")
                    ->orWhere('qr_code', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%");
            })
            ->orderBy('family_name')
            ->limit(15)
            ->get(['id', 'family_name', 'qr_code', 'members_count']);

        return response()->json($families);
    }

    public function searchItems(Request $request): JsonResponse
    {
        $q = trim($request->string('q')->toString());

        $query = Inventory::inActiveWarehouse()->with('warehouse:id,warehouse_name')
            ->withSum(['batches as distributable_quantity' => fn ($batches) => $batches->distributable()], 'quantity_remaining')
            ->whereHas('batches', fn ($batches) => $batches->distributable());

        if (mb_strlen($q) >= 1) {
            $query->where('item_name', 'like', "%{$q}%");
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->integer('warehouse_id'));
        }

        $items = $query->orderBy('item_name')->limit(20)->get();

        return response()->json($items->map(fn ($item) => [
            'id' => $item->id,
            'item_name' => $item->item_name,
            'warehouse_name' => $item->warehouse->warehouse_name,
            'quantity' => (int) $item->distributable_quantity,
        ]));
    }

    public function store(Request $request, InventoryBatchService $batches): RedirectResponse
    {
        $validated = $request->validate([
            'family_id' => ['required', Rule::exists('families', 'id')->whereNull('deleted_at')],
            'campaign_id' => ['nullable', Rule::exists('campaigns', 'id')->whereNull('deleted_at')->where('status', 'active')],
            'item_id' => 'required|exists:inventories,id',
            'quantity_distributed' => 'required|integer|min:1',
            'distribution_date' => 'required|date',
        ]);

        $distributionDate = Carbon::parse($validated['distribution_date']);

        try {
            DB::transaction(function () use ($validated, $distributionDate, $batches) {
                $family = Family::query()->lockForUpdate()->findOrFail($validated['family_id']);
                $limitMessage = AidRules::monthlyLimitMessage($family, $distributionDate);
                if ($limitMessage) {
                    throw new \RuntimeException($limitMessage);
                }

                $inventory = Inventory::inActiveWarehouse()->lockForUpdate()->findOrFail($validated['item_id']);

                if ($inventory->quantity < $validated['quantity_distributed']) {
                    throw new \RuntimeException('الكمية المطلوبة أكبر من المتوفر في المخزون.');
                }

                $distribution = Distribution::create([
                    ...$validated,
                    'status' => 'completed',
                    'user_id' => auth()->id(),
                ]);

                $batches->consumeForDistribution($inventory, $validated['quantity_distributed'], $distribution);
                $inventory->decrement('quantity', $validated['quantity_distributed']);
                $inventory->refresh();
                AuditTrail::stock($inventory, 'distribution', -$validated['quantity_distributed'], $distribution, 'توزيع مساعدة');
                AuditTrail::log('distribution.created', $distribution, ['quantity' => $validated['quantity_distributed']]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        Cache::forget('dashboard.stats');

        return redirect()->route('distributions.index')
            ->with('success', 'تم تسجيل التوزيع وخصم الكمية من المخزون.');
    }

    public function destroy(Request $request, Distribution $distribution, InventoryBatchService $batches): RedirectResponse
    {
        abort_unless(
            $request->user()->hasPermission('distributions.view_all') || $distribution->user_id === $request->user()->id,
            403,
            'لا يمكنك إلغاء توزيع سجله مستخدم آخر.'
        );

        if ($distribution->isCancelled()) {
            return redirect()->route('distributions.index')
                ->with('error', 'هذا التوزيع ملغي مسبقًا.');
        }

        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($request, $distribution, $batches, $validated) {
                $inventory = Inventory::lockForUpdate()->find($distribution->item_id);
                if ($inventory) {
                    $inventory->loadMissing('warehouse');
                    if ($inventory->warehouse?->isArchived()) {
                        throw new \RuntimeException('أعد تفعيل مخزن الصنف قبل إلغاء التوزيع وإرجاع الكمية إليه.');
                    }
                    $batches->restoreDistribution($inventory, $distribution);
                    $inventory->increment('quantity', $distribution->quantity_distributed);
                    $inventory->refresh();
                    AuditTrail::stock($inventory, 'distribution_cancelled', $distribution->quantity_distributed, $distribution, 'إلغاء توزيع وإرجاع الكمية');
                }
                $distribution->update([
                    'status' => 'cancelled',
                    'cancelled_by' => $request->user()->id,
                    'cancelled_at' => now(),
                    'cancellation_reason' => $validated['cancellation_reason'],
                ]);
                AuditTrail::log('distribution.cancelled', $distribution, [
                    'quantity' => $distribution->quantity_distributed,
                    'reason' => $validated['cancellation_reason'],
                ]);
            });
        } catch (QueryException $e) {
            return redirect()->route('distributions.index')
                ->with('error', 'لا يمكن إلغاء هذا التوزيع لوجود سجلات مرتبطة به.');
        }

        Cache::forget('dashboard.stats');

        return redirect()->route('distributions.index')
            ->with('success', 'تم إلغاء التوزيع وإرجاع الكمية للمخزون مع الاحتفاظ بالسجل وسبب الإلغاء.');
    }
}

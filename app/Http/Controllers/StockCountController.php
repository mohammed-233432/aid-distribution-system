<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockCount;
use App\Models\Warehouse;
use App\Services\AuditTrail;
use App\Services\InventoryBatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockCountController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockCount::query()
            ->with(['warehouse', 'creator', 'reviewer'])
            ->withCount([
                'items',
                'items as differences_count' => fn ($items) => $items->where('difference', '!=', 0),
            ])
            ->latest('counted_at')
            ->latest('id');

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->integer('warehouse_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('count_number', 'like', "%{$search}%")
                    ->orWhereHas('warehouse', fn ($warehouse) => $warehouse->where('warehouse_name', 'like', "%{$search}%"));
            });
        }

        return view('stock-counts.index', [
            'counts' => $query->paginate(config('aid.pagination_per_page', 8))->withQueryString(),
            'warehouses' => Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']),
            'statuses' => StockCount::STATUSES,
            'stats' => [
                'total' => StockCount::count(),
                'draft' => StockCount::where('status', 'draft')->count(),
                'submitted' => StockCount::where('status', 'submitted')->count(),
                'approved' => StockCount::where('status', 'approved')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('stock-counts.create', [
            'warehouses' => Warehouse::active()->withCount('inventories')->orderBy('warehouse_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->whereNull('archived_at')],
            'counted_at' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $hasOpenCount = StockCount::query()
            ->where('warehouse_id', $validated['warehouse_id'])
            ->whereIn('status', ['draft', 'submitted'])
            ->exists();

        if ($hasOpenCount) {
            throw ValidationException::withMessages([
                'warehouse_id' => 'يوجد جرد مفتوح لهذا المخزن. أكمله أو اعتمده قبل إنشاء جرد جديد.',
            ]);
        }

        $stockCount = DB::transaction(function () use ($validated, $request) {
            $inventories = Inventory::query()
                ->where('warehouse_id', $validated['warehouse_id'])
                ->orderBy('item_name')
                ->lockForUpdate()
                ->get(['id', 'item_name', 'quantity']);

            if ($inventories->isEmpty()) {
                throw ValidationException::withMessages([
                    'warehouse_id' => 'لا يحتوي المخزن المحدد على أصناف يمكن جردها.',
                ]);
            }

            do {
                $number = 'SC-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
            } while (StockCount::where('count_number', $number)->exists());

            $count = StockCount::create([
                'count_number' => $number,
                'warehouse_id' => $validated['warehouse_id'],
                'status' => 'draft',
                'counted_at' => $validated['counted_at'],
                'created_by' => $request->user()->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            $count->items()->createMany($inventories->map(fn (Inventory $inventory) => [
                'inventory_id' => $inventory->id,
                'item_name' => $inventory->item_name,
                'system_quantity' => $inventory->quantity,
            ])->all());

            AuditTrail::log('stock_count.created', $count, [
                'warehouse_id' => $count->warehouse_id,
                'items_count' => $inventories->count(),
            ]);

            return $count;
        });

        return redirect()->route('stock-counts.edit', $stockCount)
            ->with('success', 'تم فتح جلسة الجرد. أدخل الكميات الفعلية ثم أرسلها للاعتماد.');
    }

    public function show(StockCount $stockCount): View
    {
        $stockCount->load(['warehouse', 'creator', 'submitter', 'reviewer', 'items.inventory']);

        return view('stock-counts.show', [
            'stockCount' => $stockCount,
            'summary' => $this->summary($stockCount),
        ]);
    }

    public function edit(Request $request, StockCount $stockCount): View
    {
        $this->ensureEditable($request, $stockCount);
        $stockCount->load(['warehouse', 'items.inventory']);

        return view('stock-counts.edit', compact('stockCount'));
    }

    public function update(Request $request, StockCount $stockCount): RedirectResponse
    {
        $this->ensureEditable($request, $stockCount);

        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*.actual_quantity' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'items.*.reason' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'action' => ['nullable', 'in:save,submit'],
        ]);
        $submit = ($validated['action'] ?? 'save') === 'submit';

        DB::transaction(function () use ($request, $stockCount, $validated, $submit) {
            $count = StockCount::query()->lockForUpdate()->findOrFail($stockCount->id);
            $this->ensureEditable($request, $count);
            $count->load('items');

            foreach ($count->items as $item) {
                $row = $validated['items'][$item->id] ?? [];
                $actual = array_key_exists('actual_quantity', $row) && $row['actual_quantity'] !== null
                    ? (int) $row['actual_quantity']
                    : null;
                $reason = trim((string) ($row['reason'] ?? '')) ?: null;
                $difference = $actual === null ? null : $actual - $item->system_quantity;

                if ($submit && $actual === null) {
                    throw ValidationException::withMessages([
                        "items.{$item->id}.actual_quantity" => "أدخل الكمية الفعلية للصنف {$item->item_name}.",
                    ]);
                }
                if ($submit && $difference !== 0 && ! $reason) {
                    throw ValidationException::withMessages([
                        "items.{$item->id}.reason" => "اكتب سبب فرق الجرد للصنف {$item->item_name}.",
                    ]);
                }

                $item->update([
                    'actual_quantity' => $actual,
                    'difference' => $difference,
                    'reason' => $reason,
                ]);
            }

            $count->update(['notes' => $validated['notes'] ?? null]);

            if ($submit) {
                $count->update([
                    'status' => 'submitted',
                    'submitted_by' => $request->user()->id,
                    'submitted_at' => now(),
                ]);
                AuditTrail::log('stock_count.submitted', $count, $this->summary($count->fresh('items')));
            } else {
                AuditTrail::log('stock_count.updated', $count, ['completed_items' => $count->items->whereNotNull('actual_quantity')->count()]);
            }
        });

        if ($submit) {
            return redirect()->route('stock-counts.show', $stockCount)
                ->with('success', 'تم إرسال الجرد للمدير. لن تتغير الكميات قبل الاعتماد.');
        }

        return back()->with('success', 'تم حفظ مسودة الجرد.');
    }

    public function approve(Request $request, StockCount $stockCount, InventoryBatchService $batches): RedirectResponse
    {
        abort_unless($request->user()->canApproveStockCounts(), 403);
        $validated = $request->validate(['review_notes' => ['nullable', 'string', 'max:2000']]);

        DB::transaction(function () use ($request, $stockCount, $batches, $validated) {
            $count = StockCount::query()->lockForUpdate()->findOrFail($stockCount->id);
            if (! $count->isSubmitted()) {
                throw ValidationException::withMessages(['stock_count' => 'يمكن اعتماد جلسة بانتظار الاعتماد فقط.']);
            }

            $count->load('items');
            $currentInventoryIds = Inventory::query()
                ->where('warehouse_id', $count->warehouse_id)
                ->lockForUpdate()
                ->pluck('id');
            $countInventoryIds = $count->items->pluck('inventory_id');
            if ($currentInventoryIds->diff($countInventoryIds)->isNotEmpty()
                || $countInventoryIds->diff($currentInventoryIds)->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'stock_count' => 'تغيّرت قائمة أصناف المخزن بعد فتح الجرد بسبب حركة مخزون جديدة. أنشئ جرداً جديداً ليشمل جميع الأصناف.',
                ]);
            }

            foreach ($count->items as $item) {
                if ($item->actual_quantity === null) {
                    throw ValidationException::withMessages(['stock_count' => "الكمية الفعلية غير مكتملة للصنف {$item->item_name}."]);
                }

                $inventory = Inventory::query()->lockForUpdate()->find($item->inventory_id);
                if (! $inventory || $inventory->warehouse_id !== $count->warehouse_id) {
                    throw ValidationException::withMessages(['stock_count' => "تعذر العثور على الصنف {$item->item_name} داخل المخزن."]);
                }
                if ((int) $inventory->quantity !== (int) $item->system_quantity) {
                    throw ValidationException::withMessages([
                        'stock_count' => "تغيّر رصيد {$item->item_name} بعد فتح الجرد. أنشئ جرداً جديداً حتى لا تضيع حركة مخزون حديثة.",
                    ]);
                }

                $difference = (int) $item->actual_quantity - (int) $item->system_quantity;
                if ($difference === 0) {
                    continue;
                }

                $batches->adjustFromStockCount($inventory, $inventory->quantity, $item->actual_quantity, $count);
                $inventory->update(['quantity' => $item->actual_quantity]);
                $inventory->refresh();
                AuditTrail::stock(
                    $inventory,
                    'stock_count_adjustment',
                    $difference,
                    $count,
                    "تسوية الجرد {$count->count_number}: ".($item->reason ?: 'فرق جرد معتمد'),
                );
            }

            $count->update([
                'status' => 'approved',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $validated['review_notes'] ?? null,
            ]);
            AuditTrail::log('stock_count.approved', $count, $this->summary($count->fresh('items')));
        });

        Cache::forget('dashboard.stats');

        return redirect()->route('stock-counts.show', $stockCount)
            ->with('success', 'تم اعتماد الجرد وتسجيل تسويات المخزون بنجاح.');
    }

    public function reject(Request $request, StockCount $stockCount): RedirectResponse
    {
        abort_unless($request->user()->canApproveStockCounts(), 403);
        $validated = $request->validate(['review_notes' => ['required', 'string', 'max:2000']]);

        DB::transaction(function () use ($request, $stockCount, $validated) {
            $count = StockCount::query()->lockForUpdate()->findOrFail($stockCount->id);
            if (! $count->isSubmitted()) {
                throw ValidationException::withMessages(['stock_count' => 'يمكن رفض جلسة بانتظار الاعتماد فقط.']);
            }
            $count->update([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $validated['review_notes'],
            ]);
            AuditTrail::log('stock_count.rejected', $count, ['reason' => $validated['review_notes']]);
        });

        return redirect()->route('stock-counts.show', $stockCount)->with('success', 'تم رفض جلسة الجرد دون تعديل المخزون.');
    }

    public function destroy(Request $request, StockCount $stockCount): RedirectResponse
    {
        $this->ensureEditable($request, $stockCount);

        try {
            $stockCount->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('stock-counts.index')
                ->with('error', 'لا يمكن حذف هذا الجرد لوجود سجلات مرتبطة به.');
        }

        AuditTrail::log('stock_count.deleted', $stockCount, ['count_number' => $stockCount->count_number]);

        return redirect()->route('stock-counts.index')->with('success', 'تم حذف مسودة الجرد.');
    }

    private function ensureEditable(Request $request, StockCount $stockCount): void
    {
        abort_unless($stockCount->isDraft(), 403, 'لا يمكن تعديل الجرد بعد إرساله.');
        abort_unless($request->user()->hasPermission('stock_counts.approve') || $stockCount->created_by === $request->user()->id, 403);
    }

    private function summary(StockCount $stockCount): array
    {
        $items = $stockCount->relationLoaded('items') ? $stockCount->items : $stockCount->items()->get();

        return [
            'items_count' => $items->count(),
            'counted_items' => $items->whereNotNull('actual_quantity')->count(),
            'differences_count' => $items->filter(fn ($item) => (int) ($item->difference ?? 0) !== 0)->count(),
            'system_total' => (int) $items->sum('system_quantity'),
            'actual_total' => (int) $items->whereNotNull('actual_quantity')->sum('actual_quantity'),
            'net_difference' => (int) $items->sum('difference'),
        ];
    }
}

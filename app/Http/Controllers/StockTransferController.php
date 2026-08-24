<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockTransfer;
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

class StockTransferController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockTransfer::query()
            ->with(['sourceWarehouse', 'destinationWarehouse', 'creator'])
            ->withCount('items')
            ->withSum('items as units_total', 'quantity')
            ->latest('transfer_date')
            ->latest('id');

        if ($request->filled('warehouse_id')) {
            $warehouseId = $request->integer('warehouse_id');
            $query->where(fn ($builder) => $builder
                ->where('source_warehouse_id', $warehouseId)
                ->orWhere('destination_warehouse_id', $warehouseId));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('transfer_number', 'like', "%{$search}%")
                    ->orWhereHas('items', fn ($items) => $items->where('item_name', 'like', "%{$search}%"));
            });
        }

        return view('stock-transfers.index', [
            'transfers' => $query->paginate(config('aid.pagination_per_page', 8))->withQueryString(),
            'warehouses' => Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']),
            'statuses' => StockTransfer::STATUSES,
            'stats' => [
                'total' => StockTransfer::count(),
                'draft' => StockTransfer::where('status', 'draft')->count(),
                'in_transit' => StockTransfer::where('status', 'in_transit')->count(),
                'received' => StockTransfer::where('status', 'received')->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $data = $this->formData();
        $sourceWarehouseId = $request->integer('source_warehouse_id') ?: null;
        $requestedInventoryId = $request->integer('inventory_id') ?: null;
        $prefillInventory = $requestedInventoryId
            ? $data['inventories']->first(fn ($inventory) => $inventory->id === $requestedInventoryId
                && $inventory->warehouse_id === $sourceWarehouseId)
            : null;

        return view('stock-transfers.create', $data + [
            'prefillSourceWarehouseId' => $sourceWarehouseId,
            'prefillInventoryId' => $prefillInventory?->id,
            'prefillInventoryQuantity' => $prefillInventory ? (int) $prefillInventory->distributable_quantity : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$data, $items] = $this->validatedData($request);

        $transfer = DB::transaction(function () use ($request, $data, $items) {
            do {
                $number = 'TR-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
            } while (StockTransfer::where('transfer_number', $number)->exists());

            $transfer = StockTransfer::create($data + [
                'transfer_number' => $number,
                'status' => 'draft',
                'created_by' => $request->user()->id,
            ]);
            $transfer->items()->createMany($items);
            AuditTrail::log('stock_transfer.created', $transfer, [
                'source_warehouse_id' => $transfer->source_warehouse_id,
                'destination_warehouse_id' => $transfer->destination_warehouse_id,
                'units' => collect($items)->sum('quantity'),
            ]);

            return $transfer;
        });

        return redirect()->route('stock-transfers.show', $transfer)
            ->with('success', 'تم حفظ مسودة النقل. راجع الأصناف ثم أكد إخراجها من المخزن.');
    }

    public function show(StockTransfer $stockTransfer): View
    {
        $stockTransfer->load([
            'sourceWarehouse', 'destinationWarehouse', 'creator', 'dispatcher', 'receiver', 'canceller',
            'items.sourceInventory', 'items.destinationInventory', 'items.batchAllocations',
        ]);

        return view('stock-transfers.show', [
            'stockTransfer' => $stockTransfer,
            'unitsTotal' => (int) $stockTransfer->items->sum('quantity'),
            'batchesTotal' => $stockTransfer->items->sum(fn ($item) => $item->batchAllocations->count()),
        ]);
    }

    public function edit(Request $request, StockTransfer $stockTransfer): View
    {
        $this->ensureEditable($request, $stockTransfer);
        $stockTransfer->load('items');

        return view('stock-transfers.edit', $this->formData() + compact('stockTransfer'));
    }

    public function update(Request $request, StockTransfer $stockTransfer): RedirectResponse
    {
        $this->ensureEditable($request, $stockTransfer);
        [$data, $items] = $this->validatedData($request);

        DB::transaction(function () use ($stockTransfer, $data, $items) {
            $transfer = StockTransfer::query()->lockForUpdate()->findOrFail($stockTransfer->id);
            abort_unless($transfer->isDraft(), 403, 'لا يمكن تعديل النقل بعد الإرسال.');
            $transfer->update($data);
            $transfer->items()->delete();
            $transfer->items()->createMany($items);
            AuditTrail::log('stock_transfer.updated', $transfer, ['units' => collect($items)->sum('quantity')]);
        });

        return redirect()->route('stock-transfers.show', $stockTransfer)->with('success', 'تم تحديث مسودة النقل.');
    }

    public function dispatch(Request $request, StockTransfer $stockTransfer, InventoryBatchService $batches): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $stockTransfer, $batches) {
                $transfer = StockTransfer::query()->lockForUpdate()->findOrFail($stockTransfer->id);
                if (! $transfer->isDraft()) {
                    throw ValidationException::withMessages(['transfer' => 'يمكن إرسال مسودة نقل فقط.']);
                }
                $transfer->load('items');
                if ($transfer->items->isEmpty()) {
                    throw ValidationException::withMessages(['transfer' => 'أضف صنفاً واحداً على الأقل قبل الإرسال.']);
                }

                foreach ($transfer->items as $item) {
                    $inventory = Inventory::query()->lockForUpdate()->find($item->source_inventory_id);
                    if (! $inventory || $inventory->warehouse_id !== $transfer->source_warehouse_id) {
                        throw ValidationException::withMessages(['transfer' => "الصنف {$item->item_name} لم يعد موجوداً في المخزن المصدر."]);
                    }
                    if ($inventory->quantity < $item->quantity) {
                        throw new \RuntimeException("الكمية المتاحة من {$item->item_name} أقل من كمية النقل.");
                    }

                    $batches->dispatchTransferItem($inventory, $item->quantity, $item);
                    $inventory->decrement('quantity', $item->quantity);
                    $inventory->refresh();
                    AuditTrail::stock($inventory, 'stock_transfer_out', -$item->quantity, $transfer, "إرسال النقل {$transfer->transfer_number}");
                }

                $transfer->update([
                    'status' => 'in_transit',
                    'dispatched_by' => $request->user()->id,
                    'dispatched_at' => now(),
                ]);
                AuditTrail::log('stock_transfer.dispatched', $transfer, ['units' => $transfer->items->sum('quantity')]);
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        Cache::forget('dashboard.stats');

        return redirect()->route('stock-transfers.show', $stockTransfer)
            ->with('success', 'تم إخراج الكميات من المخزن المصدر وأصبحت الشحنة قيد النقل.');
    }

    public function receive(Request $request, StockTransfer $stockTransfer, InventoryBatchService $batches): RedirectResponse
    {
        $validated = $request->validate(['receipt_notes' => ['nullable', 'string', 'max:2000']]);

        DB::transaction(function () use ($request, $stockTransfer, $batches, $validated) {
            $transfer = StockTransfer::query()->lockForUpdate()->findOrFail($stockTransfer->id);
            if (! $transfer->isInTransit()) {
                throw ValidationException::withMessages(['transfer' => 'يمكن استلام شحنة قيد النقل فقط.']);
            }
            $transfer->load(['items.batchAllocations']);

            foreach ($transfer->items as $item) {
                $destinationInventory = Inventory::query()
                    ->where('warehouse_id', $transfer->destination_warehouse_id)
                    ->where('item_name', $item->item_name)
                    ->lockForUpdate()
                    ->first();

                if (! $destinationInventory) {
                    $destinationInventory = Inventory::create([
                        'warehouse_id' => $transfer->destination_warehouse_id,
                        'item_name' => $item->item_name,
                        'quantity' => 0,
                    ]);
                }

                $batches->receiveTransferItem($destinationInventory, $item);
                $destinationInventory->increment('quantity', $item->quantity);
                $destinationInventory->refresh();
                $item->update(['destination_inventory_id' => $destinationInventory->id]);
                AuditTrail::stock($destinationInventory, 'stock_transfer_in', $item->quantity, $transfer, "استلام النقل {$transfer->transfer_number}");
            }

            $transfer->update([
                'status' => 'received',
                'received_by' => $request->user()->id,
                'received_at' => now(),
                'receipt_notes' => $validated['receipt_notes'] ?? null,
            ]);
            AuditTrail::log('stock_transfer.received', $transfer, ['units' => $transfer->items->sum('quantity')]);
        });

        Cache::forget('dashboard.stats');

        return redirect()->route('stock-transfers.show', $stockTransfer)
            ->with('success', 'تم تأكيد الاستلام وإضافة الكميات والدفعات إلى المخزن الوجهة.');
    }

    public function cancel(Request $request, StockTransfer $stockTransfer, InventoryBatchService $batches): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('stock_transfers.cancel'), 403);
        $validated = $request->validate(['cancellation_reason' => ['required', 'string', 'max:2000']]);

        DB::transaction(function () use ($request, $stockTransfer, $batches, $validated) {
            $transfer = StockTransfer::query()->lockForUpdate()->findOrFail($stockTransfer->id);
            if (! in_array($transfer->status, ['draft', 'in_transit'], true)) {
                throw ValidationException::withMessages(['transfer' => 'لا يمكن إلغاء شحنة تم استلامها أو إلغاؤها مسبقاً.']);
            }
            $transfer->load(['items.batchAllocations']);

            if ($transfer->isInTransit()) {
                foreach ($transfer->items as $item) {
                    $inventory = Inventory::query()->lockForUpdate()->find($item->source_inventory_id);
                    if (! $inventory) {
                        throw ValidationException::withMessages(['transfer' => "تعذر إعادة الصنف {$item->item_name} إلى المخزن المصدر."]);
                    }
                    $batches->restoreTransferItem($inventory, $item);
                    $inventory->increment('quantity', $item->quantity);
                    $inventory->refresh();
                    AuditTrail::stock($inventory, 'stock_transfer_cancelled', $item->quantity, $transfer, "إلغاء النقل {$transfer->transfer_number}");
                }
            }

            $transfer->update([
                'status' => 'cancelled',
                'cancelled_by' => $request->user()->id,
                'cancelled_at' => now(),
                'cancellation_reason' => $validated['cancellation_reason'],
            ]);
            AuditTrail::log('stock_transfer.cancelled', $transfer, ['reason' => $validated['cancellation_reason']]);
        });

        Cache::forget('dashboard.stats');

        return redirect()->route('stock-transfers.show', $stockTransfer)
            ->with('success', 'تم إلغاء النقل وإعادة الكميات إلى المخزن المصدر إن كانت قد خرجت.');
    }

    private function ensureEditable(Request $request, StockTransfer $stockTransfer): void
    {
        abort_unless($stockTransfer->isDraft(), 403, 'لا يمكن تعديل النقل بعد الإرسال.');
        abort_unless($request->user()->hasPermission('stock_transfers.cancel') || $stockTransfer->created_by === $request->user()->id, 403);
    }

    private function formData(): array
    {
        return [
            'warehouses' => Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']),
            'inventories' => Inventory::with('warehouse:id,warehouse_name')
                ->withSum(['batches as distributable_quantity' => fn ($batches) => $batches->distributable()], 'quantity_remaining')
                ->whereHas('batches', fn ($batches) => $batches->distributable())
                ->orderBy('item_name')
                ->get(),
        ];
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'source_warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->whereNull('archived_at'), 'different:destination_warehouse_id'],
            'destination_warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->whereNull('archived_at'), 'different:source_warehouse_id'],
            'transfer_date' => ['required', 'date'],
            'expected_arrival_date' => ['nullable', 'date', 'after_or_equal:transfer_date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.source_inventory_id' => ['required', 'integer', 'distinct', 'exists:inventories,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000000'],
        ]);

        $inventoryIds = collect($validated['items'])->pluck('source_inventory_id')->map(fn ($id) => (int) $id);
        $inventories = Inventory::whereIn('id', $inventoryIds)->get()->keyBy('id');
        foreach ($validated['items'] as $index => $row) {
            $inventory = $inventories->get((int) $row['source_inventory_id']);
            if (! $inventory || $inventory->warehouse_id !== (int) $validated['source_warehouse_id']) {
                throw ValidationException::withMessages(["items.{$index}.source_inventory_id" => 'الصنف المحدد لا يتبع المخزن المصدر.']);
            }
        }

        $data = collect($validated)->only([
            'source_warehouse_id', 'destination_warehouse_id', 'transfer_date', 'expected_arrival_date', 'notes',
        ])->all();
        $items = collect($validated['items'])->map(function (array $row) use ($inventories) {
            $inventory = $inventories->get((int) $row['source_inventory_id']);

            return [
                'source_inventory_id' => $inventory->id,
                'item_name' => $inventory->item_name,
                'quantity' => (int) $row['quantity'],
            ];
        })->all();

        return [$data, $items];
    }
}

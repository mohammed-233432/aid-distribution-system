<?php

namespace App\Services;

use App\Models\Distribution;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\StockTransferItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class InventoryBatchService
{
    public function recordIncoming(
        Inventory $inventory,
        int $quantity,
        ?Model $source = null,
        ?string $batchNumber = null,
        Carbon|string|null $expiryDate = null,
        ?string $notes = null,
    ): ?InventoryBatch {
        if ($quantity <= 0) {
            return null;
        }

        $batch = $inventory->batches()->create([
            'source_type' => $source?->getMorphClass(),
            'source_id' => $source?->getKey(),
            'batch_number' => $batchNumber ?: sprintf('BATCH-%s-%06d', now()->format('YmdHis'), $inventory->id),
            'quantity_received' => $quantity,
            'quantity_remaining' => $quantity,
            'expiry_date' => $expiryDate,
            'received_at' => now(),
            'status' => 'active',
            'created_by' => auth()->id(),
            'notes' => $notes,
        ]);

        $this->syncInventoryExpiry($inventory);

        return $batch;
    }

    public function consumeForDistribution(Inventory $inventory, int $quantity, Distribution $distribution): void
    {
        $this->ensureTrackedBalance($inventory, $inventory->quantity);
        $remaining = $quantity;
        $batches = InventoryBatch::query()
            ->where('inventory_id', $inventory->id)
            ->distributable()
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date')
            ->orderBy('received_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $taken = min($remaining, $batch->quantity_remaining);
            $batch->quantity_remaining -= $taken;
            $batch->status = $batch->quantity_remaining === 0 ? 'depleted' : 'active';
            $batch->save();
            $distribution->batchAllocations()->create([
                'inventory_batch_id' => $batch->id,
                'quantity' => $taken,
            ]);
            $remaining -= $taken;
        }

        if ($remaining > 0) {
            throw new \RuntimeException('لا توجد كمية كافية ضمن دفعات المخزون المتاحة.');
        }

        $this->syncInventoryExpiry($inventory);
    }

    public function restoreDistribution(Inventory $inventory, Distribution $distribution): void
    {
        $allocations = $distribution->batchAllocations()->with('inventoryBatch')->lockForUpdate()->get();

        if ($allocations->isEmpty()) {
            $this->recordIncoming(
                $inventory,
                $distribution->quantity_distributed,
                $distribution,
                "RETURN-{$distribution->id}",
                null,
                'رصيد معاد من توزيع سابق لنظام الدفعات',
            );

            return;
        }

        foreach ($allocations as $allocation) {
            $batch = InventoryBatch::query()->lockForUpdate()->find($allocation->inventory_batch_id);
            if (! $batch) {
                continue;
            }
            $batch->increment('quantity_remaining', $allocation->quantity);
            $batch->update(['status' => 'active']);
        }

        $this->syncInventoryExpiry($inventory);
    }

    public function adjustManually(Inventory $inventory, int $previousQuantity, int $newQuantity, Carbon|string|null $expiryDate = null): void
    {
        $this->ensureTrackedBalance($inventory, $previousQuantity);
        $delta = $newQuantity - $previousQuantity;

        if ($delta > 0) {
            $this->recordIncoming(
                $inventory,
                $delta,
                $inventory,
                sprintf('ADJ-%s-%06d', now()->format('YmdHis'), $inventory->id),
                $expiryDate,
                'زيادة من تعديل يدوي للمخزون',
            );
        } elseif ($delta < 0) {
            $this->consumeWithoutAllocation($inventory, abs($delta));
        }

        if ($delta !== 0) {
            $this->syncInventoryExpiry($inventory);
        }
    }

    public function adjustFromStockCount(Inventory $inventory, int $previousQuantity, int $newQuantity, Model $stockCount): void
    {
        $this->ensureTrackedBalance($inventory, $previousQuantity);
        $delta = $newQuantity - $previousQuantity;

        if ($delta > 0) {
            $this->recordIncoming(
                $inventory,
                $delta,
                $stockCount,
                sprintf('COUNT-%06d-%06d', $stockCount->getKey(), $inventory->id),
                $inventory->expiry_date,
                'زيادة معتمدة من تسوية جرد فعلي',
            );
        } elseif ($delta < 0) {
            $this->consumeWithoutAllocation($inventory, abs($delta));
        }

        if ($delta !== 0) {
            $this->syncInventoryExpiry($inventory);
        }
    }

    public function dispatchTransferItem(Inventory $inventory, int $quantity, StockTransferItem $transferItem): void
    {
        $this->ensureTrackedBalance($inventory, $inventory->quantity);
        $remaining = $quantity;
        $batches = InventoryBatch::query()
            ->where('inventory_id', $inventory->id)
            ->distributable()
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date')
            ->orderBy('received_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }
            $taken = min($remaining, $batch->quantity_remaining);
            $batch->decrement('quantity_remaining', $taken);
            if ($batch->fresh()->quantity_remaining === 0) {
                $batch->update(['status' => 'depleted']);
            }
            $transferItem->batchAllocations()->create([
                'source_batch_id' => $batch->id,
                'quantity' => $taken,
                'batch_number' => $batch->batch_number,
                'expiry_date' => $batch->expiry_date,
            ]);
            $remaining -= $taken;
        }

        if ($remaining > 0) {
            throw new \RuntimeException("لا توجد دفعات كافية لنقل الصنف {$inventory->item_name}.");
        }

        $this->syncInventoryExpiry($inventory);
    }

    public function restoreTransferItem(Inventory $inventory, StockTransferItem $transferItem): void
    {
        $allocations = $transferItem->batchAllocations()->lockForUpdate()->get();
        if ($allocations->isEmpty()) {
            $this->recordIncoming($inventory, $transferItem->quantity, $transferItem->stockTransfer, null, null, 'إرجاع نقل ملغي');

            return;
        }

        foreach ($allocations as $allocation) {
            $batch = InventoryBatch::query()->lockForUpdate()->find($allocation->source_batch_id);
            if ($batch) {
                $batch->increment('quantity_remaining', $allocation->quantity);
                $batch->update(['status' => 'active']);
            } else {
                $this->recordIncoming(
                    $inventory,
                    $allocation->quantity,
                    $transferItem->stockTransfer,
                    $allocation->batch_number,
                    $allocation->expiry_date,
                    'استعادة دفعة من نقل ملغي',
                );
            }
        }

        $this->syncInventoryExpiry($inventory);
    }

    public function receiveTransferItem(Inventory $destinationInventory, StockTransferItem $transferItem): void
    {
        $allocations = $transferItem->batchAllocations()->get();
        if ($allocations->isEmpty()) {
            $this->recordIncoming(
                $destinationInventory,
                $transferItem->quantity,
                $transferItem->stockTransfer,
                sprintf('TR-%06d-%06d', $transferItem->stock_transfer_id, $transferItem->id),
                null,
                'دفعة واردة من نقل مخزون',
            );

            return;
        }

        foreach ($allocations as $allocation) {
            $this->recordIncoming(
                $destinationInventory,
                $allocation->quantity,
                $transferItem->stockTransfer,
                sprintf('TR-%06d-%06d', $transferItem->stock_transfer_id, $allocation->id),
                $allocation->expiry_date,
                'دفعة منقولة من المخزن المصدر'.($allocation->batch_number ? " — {$allocation->batch_number}" : ''),
            );
        }
    }

    public function ensureTrackedBalance(Inventory $inventory, int $expectedQuantity): void
    {
        $tracked = (int) InventoryBatch::where('inventory_id', $inventory->id)
            ->lockForUpdate()
            ->sum('quantity_remaining');

        if ($tracked < $expectedQuantity) {
            $this->recordIncoming(
                $inventory,
                $expectedQuantity - $tracked,
                $inventory,
                sprintf('SYNC-%s-%06d', now()->format('YmdHis'), $inventory->id),
                $inventory->expiry_date,
                'مزامنة تلقائية مع الرصيد الإجمالي',
            );
        } elseif ($tracked > $expectedQuantity) {
            $this->consumeWithoutAllocation($inventory, $tracked - $expectedQuantity);
        }
    }

    private function consumeWithoutAllocation(Inventory $inventory, int $quantity): void
    {
        $remaining = $quantity;
        $batches = InventoryBatch::query()
            ->where('inventory_id', $inventory->id)
            ->available()
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date')
            ->orderBy('received_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }
            $taken = min($remaining, $batch->quantity_remaining);
            $batch->quantity_remaining -= $taken;
            $batch->status = $batch->quantity_remaining === 0 ? 'depleted' : 'active';
            $batch->save();
            $remaining -= $taken;
        }

        if ($remaining > 0) {
            throw new \RuntimeException('تعذر مطابقة التعديل مع دفعات المخزون الحالية.');
        }
    }

    private function syncInventoryExpiry(Inventory $inventory): void
    {
        $nextExpiry = InventoryBatch::query()
            ->where('inventory_id', $inventory->id)
            ->available()
            ->whereNotNull('expiry_date')
            ->min('expiry_date');

        $inventory->forceFill(['expiry_date' => $nextExpiry])->saveQuietly();
    }
}

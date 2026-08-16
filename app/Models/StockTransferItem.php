<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockTransferItem extends Model
{
    protected $fillable = ['stock_transfer_id', 'source_inventory_id', 'destination_inventory_id', 'item_name', 'quantity'];

    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }

    public function stockTransfer(): BelongsTo
    {
        return $this->belongsTo(StockTransfer::class);
    }

    public function sourceInventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'source_inventory_id');
    }

    public function destinationInventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'destination_inventory_id');
    }

    public function batchAllocations(): HasMany
    {
        return $this->hasMany(StockTransferBatchAllocation::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransferBatchAllocation extends Model
{
    protected $fillable = ['stock_transfer_item_id', 'source_batch_id', 'quantity', 'batch_number', 'expiry_date'];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'expiry_date' => 'date'];
    }

    public function transferItem(): BelongsTo
    {
        return $this->belongsTo(StockTransferItem::class, 'stock_transfer_item_id');
    }

    public function sourceBatch(): BelongsTo
    {
        return $this->belongsTo(InventoryBatch::class, 'source_batch_id');
    }
}

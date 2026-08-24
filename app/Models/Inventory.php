<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'item_name',
        'quantity',
        'expiry_date',
        'warehouse_id',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
        ];
    }

    public function scopeInActiveWarehouse(Builder $query): Builder
    {
        return $query->whereHas('warehouse', fn (Builder $warehouses) => $warehouses->active());
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class, 'item_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function donationItems(): HasMany
    {
        return $this->hasMany(DonationItem::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(InventoryBatch::class);
    }

    public function stockCountItems(): HasMany
    {
        return $this->hasMany(StockCountItem::class);
    }

    public function outgoingTransferItems(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'source_inventory_id');
    }

    public function incomingTransferItems(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'destination_inventory_id');
    }
}

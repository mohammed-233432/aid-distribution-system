<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class InventoryBatch extends Model
{
    public const STATUSES = [
        'active' => 'متاحة',
        'depleted' => 'مستهلكة',
        'quarantined' => 'معلّقة',
    ];

    protected $fillable = [
        'inventory_id',
        'source_type',
        'source_id',
        'batch_number',
        'quantity_received',
        'quantity_remaining',
        'expiry_date',
        'received_at',
        'status',
        'created_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'received_at' => 'datetime',
        ];
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function source(): MorphTo
    {
        return $this->morphTo();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(DistributionBatchAllocation::class);
    }

    public function transferAllocations(): HasMany
    {
        return $this->hasMany(StockTransferBatchAllocation::class, 'source_batch_id');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'active')->where('quantity_remaining', '>', 0);
    }

    public function scopeDistributable(Builder $query): Builder
    {
        return $query->available()->where(function (Builder $batches) {
            $batches->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', today());
        });
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isExpired(): bool
    {
        return $this->expiry_date?->isBefore(now()->startOfDay()) ?? false;
    }
}

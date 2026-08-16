<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockTransfer extends Model
{
    public const STATUSES = [
        'draft' => 'مسودة',
        'in_transit' => 'قيد النقل',
        'received' => 'تم الاستلام',
        'cancelled' => 'ملغي',
    ];

    protected $fillable = [
        'transfer_number', 'source_warehouse_id', 'destination_warehouse_id', 'status',
        'transfer_date', 'expected_arrival_date', 'created_by', 'dispatched_by', 'received_by',
        'cancelled_by', 'dispatched_at', 'received_at', 'cancelled_at', 'notes',
        'receipt_notes', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'transfer_date' => 'date',
            'expected_arrival_date' => 'date',
            'dispatched_at' => 'datetime',
            'received_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function sourceWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'source_warehouse_id');
    }

    public function destinationWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'destination_warehouse_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockTransferItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isInTransit(): bool
    {
        return $this->status === 'in_transit';
    }

    public function isReceived(): bool
    {
        return $this->status === 'received';
    }
}

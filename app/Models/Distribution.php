<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distribution extends Model
{
    protected $attributes = [
        'status' => 'completed',
    ];

    protected $fillable = [
        'family_id',
        'campaign_id',
        'item_id',
        'quantity_distributed',
        'distribution_date',
        'status',
        'user_id',
        'cancelled_by',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'distribution_date' => 'date',
            'cancelled_at' => 'datetime',
        ];
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class)->withTrashed();
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class)->withTrashed();
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'item_id')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function batchAllocations(): HasMany
    {
        return $this->hasMany(DistributionBatchAllocation::class);
    }
}

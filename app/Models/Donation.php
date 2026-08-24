<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donation extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'in_kind' => 'تبرع عيني',
        'financial' => 'دعم مالي',
        'service' => 'دعم خدمي',
    ];

    public const STATUSES = [
        'draft' => 'مسودة',
        'received' => 'تم الاستلام',
        'cancelled' => 'ملغي',
    ];

    public const CURRENCIES = ['USD', 'ILS', 'JOD', 'EUR'];

    protected $fillable = [
        'organization_id',
        'campaign_id',
        'warehouse_id',
        'donation_number',
        'donation_type',
        'donation_date',
        'status',
        'estimated_value',
        'currency',
        'created_by',
        'received_by',
        'received_at',
        'cancelled_by',
        'cancelled_at',
        'cancellation_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'donation_date' => 'date',
            'received_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'estimated_value' => 'decimal:2',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class)->withTrashed();
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class)->withTrashed();
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DonationItem::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->donation_type] ?? $this->donation_type;
    }

    public function statusLabel(): string
    {
        if ($this->trashed()) {
            return 'مؤرشف';
        }

        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isReceived(): bool
    {
        return $this->status === 'received';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}

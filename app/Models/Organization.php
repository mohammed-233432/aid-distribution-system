<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'donor' => 'جهة مانحة',
        'supporter' => 'جهة داعمة',
        'partner' => 'جهة شريكة',
        'supplier' => 'جهة مورّدة',
        'implementer' => 'جهة منفّذة',
    ];

    public const SUPPORT_TYPES = [
        'financial' => 'دعم مالي',
        'vouchers' => 'دعم كبونات',
    ];

    protected $fillable = [
        'name_ar',
        'name_en',
        'type',
        'support_type',
        'registration_number',
        'country',
        'phone',
        'email',
        'website',
        'address',
        'notes',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(OrganizationContact::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(Campaign::class)
            ->withPivot(['role', 'contribution_value', 'notes'])
            ->withTimestamps();
    }

    public function primaryContact(): HasOne
    {
        return $this->hasOne(OrganizationContact::class)->where('is_primary', true);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sponsoredWarehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class, 'sponsor_organization_id');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function supportTypeLabel(): string
    {
        return self::SUPPORT_TYPES[$this->support_type] ?? $this->support_type;
    }

    public function supportsVouchers(): bool
    {
        return $this->support_type === 'vouchers';
    }

    public function statusLabel(): string
    {
        if ($this->trashed()) {
            return 'مؤرشفة';
        }

        return $this->is_active ? 'نشطة' : 'غير نشطة';
    }
}

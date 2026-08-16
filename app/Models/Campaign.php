<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'planned' => 'مخططة',
        'active' => 'نشطة',
        'completed' => 'مكتملة',
        'suspended' => 'معلّقة',
    ];

    public const CURRENCIES = ['USD', 'ILS', 'JOD', 'EUR'];

    protected $fillable = [
        'code', 'name', 'description', 'start_date', 'end_date', 'status',
        'target_families', 'budget', 'currency', 'location', 'manager_id',
        'created_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'budget' => 'decimal:2',
        ];
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->withPivot(['role', 'contribution_value', 'notes'])
            ->withTimestamps();
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusLabel(): string
    {
        if ($this->trashed()) {
            return 'مؤرشفة';
        }

        return self::STATUSES[$this->status] ?? $this->status;
    }
}

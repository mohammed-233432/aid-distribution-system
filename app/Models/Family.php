<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Family extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'family_name',
        'members_count',
        'address',
        'special_needs',
        'qr_code',
    ];

    protected static function booted(): void
    {
        static::creating(function (Family $family) {
            if (empty($family->qr_code)) {
                $family->qr_code = 'FAM-'.strtoupper(Str::random(8));
            }
        });
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }
}

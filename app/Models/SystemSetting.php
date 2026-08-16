<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    public const ALERT_DEFAULTS = [
        'low_stock_threshold' => 50,
        'expiry_warning_days' => 30,
        'transfer_overdue_grace_days' => 0,
        'stock_count_review_days' => 1,
        'stale_transfer_draft_days' => 3,
    ];

    protected $fillable = ['key', 'value', 'group', 'updated_by'];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function alertSettings(): array
    {
        return Cache::remember('system-settings.alerts', 300, function () {
            $stored = static::query()->where('group', 'alerts')->pluck('value', 'key');

            return collect(self::ALERT_DEFAULTS)->mapWithKeys(fn ($default, $key) => [
                $key => (int) ($stored[$key] ?? $default),
            ])->all();
        });
    }

    public static function saveAlertSettings(array $settings, ?int $userId): void
    {
        foreach (self::ALERT_DEFAULTS as $key => $default) {
            static::query()->updateOrCreate(['key' => $key], [
                'value' => (string) ($settings[$key] ?? $default),
                'group' => 'alerts',
                'updated_by' => $userId,
            ]);
        }

        Cache::forget('system-settings.alerts');
        Cache::forget('alert-center.navigation-summary');
    }
}

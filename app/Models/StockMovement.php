<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    protected $fillable = ['inventory_id', 'user_id', 'type', 'quantity_change', 'balance_after', 'reference_type', 'reference_id', 'note'];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'initial_stock' => 'رصيد افتتاحي',
            'manual_adjustment' => 'تعديل يدوي',
            'distribution' => 'توزيع مساعدة',
            'distribution_cancelled' => 'إلغاء توزيع',
            'donation_received' => 'استلام تبرع',
            'stock_count_adjustment' => 'تسوية جرد',
            'stock_transfer_out' => 'نقل صادر',
            'stock_transfer_in' => 'نقل وارد',
            'stock_transfer_cancelled' => 'إلغاء نقل',
            default => str_replace('_', ' ', $this->type),
        };
    }
}

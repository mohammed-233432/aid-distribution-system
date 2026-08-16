<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Inventory;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;

class AuditTrail
{
    public static function log(string $event, ?Model $subject = null, array $properties = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(), 'event' => $event, 'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(), 'properties' => $properties,
            'ip_address' => request()?->ip(), 'user_agent' => substr((string) request()?->userAgent(), 0, 500),
        ]);
    }

    public static function stock(Inventory $inventory, string $type, int $quantityChange, ?Model $reference = null, ?string $note = null): void
    {
        StockMovement::create([
            'inventory_id' => $inventory->id, 'user_id' => auth()->id(), 'type' => $type,
            'quantity_change' => $quantityChange, 'balance_after' => $inventory->quantity,
            'reference_type' => $reference?->getMorphClass(), 'reference_id' => $reference?->getKey(), 'note' => $note,
        ]);
    }
}

<?php

namespace App\Services;

use App\Models\Distribution;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DistributionFilterService
{
    public function values(Request $request): array
    {
        $from = $this->validDate($request->input('from'), now()->startOfMonth()->format('Y-m-d'));
        $to = $this->validDate($request->input('to'), now()->format('Y-m-d'));
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        $quantityMin = $request->filled('quantity_min') ? max(0, $request->integer('quantity_min')) : null;
        $quantityMax = $request->filled('quantity_max') ? max(0, $request->integer('quantity_max')) : null;
        if ($quantityMin !== null && $quantityMax !== null && $quantityMin > $quantityMax) {
            [$quantityMin, $quantityMax] = [$quantityMax, $quantityMin];
        }

        return [
            'from' => $from,
            'to' => $to,
            'search' => trim($request->string('search')->toString()),
            'family' => trim($request->string('family')->toString()),
            'warehouse_id' => $request->filled('warehouse_id') ? $request->integer('warehouse_id') : null,
            'campaign_id' => $request->filled('campaign_id') ? $request->integer('campaign_id') : null,
            'item_id' => $request->filled('item_id') ? $request->integer('item_id') : null,
            'user_id' => $request->filled('user_id') ? $request->integer('user_id') : null,
            'quantity_min' => $quantityMin,
            'quantity_max' => $quantityMax,
            'status' => in_array($request->input('status'), ['completed', 'cancelled', 'all'], true)
                ? $request->input('status')
                : 'completed',
        ];
    }

    public function query(array $filters, ?User $viewer = null): Builder
    {
        return Distribution::query()
            ->with(['family', 'campaign', 'item.warehouse', 'user'])
            ->when($filters['status'] !== 'all', fn ($query) => $query->where('status', $filters['status']))
            ->whereDate('distribution_date', '>=', $filters['from'])
            ->whereDate('distribution_date', '<=', $filters['to'])
            ->when($viewer && ! $viewer->hasPermission('distributions.view_all'), fn ($query) => $query->where('user_id', $viewer->id))
            ->when($filters['warehouse_id'], fn ($query, $warehouseId) => $query
                ->whereHas('item', fn ($items) => $items->where('warehouse_id', $warehouseId)))
            ->when($filters['campaign_id'], fn ($query, $campaignId) => $query->where('campaign_id', $campaignId))
            ->when($filters['item_id'], fn ($query, $itemId) => $query->where('item_id', $itemId))
            ->when($filters['user_id'], fn ($query, $userId) => $query->where('user_id', $userId))
            ->when($filters['quantity_min'] !== null, fn ($query) => $query->where('quantity_distributed', '>=', $filters['quantity_min']))
            ->when($filters['quantity_max'] !== null, fn ($query) => $query->where('quantity_distributed', '<=', $filters['quantity_max']))
            ->when($filters['family'], fn ($query, $family) => $query->whereHas('family', fn ($families) => $families
                ->where('family_name', 'like', "%{$family}%")
                ->orWhere('qr_code', 'like', "%{$family}%")))
            ->when($filters['search'], function ($query, $search) {
                $query->where(function ($rows) use ($search) {
                    $rows->whereHas('family', fn ($families) => $families
                        ->where('family_name', 'like', "%{$search}%")
                        ->orWhere('qr_code', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%"))
                        ->orWhereHas('item', fn ($items) => $items->where('item_name', 'like', "%{$search}%"))
                        ->orWhereHas('campaign', fn ($campaigns) => $campaigns
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%"))
                        ->orWhereHas('user', fn ($users) => $users->where('name', 'like', "%{$search}%"));
                });
            });
    }

    public function summary(array $filters, ?User $viewer = null): array
    {
        $query = $this->query($filters, $viewer);

        return [
            'count' => (clone $query)->count(),
            'quantity' => (int) (clone $query)->sum('quantity_distributed'),
            'families' => (clone $query)->distinct()->count('family_id'),
            'items' => (clone $query)->distinct()->count('item_id'),
        ];
    }

    public function activeLabels(array $filters): array
    {
        return array_filter([
            $filters['search'] ? 'بحث: '.$filters['search'] : null,
            $filters['family'] ? 'العائلة: '.$filters['family'] : null,
            $filters['quantity_min'] !== null ? 'الكمية من: '.$filters['quantity_min'] : null,
            $filters['quantity_max'] !== null ? 'الكمية إلى: '.$filters['quantity_max'] : null,
            $filters['status'] === 'cancelled' ? 'الحالة: ملغية' : null,
        ]);
    }

    private function validDate(mixed $value, string $default): string
    {
        if (! is_string($value) || $value === '') {
            return $default;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->format('Y-m-d');
        } catch (\Throwable) {
            return $default;
        }
    }
}

<?php

namespace App\Services;

use App\Models\Family;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\StockCount;
use App\Models\StockTransfer;
use App\Models\SystemSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AlertCenterService
{
    public const TYPES = [
        'stock' => 'المخزون',
        'expiry' => 'الصلاحية',
        'transfer' => 'النقل',
        'count' => 'الجرد',
        'family' => 'العائلات',
    ];

    public const SEVERITIES = [
        'critical' => 'حرج',
        'warning' => 'تحذير',
        'info' => 'متابعة',
    ];

    public function settings(): array
    {
        return SystemSetting::alertSettings();
    }

    public function alerts(): Collection
    {
        $settings = $this->settings();
        $alerts = collect();

        Inventory::inActiveWarehouse()->with('warehouse')->orderBy('quantity')->get()->each(function (Inventory $inventory) use ($alerts, $settings) {
            if ($inventory->quantity <= 0) {
                $alerts->push($this->make(
                    "stock-out-{$inventory->id}", 'stock', 'critical', 'نفاد المخزون',
                    "نفد رصيد {$inventory->item_name} بالكامل ويحتاج إلى توريد أو نقل عاجل.",
                    $inventory->item_name, $inventory->warehouse?->warehouse_name, now(),
                    route('inventories.show', $inventory), 'معالجة الرصيد', $inventory->warehouse_id,
                ));
            } elseif ($inventory->quantity <= $settings['low_stock_threshold']) {
                $alerts->push($this->make(
                    "stock-low-{$inventory->id}", 'stock', 'warning', 'مخزون منخفض',
                    "المتبقي من {$inventory->item_name} هو {$inventory->quantity} وحدة فقط.",
                    "{$inventory->quantity} وحدة", $inventory->warehouse?->warehouse_name, now(),
                    route('inventories.show', $inventory), 'عرض الصنف', $inventory->warehouse_id,
                ));
            }
        });

        InventoryBatch::query()->available()->whereHas('inventory.warehouse', fn ($warehouses) => $warehouses->active())->with('inventory.warehouse')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', today()->addDays($settings['expiry_warning_days']))
            ->orderBy('expiry_date')->get()
            ->each(function (InventoryBatch $batch) use ($alerts) {
                $expired = $batch->expiry_date->isBefore(today());
                $days = today()->diffInDays($batch->expiry_date, false);
                $description = $expired
                    ? 'انتهت صلاحية الدفعة منذ '.abs($days).' يوم، ويجب عزلها عن التوزيع.'
                    : ($days === 0 ? 'تنتهي صلاحية الدفعة اليوم.' : "تنتهي صلاحية الدفعة خلال {$days} يوم.");
                $alerts->push($this->make(
                    "batch-expiry-{$batch->id}", 'expiry', $expired ? 'critical' : 'warning',
                    $expired ? 'دفعة منتهية الصلاحية' : 'صلاحية دفعة قريبة', $description,
                    $batch->inventory?->item_name ?? 'دفعة مخزون',
                    $batch->inventory?->warehouse?->warehouse_name,
                    $batch->expiry_date,
                    route('inventory-batches.show', $batch), 'عرض الدفعة', $batch->inventory?->warehouse_id,
                ));
            });

        StockTransfer::query()->with(['sourceWarehouse', 'destinationWarehouse'])
            ->where('status', 'in_transit')->orderBy('expected_arrival_date')->get()
            ->each(function (StockTransfer $transfer) use ($alerts, $settings) {
                if (! $transfer->expected_arrival_date) {
                    return;
                }
                $deadline = $transfer->expected_arrival_date->copy()->addDays($settings['transfer_overdue_grace_days']);
                $overdue = $deadline->isBefore(today());
                $dueToday = $transfer->expected_arrival_date->isSameDay(today());
                if (! $overdue && ! $dueToday) {
                    return;
                }
                $days = max(0, today()->diffInDays($deadline, false) * -1);
                $alerts->push($this->make(
                    "transfer-due-{$transfer->id}", 'transfer', $overdue ? 'critical' : 'warning',
                    $overdue ? 'شحنة متأخرة عن الوصول' : 'شحنة يفترض وصولها اليوم',
                    $overdue ? "تأخر النقل {$transfer->transfer_number} لمدة {$days} يوم بعد فترة السماح." : "تابع وصول النقل {$transfer->transfer_number} وأكد الاستلام عند وصوله.",
                    "{$transfer->sourceWarehouse->warehouse_name} ← {$transfer->destinationWarehouse->warehouse_name}",
                    $transfer->destinationWarehouse->warehouse_name,
                    $transfer->expected_arrival_date,
                    route('stock-transfers.show', $transfer), 'متابعة الشحنة', $transfer->destination_warehouse_id,
                ));
            });

        StockTransfer::query()->with(['sourceWarehouse', 'destinationWarehouse'])
            ->where('status', 'draft')
            ->whereDate('created_at', '<=', now()->subDays($settings['stale_transfer_draft_days']))
            ->oldest()->get()
            ->each(function (StockTransfer $transfer) use ($alerts) {
                $alerts->push($this->make(
                    "transfer-draft-{$transfer->id}", 'transfer', 'info', 'مسودة نقل لم تُرسل',
                    "المسودة {$transfer->transfer_number} ما زالت بانتظار المراجعة أو الإرسال.",
                    "{$transfer->sourceWarehouse->warehouse_name} ← {$transfer->destinationWarehouse->warehouse_name}",
                    $transfer->sourceWarehouse->warehouse_name,
                    $transfer->created_at,
                    route('stock-transfers.show', $transfer), 'مراجعة المسودة', $transfer->source_warehouse_id,
                ));
            });

        StockCount::query()->with('warehouse')->where('status', 'submitted')->oldest('submitted_at')->get()
            ->each(function (StockCount $count) use ($alerts, $settings) {
                $submittedAt = $count->submitted_at ?? $count->updated_at;
                $waitingDays = $submittedAt->startOfDay()->diffInDays(today());
                $severity = $waitingDays >= $settings['stock_count_review_days'] ? 'warning' : 'info';
                $alerts->push($this->make(
                    "count-review-{$count->id}", 'count', $severity, 'جرد ينتظر الاعتماد',
                    "الجرد {$count->count_number} ينتظر مراجعة المدير منذ {$waitingDays} يوم.",
                    $count->warehouse->warehouse_name, $count->warehouse->warehouse_name, $submittedAt,
                    route('stock-counts.show', $count), 'مراجعة الجرد', $count->warehouse_id,
                ));
            });

        $monthlyLimit = (int) config('aid.max_distributions_per_family_per_month', 0);
        if ($monthlyLimit > 0) {
            Family::query()->withCount(['distributions as monthly_distributions_count' => fn ($query) => $query
                ->completed()
                ->whereBetween('distribution_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])])
                ->orderBy('family_name')->get()
                ->filter(fn (Family $family) => $family->monthly_distributions_count >= $monthlyLimit)
                ->sortByDesc('monthly_distributions_count')
                ->each(function (Family $family) use ($alerts, $monthlyLimit) {
                    $alerts->push($this->make(
                        "family-limit-{$family->id}", 'family', 'info', 'عائلة بلغت الحد الشهري',
                        "سُجل للعائلة {$family->monthly_distributions_count} توزيعات هذا الشهر، والحد المحدد هو {$monthlyLimit}.",
                        $family->family_name, null, now(),
                        route('families.show', $family), 'عرض العائلة', null,
                    ));
                });
        }

        $weights = ['critical' => 0, 'warning' => 1, 'info' => 2];

        return $alerts->sortBy(fn ($alert) => sprintf('%d-%s', $weights[$alert['severity']], $alert['date']->format('YmdHis')))->values();
    }

    public function summary(?Collection $alerts = null): array
    {
        $alerts ??= $this->alerts();

        return [
            'total' => $alerts->count(),
            'critical' => $alerts->where('severity', 'critical')->count(),
            'warning' => $alerts->where('severity', 'warning')->count(),
            'info' => $alerts->where('severity', 'info')->count(),
        ];
    }

    public function summaryCached(): array
    {
        return Cache::remember('alert-center.navigation-summary', 60, fn () => $this->summary());
    }

    private function make(
        string $id,
        string $type,
        string $severity,
        string $title,
        string $description,
        string $subject,
        ?string $location,
        $date,
        string $url,
        string $action,
        ?int $warehouseId,
    ): array {
        return compact('id', 'type', 'severity', 'title', 'description', 'subject', 'location', 'date', 'url', 'action', 'warehouseId');
    }
}

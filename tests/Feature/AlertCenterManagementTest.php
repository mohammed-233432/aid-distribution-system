<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\StockCount;
use App\Models\StockTransfer;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\AlertCenterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AlertCenterManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_alert_center_prioritizes_stock_expiry_transfer_and_count_cases(): void
    {
        [$manager, $source, $destination] = $this->fixtures();
        $low = Inventory::create(['item_name' => 'حليب أطفال', 'quantity' => 4, 'warehouse_id' => $source->id]);
        Inventory::create(['item_name' => 'بطانيات', 'quantity' => 0, 'warehouse_id' => $source->id]);
        $low->batches()->create([
            'batch_number' => 'EXP-001',
            'quantity_received' => 4,
            'quantity_remaining' => 4,
            'expiry_date' => today()->subDay(),
            'received_at' => now()->subMonth(),
            'status' => 'active',
            'created_by' => $manager->id,
        ]);
        StockTransfer::create([
            'transfer_number' => 'TR-ALERT-001',
            'source_warehouse_id' => $source->id,
            'destination_warehouse_id' => $destination->id,
            'status' => 'in_transit',
            'transfer_date' => today()->subDays(3),
            'expected_arrival_date' => today()->subDay(),
            'created_by' => $manager->id,
            'dispatched_by' => $manager->id,
            'dispatched_at' => now()->subDays(3),
        ]);
        StockCount::create([
            'count_number' => 'SC-ALERT-001',
            'warehouse_id' => $source->id,
            'status' => 'submitted',
            'counted_at' => today()->subDays(2),
            'created_by' => $manager->id,
            'submitted_by' => $manager->id,
            'submitted_at' => now()->subDays(2),
        ]);

        $alerts = app(AlertCenterService::class)->alerts();

        $this->assertTrue($alerts->contains(fn ($alert) => $alert['id'] === 'stock-out-2' && $alert['severity'] === 'critical'));
        $this->assertTrue($alerts->contains(fn ($alert) => $alert['id'] === 'stock-low-1' && $alert['severity'] === 'warning'));
        $this->assertTrue($alerts->contains(fn ($alert) => $alert['type'] === 'expiry' && $alert['severity'] === 'critical'));
        $this->assertTrue($alerts->contains(fn ($alert) => $alert['type'] === 'transfer' && $alert['severity'] === 'critical'));
        $this->assertTrue($alerts->contains(fn ($alert) => $alert['type'] === 'count' && $alert['severity'] === 'warning'));

        $this->actingAs($manager)->get(route('alerts.index'))
            ->assertOk()
            ->assertSee('مركز التنبيهات الذكي')
            ->assertSee('شحنة متأخرة عن الوصول')
            ->assertSee('دفعة منتهية الصلاحية');
    }

    public function test_manager_can_update_alert_rules_and_dashboard_uses_the_new_threshold(): void
    {
        [$manager, $source] = $this->fixtures();
        Inventory::create(['item_name' => 'أرز تجريبي', 'quantity' => 70, 'warehouse_id' => $source->id]);

        $this->actingAs($manager)->put(route('alerts.settings.update'), [
            'low_stock_threshold' => 80,
            'expiry_warning_days' => 45,
            'transfer_overdue_grace_days' => 2,
            'stock_count_review_days' => 3,
            'stale_transfer_draft_days' => 5,
        ])->assertRedirect(route('alerts.index'));

        $this->assertDatabaseHas('system_settings', ['key' => 'low_stock_threshold', 'value' => '80']);
        $this->assertSame(80, SystemSetting::alertSettings()['low_stock_threshold']);
        $this->actingAs($manager)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('80 أو أقل')
            ->assertSee('أرز تجريبي')
            ->assertSee('dashboard-chart-summary', false)
            ->assertSee('dash-line-chart', false);
        $this->assertDatabaseHas('audit_logs', ['event' => 'alert_settings.updated']);
    }

    public function test_storekeeper_can_view_alerts_but_only_manager_can_change_rules(): void
    {
        [, , , $storekeeper] = $this->fixtures();

        $this->actingAs($storekeeper)->get(route('alerts.index'))->assertOk();
        $this->actingAs($storekeeper)->put(route('alerts.settings.update'), [
            'low_stock_threshold' => 10,
            'expiry_warning_days' => 10,
            'transfer_overdue_grace_days' => 0,
            'stock_count_review_days' => 1,
            'stale_transfer_draft_days' => 3,
        ])->assertForbidden();
    }

    public function test_distributor_cannot_access_alert_center(): void
    {
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($distributor)->get(route('alerts.index'))->assertForbidden();
    }

    private function fixtures(): array
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $storekeeper = User::factory()->create(['role' => 'Storekeeper']);
        $source = Warehouse::create(['warehouse_name' => 'المخزن المركزي', 'location' => 'غزة']);
        $destination = Warehouse::create(['warehouse_name' => 'مخزن الشمال', 'location' => 'الشمال']);

        return [$manager, $source, $destination, $storekeeper];
    }
}

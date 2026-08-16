<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\StockCount;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockCountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_storekeeper_can_create_save_and_submit_a_stock_count_without_changing_stock(): void
    {
        [$storekeeper, $warehouse, $inventory] = $this->fixtures('Storekeeper');

        $this->actingAs($storekeeper)->post(route('stock-counts.store'), [
            'warehouse_id' => $warehouse->id,
            'counted_at' => '2026-08-14',
            'notes' => 'جرد نهاية الشهر',
        ])->assertRedirect();

        $count = StockCount::with('items')->firstOrFail();
        $item = $count->items->firstOrFail();
        $this->assertSame('draft', $count->status);
        $this->assertSame(10, $item->system_quantity);

        $this->actingAs($storekeeper)->put(route('stock-counts.update', $count), [
            'items' => [$item->id => ['actual_quantity' => 8, 'reason' => 'وحدتان تالفتان']],
            'notes' => 'تم العد مرتين',
            'action' => 'submit',
        ])->assertRedirect(route('stock-counts.show', $count));

        $this->assertSame('submitted', $count->fresh()->status);
        $this->assertSame(10, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('stock_count_items', [
            'id' => $item->id,
            'actual_quantity' => 8,
            'difference' => -2,
            'reason' => 'وحدتان تالفتان',
        ]);
    }

    public function test_manager_approval_reconciles_inventory_batches_and_audit_trails(): void
    {
        [$manager, $warehouse, $inventory] = $this->fixtures('Manager');
        $count = $this->submittedCount($manager, $warehouse, $inventory, 8, 'تلف أثناء التخزين');

        $this->actingAs($manager)->post(route('stock-counts.approve', $count), [
            'review_notes' => 'تمت المطابقة مع محضر المخزن',
        ])->assertRedirect(route('stock-counts.show', $count));

        $this->assertSame('approved', $count->fresh()->status);
        $this->assertSame(8, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'inventory_id' => $inventory->id,
            'type' => 'stock_count_adjustment',
            'quantity_change' => -2,
            'balance_after' => 8,
            'reference_id' => $count->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'stock_count.approved',
            'subject_id' => $count->id,
        ]);
        $this->assertSame(8, (int) $inventory->batches()->sum('quantity_remaining'));
    }

    public function test_approval_is_blocked_when_stock_changed_after_the_count_started(): void
    {
        [$manager, $warehouse, $inventory] = $this->fixtures('Manager');
        $count = $this->submittedCount($manager, $warehouse, $inventory, 8, 'فرق فعلي');
        $inventory->update(['quantity' => 9]);

        $this->actingAs($manager)
            ->post(route('stock-counts.approve', $count))
            ->assertSessionHasErrors('stock_count');

        $this->assertSame('submitted', $count->fresh()->status);
        $this->assertSame(9, $inventory->fresh()->quantity);
        $this->assertDatabaseMissing('stock_movements', ['type' => 'stock_count_adjustment', 'reference_id' => $count->id]);
    }

    public function test_approval_is_blocked_when_a_new_item_arrives_after_the_count_started(): void
    {
        [$manager, $warehouse, $inventory] = $this->fixtures('Manager');
        $count = $this->submittedCount($manager, $warehouse, $inventory, 10, null);
        Inventory::create([
            'item_name' => 'صنف وصل بعد بدء الجرد',
            'quantity' => 3,
            'warehouse_id' => $warehouse->id,
        ]);

        $this->actingAs($manager)
            ->post(route('stock-counts.approve', $count))
            ->assertSessionHasErrors('stock_count');

        $this->assertSame('submitted', $count->fresh()->status);
    }

    public function test_difference_reason_is_required_before_submission(): void
    {
        [$storekeeper, $warehouse] = $this->fixtures('Storekeeper');
        $this->actingAs($storekeeper)->post(route('stock-counts.store'), [
            'warehouse_id' => $warehouse->id,
            'counted_at' => '2026-08-14',
        ]);
        $count = StockCount::with('items')->firstOrFail();
        $item = $count->items->firstOrFail();

        $this->actingAs($storekeeper)->put(route('stock-counts.update', $count), [
            'items' => [$item->id => ['actual_quantity' => 7, 'reason' => '']],
            'action' => 'submit',
        ])->assertSessionHasErrors("items.{$item->id}.reason");

        $this->assertSame('draft', $count->fresh()->status);
        $this->assertNull($item->fresh()->actual_quantity);
    }

    public function test_only_manager_can_approve_and_distributor_cannot_access_counts(): void
    {
        [$storekeeper, $warehouse, $inventory] = $this->fixtures('Storekeeper');
        $manager = User::factory()->create(['role' => 'Manager']);
        $count = $this->submittedCount($storekeeper, $warehouse, $inventory, 10, null);

        $this->actingAs($storekeeper)->post(route('stock-counts.approve', $count))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'Distributor']))
            ->get(route('stock-counts.index'))
            ->assertForbidden();
        $this->actingAs($manager)->get(route('stock-counts.show', $count))->assertOk();
    }

    private function fixtures(string $role): array
    {
        $user = User::factory()->create(['role' => $role]);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن الجرد', 'location' => 'غزة']);
        $inventory = Inventory::create([
            'item_name' => 'طرد غذائي',
            'quantity' => 10,
            'warehouse_id' => $warehouse->id,
        ]);

        return [$user, $warehouse, $inventory];
    }

    private function submittedCount(User $user, Warehouse $warehouse, Inventory $inventory, int $actual, ?string $reason): StockCount
    {
        $count = StockCount::create([
            'count_number' => 'SC-TEST-'.str_pad((string) $inventory->id, 4, '0', STR_PAD_LEFT),
            'warehouse_id' => $warehouse->id,
            'status' => 'submitted',
            'counted_at' => '2026-08-14',
            'created_by' => $user->id,
            'submitted_by' => $user->id,
            'submitted_at' => now(),
        ]);
        $count->items()->create([
            'inventory_id' => $inventory->id,
            'item_name' => $inventory->item_name,
            'system_quantity' => 10,
            'actual_quantity' => $actual,
            'difference' => $actual - 10,
            'reason' => $reason,
        ]);

        return $count;
    }
}

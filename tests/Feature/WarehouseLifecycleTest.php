<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarehouseLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_unused_warehouse_is_deleted_permanently(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن مؤقت']);

        $this->actingAs($manager)
            ->delete(route('warehouses.destroy', $warehouse))
            ->assertRedirect(route('warehouses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('warehouses', ['id' => $warehouse->id]);
    }

    public function test_warehouse_with_available_stock_must_be_transferred_before_archiving(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن مليء']);
        Inventory::create([
            'warehouse_id' => $warehouse->id,
            'item_name' => 'طرد غذائي',
            'quantity' => 12,
        ]);

        $this->actingAs($manager)
            ->delete(route('warehouses.destroy', $warehouse))
            ->assertRedirect(route('warehouses.index'))
            ->assertSessionHas('error');

        $this->assertNull($warehouse->fresh()->archived_at);
    }

    public function test_used_empty_warehouse_is_archived_and_can_be_restored(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن قديم']);
        $inventory = Inventory::create([
            'warehouse_id' => $warehouse->id,
            'item_name' => 'بطانيات',
            'quantity' => 0,
        ]);
        $inventory->delete();

        $this->actingAs($manager)->get(route('warehouses.index'))
            ->assertOk()
            ->assertSeeText('أرشفة')
            ->assertDontSeeText('حذف نهائي');

        $this->actingAs($manager)
            ->delete(route('warehouses.destroy', $warehouse))
            ->assertSessionHas('success');

        $this->assertNotNull($warehouse->fresh()->archived_at);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'warehouse.archived',
            'subject_id' => $warehouse->id,
        ]);

        $this->actingAs($manager)
            ->post(route('warehouses.restore', $warehouse->id))
            ->assertRedirect(route('warehouses.index', ['status' => 'archived']))
            ->assertSessionHas('success');

        $this->assertNull($warehouse->fresh()->archived_at);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'warehouse.restored',
            'subject_id' => $warehouse->id,
        ]);
    }

    public function test_archived_warehouse_is_hidden_from_new_transfer_form(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        Warehouse::create(['warehouse_name' => 'مخزن نشط']);
        Warehouse::create(['warehouse_name' => 'مخزن مؤرشف', 'archived_at' => now()]);

        $this->actingAs($manager)
            ->get(route('stock-transfers.create'))
            ->assertOk()
            ->assertSee('مخزن نشط')
            ->assertDontSee('مخزن مؤرشف');
    }
}

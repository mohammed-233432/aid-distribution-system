<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryLifecyclePresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_actions_match_balance_and_history_and_transfer_is_prefilled(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن المصدر']);
        Warehouse::create(['warehouse_name' => 'مخزن الوجهة']);

        $stocked = Inventory::create([
            'warehouse_id' => $warehouse->id,
            'item_name' => 'صنف برصيد',
            'quantity' => 5,
        ]);
        InventoryBatch::create([
            'inventory_id' => $stocked->id,
            'batch_number' => 'ACTIVE-1',
            'quantity_received' => 5,
            'quantity_remaining' => 5,
            'expiry_date' => today()->addMonth(),
            'received_at' => now(),
            'status' => 'active',
            'created_by' => $manager->id,
        ]);

        $historic = Inventory::create([
            'warehouse_id' => $warehouse->id,
            'item_name' => 'صنف له سجل',
            'quantity' => 0,
        ]);
        InventoryBatch::create([
            'inventory_id' => $historic->id,
            'batch_number' => 'OLD-1',
            'quantity_received' => 2,
            'quantity_remaining' => 0,
            'received_at' => now()->subMonth(),
            'status' => 'depleted',
            'created_by' => $manager->id,
        ]);

        Inventory::create([
            'warehouse_id' => $warehouse->id,
            'item_name' => 'صنف غير مستخدم',
            'quantity' => 0,
        ]);

        $this->actingAs($manager)->get(route('inventories.index'))
            ->assertOk()
            ->assertSeeText('نقل الرصيد')
            ->assertSeeText('أرشفة')
            ->assertSeeText('حذف نهائي')
            ->assertSee(route('stock-transfers.create', [
                'source_warehouse_id' => $warehouse->id,
                'inventory_id' => $stocked->id,
            ]));

        $this->actingAs($manager)->get(route('stock-transfers.create', [
            'source_warehouse_id' => $warehouse->id,
            'inventory_id' => $stocked->id,
        ]))
            ->assertOk()
            ->assertViewHas('prefillInventoryId', $stocked->id)
            ->assertViewHas('prefillInventoryQuantity', 5);
    }
}

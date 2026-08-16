<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransferManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_storekeeper_can_create_a_transfer_draft_without_changing_stock(): void
    {
        [$storekeeper, $source, $destination, $inventory] = $this->fixtures('Storekeeper');

        $this->actingAs($storekeeper)->post(route('stock-transfers.store'), [
            'source_warehouse_id' => $source->id,
            'destination_warehouse_id' => $destination->id,
            'transfer_date' => '2026-08-14',
            'expected_arrival_date' => '2026-08-15',
            'notes' => 'نقل تجريبي بين المخازن',
            'items' => [[
                'source_inventory_id' => $inventory->id,
                'quantity' => 6,
            ]],
        ])->assertRedirect();

        $transfer = StockTransfer::with('items')->firstOrFail();
        $this->assertSame('draft', $transfer->status);
        $this->assertSame(6, $transfer->items->firstOrFail()->quantity);
        $this->assertSame(10, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'stock_transfer.created',
            'subject_id' => $transfer->id,
        ]);
    }

    public function test_dispatch_and_receive_move_inventory_and_preserve_batch_expiry(): void
    {
        [$storekeeper, $source, $destination, $inventory] = $this->fixtures('Storekeeper');
        $transfer = $this->draftTransfer($storekeeper, $source, $destination, $inventory, 6);

        $this->actingAs($storekeeper)
            ->post(route('stock-transfers.dispatch', $transfer))
            ->assertRedirect(route('stock-transfers.show', $transfer));

        $transfer->refresh();
        $this->assertSame('in_transit', $transfer->status);
        $this->assertSame(4, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('stock_transfer_batch_allocations', [
            'quantity' => 4,
            'batch_number' => 'EARLY-001',
            'expiry_date' => '2026-09-01 00:00:00',
        ]);
        $this->assertDatabaseHas('stock_transfer_batch_allocations', [
            'quantity' => 2,
            'batch_number' => 'LATE-001',
            'expiry_date' => '2026-10-01 00:00:00',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'inventory_id' => $inventory->id,
            'type' => 'stock_transfer_out',
            'quantity_change' => -6,
            'balance_after' => 4,
        ]);

        $this->actingAs($storekeeper)->post(route('stock-transfers.receive', $transfer), [
            'receipt_notes' => 'تم عد الشحنة واستلامها كاملة',
        ])->assertRedirect(route('stock-transfers.show', $transfer));

        $destinationInventory = Inventory::where('warehouse_id', $destination->id)
            ->where('item_name', $inventory->item_name)
            ->firstOrFail();
        $this->assertSame('received', $transfer->fresh()->status);
        $this->assertSame(6, $destinationInventory->quantity);
        $this->assertSame(6, (int) $destinationInventory->batches()->sum('quantity_remaining'));
        $this->assertSame('2026-09-01', $destinationInventory->expiry_date->format('Y-m-d'));
        $this->assertDatabaseHas('stock_movements', [
            'inventory_id' => $destinationInventory->id,
            'type' => 'stock_transfer_in',
            'quantity_change' => 6,
            'balance_after' => 6,
        ]);
        $this->assertDatabaseHas('stock_transfer_items', [
            'stock_transfer_id' => $transfer->id,
            'destination_inventory_id' => $destinationInventory->id,
        ]);
    }

    public function test_manager_can_cancel_an_in_transit_transfer_and_restore_original_batches(): void
    {
        [$manager, $source, $destination, $inventory] = $this->fixtures('Manager');
        $transfer = $this->draftTransfer($manager, $source, $destination, $inventory, 6);

        $this->actingAs($manager)->post(route('stock-transfers.dispatch', $transfer));
        $this->assertSame(4, $inventory->fresh()->quantity);

        $this->actingAs($manager)->post(route('stock-transfers.cancel', $transfer), [
            'cancellation_reason' => 'تعذر وصول المركبة إلى المخزن الوجهة',
        ])->assertRedirect(route('stock-transfers.show', $transfer));

        $this->assertSame('cancelled', $transfer->fresh()->status);
        $this->assertSame(10, $inventory->fresh()->quantity);
        $this->assertSame(10, (int) $inventory->batches()->sum('quantity_remaining'));
        $this->assertSame(4, InventoryBatch::where('batch_number', 'EARLY-001')->value('quantity_remaining'));
        $this->assertSame(6, InventoryBatch::where('batch_number', 'LATE-001')->value('quantity_remaining'));
        $this->assertDatabaseHas('stock_movements', [
            'inventory_id' => $inventory->id,
            'type' => 'stock_transfer_cancelled',
            'quantity_change' => 6,
            'balance_after' => 10,
        ]);
    }

    public function test_dispatch_is_blocked_when_available_stock_is_insufficient(): void
    {
        [$storekeeper, $source, $destination, $inventory] = $this->fixtures('Storekeeper');
        $transfer = $this->draftTransfer($storekeeper, $source, $destination, $inventory, 11);

        $this->actingAs($storekeeper)
            ->post(route('stock-transfers.dispatch', $transfer))
            ->assertSessionHas('error');

        $this->assertSame('draft', $transfer->fresh()->status);
        $this->assertSame(10, $inventory->fresh()->quantity);
        $this->assertDatabaseCount('stock_transfer_batch_allocations', 0);
    }

    public function test_distributor_cannot_access_stock_transfers(): void
    {
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($distributor)
            ->get(route('stock-transfers.index'))
            ->assertForbidden();
    }

    private function fixtures(string $role): array
    {
        $user = User::factory()->create(['role' => $role]);
        $source = Warehouse::create(['warehouse_name' => 'المخزن المركزي', 'location' => 'غزة']);
        $destination = Warehouse::create(['warehouse_name' => 'مخزن الشمال', 'location' => 'الشمال']);
        $inventory = Inventory::create([
            'item_name' => 'طرد غذائي',
            'quantity' => 10,
            'warehouse_id' => $source->id,
            'expiry_date' => '2026-09-01',
        ]);
        $inventory->batches()->createMany([
            [
                'batch_number' => 'EARLY-001',
                'quantity_received' => 4,
                'quantity_remaining' => 4,
                'expiry_date' => '2026-09-01',
                'received_at' => '2026-08-01 09:00:00',
                'status' => 'active',
                'created_by' => $user->id,
            ],
            [
                'batch_number' => 'LATE-001',
                'quantity_received' => 6,
                'quantity_remaining' => 6,
                'expiry_date' => '2026-10-01',
                'received_at' => '2026-08-02 09:00:00',
                'status' => 'active',
                'created_by' => $user->id,
            ],
        ]);

        return [$user, $source, $destination, $inventory];
    }

    private function draftTransfer(User $user, Warehouse $source, Warehouse $destination, Inventory $inventory, int $quantity): StockTransfer
    {
        $transfer = StockTransfer::create([
            'transfer_number' => 'TR-TEST-'.str_pad((string) $inventory->id, 4, '0', STR_PAD_LEFT),
            'source_warehouse_id' => $source->id,
            'destination_warehouse_id' => $destination->id,
            'status' => 'draft',
            'transfer_date' => '2026-08-14',
            'expected_arrival_date' => '2026-08-15',
            'created_by' => $user->id,
        ]);
        $transfer->items()->create([
            'source_inventory_id' => $inventory->id,
            'item_name' => $inventory->item_name,
            'quantity' => $quantity,
        ]);

        return $transfer;
    }
}

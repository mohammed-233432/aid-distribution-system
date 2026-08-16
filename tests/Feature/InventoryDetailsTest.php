<?php

namespace Tests\Feature;

use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\Organization;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_view_a_complete_inventory_profile(): void
    {
        [$manager, $warehouse, $inventory] = $this->fixtures();
        $family = Family::create(['family_name' => 'عائلة الاختبار', 'members_count' => 5, 'address' => 'غزة']);
        Distribution::create([
            'family_id' => $family->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 5,
            'distribution_date' => today(),
            'user_id' => $manager->id,
        ]);
        $organization = Organization::create([
            'name_ar' => 'مؤسسة الدعم التجريبية',
            'type' => 'donor',
            'is_active' => true,
            'created_by' => $manager->id,
        ]);
        $donation = Donation::create([
            'organization_id' => $organization->id,
            'warehouse_id' => $warehouse->id,
            'donation_number' => 'DON-PROFILE-001',
            'donation_type' => 'in_kind',
            'donation_date' => today()->subWeek(),
            'status' => 'received',
            'created_by' => $manager->id,
            'received_by' => $manager->id,
            'received_at' => now()->subWeek(),
        ]);
        $donation->items()->create([
            'inventory_id' => $inventory->id,
            'item_name' => $inventory->item_name,
            'quantity' => 60,
            'batch_number' => 'PROFILE-BATCH-001',
            'expiry_date' => today()->addMonths(5),
        ]);
        StockMovement::create([
            'inventory_id' => $inventory->id,
            'user_id' => $manager->id,
            'type' => 'distribution',
            'quantity_change' => -5,
            'balance_after' => 55,
            'note' => 'صرف تجريبي للعائلة',
        ]);

        $this->actingAs($manager)->get(route('inventories.show', $inventory))
            ->assertOk()
            ->assertSee('ملف الصنف')
            ->assertSee('طرد غذائي متكامل')
            ->assertSee('عائلة الاختبار')
            ->assertSee('مؤسسة الدعم التجريبية')
            ->assertSee('DON-PROFILE-001')
            ->assertSee('صرف تجريبي للعائلة')
            ->assertSee('دفعات الصنف');
    }

    public function test_inventory_update_returns_to_the_item_profile_and_reconciles_batches(): void
    {
        [$manager, $warehouse, $inventory] = $this->fixtures();

        $this->actingAs($manager)->put(route('inventories.update', $inventory), [
            'item_name' => $inventory->item_name,
            'quantity' => 50,
            'expiry_date' => today()->addMonths(5)->toDateString(),
            'warehouse_id' => $warehouse->id,
        ])->assertRedirect(route('inventories.show', $inventory));

        $this->assertSame(50, $inventory->fresh()->quantity);
        $this->assertSame(50, (int) $inventory->batches()->sum('quantity_remaining'));
    }

    public function test_distributor_cannot_access_inventory_profiles(): void
    {
        [, , $inventory] = $this->fixtures();
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($distributor)->get(route('inventories.show', $inventory))->assertForbidden();
    }

    private function fixtures(): array
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $warehouse = Warehouse::create(['warehouse_name' => 'المخزن المركزي', 'location' => 'غزة']);
        $inventory = Inventory::create([
            'item_name' => 'طرد غذائي متكامل',
            'quantity' => 55,
            'expiry_date' => today()->addMonths(5),
            'warehouse_id' => $warehouse->id,
        ]);
        $inventory->batches()->create([
            'batch_number' => 'PROFILE-BATCH-001',
            'quantity_received' => 60,
            'quantity_remaining' => 55,
            'expiry_date' => today()->addMonths(5),
            'received_at' => now()->subWeek(),
            'status' => 'active',
            'created_by' => $manager->id,
        ]);

        return [$manager, $warehouse, $inventory];
    }
}

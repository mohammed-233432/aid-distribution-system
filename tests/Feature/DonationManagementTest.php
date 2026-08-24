<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Inventory;
use App\Models\Organization;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_donation_stays_a_draft_until_it_is_received(): void
    {
        [$manager, $organization, $warehouse, $inventory] = $this->fixtures();

        $response = $this->actingAs($manager)->post(route('donations.store'), [
            'organization_id' => $organization->id,
            'warehouse_id' => $warehouse->id,
            'donation_number' => '',
            'donation_type' => 'in_kind',
            'donation_date' => '2026-08-14',
            'estimated_value' => '250.00',
            'currency' => 'USD',
            'notes' => 'تبرع تجريبي',
            'items' => [[
                'inventory_id' => $inventory->id,
                'quantity' => 5,
                'unit_value' => '50.00',
                'batch_number' => 'B-100',
                'expiry_date' => '2027-08-14',
                'notes' => 'دفعة أولى',
            ]],
        ]);

        $donation = Donation::with('items')->firstOrFail();

        $response->assertRedirect(route('donations.show', $donation));
        $this->assertSame('draft', $donation->status);
        $this->assertSame(10, $inventory->fresh()->quantity);
        $this->assertStringStartsWith('DON-20260814-', $donation->donation_number);
        $this->assertDatabaseHas('donation_items', [
            'donation_id' => $donation->id,
            'inventory_id' => $inventory->id,
            'item_name' => 'أرز',
            'quantity' => 5,
        ]);
        $this->actingAs($manager)->get(route('donations.index'))->assertOk()->assertSee($donation->donation_number);
        $this->actingAs($manager)->get(route('donations.create'))->assertOk()->assertSee('تسجيل تبرع جديد');
        $this->actingAs($manager)->get(route('donations.show', $donation))->assertOk()->assertSee('أرز');
    }

    public function test_storekeeper_can_receive_donation_and_update_stock_once(): void
    {
        [$manager, $organization, $warehouse, $inventory] = $this->fixtures();
        $storekeeper = User::factory()->create(['role' => 'Storekeeper']);
        $donation = Donation::create([
            'organization_id' => $organization->id,
            'warehouse_id' => $warehouse->id,
            'donation_number' => 'DON-RECEIVE-1',
            'donation_type' => 'in_kind',
            'donation_date' => '2026-08-14',
            'status' => 'draft',
            'currency' => 'USD',
            'created_by' => $manager->id,
        ]);
        $donation->items()->create([
            'inventory_id' => $inventory->id,
            'item_name' => $inventory->item_name,
            'quantity' => 7,
        ]);

        $this->actingAs($storekeeper)
            ->post(route('donations.receive', $donation))
            ->assertRedirect(route('donations.show', $donation));

        $this->assertSame(17, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('donations', [
            'id' => $donation->id,
            'status' => 'received',
            'received_by' => $storekeeper->id,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'inventory_id' => $inventory->id,
            'type' => 'donation_received',
            'quantity_change' => 7,
            'balance_after' => 17,
        ]);
        $this->assertDatabaseHas('inventory_batches', [
            'inventory_id' => $inventory->id,
            'batch_number' => 'DON-RECEIVE-1-1',
            'quantity_received' => 7,
            'quantity_remaining' => 7,
            'status' => 'active',
        ]);
        $this->assertNotNull($donation->items()->firstOrFail()->inventory_batch_id);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'donation.received',
            'subject_id' => $donation->id,
        ]);

        $this->actingAs($storekeeper)
            ->post(route('donations.receive', $donation))
            ->assertSessionHasErrors('donation');
        $this->assertSame(17, $inventory->fresh()->quantity);
    }

    public function test_received_donation_cannot_be_edited(): void
    {
        [$manager, $organization, $warehouse] = $this->fixtures();
        $donation = Donation::create([
            'organization_id' => $organization->id,
            'warehouse_id' => $warehouse->id,
            'donation_number' => 'DON-LOCKED-1',
            'donation_type' => 'in_kind',
            'donation_date' => '2026-08-14',
            'status' => 'received',
            'currency' => 'USD',
            'created_by' => $manager->id,
            'received_by' => $manager->id,
            'received_at' => now(),
        ]);

        $this->actingAs($manager)->get(route('donations.edit', $donation))->assertForbidden();
    }

    public function test_financial_donation_can_be_received_without_inventory_items(): void
    {
        [$manager, $organization, $warehouse, $inventory] = $this->fixtures();

        $this->actingAs($manager)->post(route('donations.store'), [
            'organization_id' => $organization->id,
            'donation_number' => 'DON-CASH-1',
            'donation_type' => 'financial',
            'donation_date' => '2026-08-14',
            'estimated_value' => '1000.00',
            'currency' => 'USD',
            'notes' => 'دعم مالي',
        ])->assertRedirect();

        $donation = Donation::where('donation_number', 'DON-CASH-1')->firstOrFail();
        $this->actingAs($manager)->post(route('donations.receive', $donation))->assertRedirect();

        $this->assertSame('received', $donation->fresh()->status);
        $this->assertSame(10, $inventory->fresh()->quantity);
        $this->assertDatabaseCount('donation_items', 0);
    }

    public function test_voucher_organization_financial_donation_links_warehouse_sponsor_on_receive(): void
    {
        [$manager, , $warehouse] = $this->fixtures();
        $voucherOrganization = Organization::create([
            'name_ar' => 'جهة داعمة بالكبونات',
            'type' => 'supporter',
            'support_type' => 'vouchers',
            'is_active' => true,
            'created_by' => $manager->id,
        ]);

        $this->actingAs($manager)->post(route('donations.store'), [
            'organization_id' => $voucherOrganization->id,
            'warehouse_id' => $warehouse->id,
            'donation_number' => 'DON-VOUCHER-1',
            'donation_type' => 'financial',
            'donation_date' => '2026-08-14',
            'estimated_value' => '500.00',
            'currency' => 'USD',
            'notes' => 'دعم بكبونات',
        ])->assertRedirect();

        $donation = Donation::where('donation_number', 'DON-VOUCHER-1')->firstOrFail();
        $this->assertSame($warehouse->id, $donation->warehouse_id);

        $this->assertNull($warehouse->fresh()->sponsor_organization_id);

        $this->actingAs($manager)->post(route('donations.receive', $donation))->assertRedirect();

        $this->assertSame($voucherOrganization->id, $warehouse->fresh()->sponsor_organization_id);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'warehouse.sponsor_linked',
            'subject_id' => $warehouse->id,
        ]);

        $this->actingAs($manager)
            ->get(route('warehouses.show', $warehouse))
            ->assertOk()
            ->assertSee('جهة داعمة بالكبونات');
    }

    public function test_plain_financial_organization_donation_does_not_keep_warehouse_or_link_sponsor(): void
    {
        [$manager, $organization, $warehouse] = $this->fixtures();

        $this->actingAs($manager)->post(route('donations.store'), [
            'organization_id' => $organization->id,
            'warehouse_id' => $warehouse->id,
            'donation_number' => 'DON-CASH-2',
            'donation_type' => 'financial',
            'donation_date' => '2026-08-14',
            'estimated_value' => '750.00',
            'currency' => 'USD',
        ])->assertRedirect();

        $donation = Donation::where('donation_number', 'DON-CASH-2')->firstOrFail();
        $this->assertNull($donation->warehouse_id);

        $this->actingAs($manager)->post(route('donations.receive', $donation))->assertRedirect();

        $this->assertNull($warehouse->fresh()->sponsor_organization_id);
    }

    public function test_donation_item_must_belong_to_selected_warehouse(): void
    {
        [$manager, $organization, $warehouse, $inventory] = $this->fixtures();
        $otherWarehouse = Warehouse::create(['warehouse_name' => 'مخزن آخر']);

        $this->actingAs($manager)->post(route('donations.store'), [
            'organization_id' => $organization->id,
            'warehouse_id' => $otherWarehouse->id,
            'donation_number' => 'DON-WRONG-WAREHOUSE',
            'donation_type' => 'in_kind',
            'donation_date' => '2026-08-14',
            'currency' => 'USD',
            'items' => [[
                'inventory_id' => $inventory->id,
                'quantity' => 4,
            ]],
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseMissing('donations', ['donation_number' => 'DON-WRONG-WAREHOUSE']);
        $this->assertSame(10, $inventory->fresh()->quantity);
    }

    public function test_distributor_cannot_access_donations(): void
    {
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($distributor)->get(route('donations.index'))->assertForbidden();
    }

    private function fixtures(): array
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $organization = Organization::create([
            'name_ar' => 'جهة مانحة تجريبية',
            'type' => 'donor',
            'is_active' => true,
            'created_by' => $manager->id,
        ]);
        $warehouse = Warehouse::create([
            'warehouse_name' => 'المخزن الرئيسي',
            'location' => 'غزة',
        ]);
        $inventory = Inventory::create([
            'item_name' => 'أرز',
            'quantity' => 10,
            'warehouse_id' => $warehouse->id,
        ]);

        return [$manager, $organization, $warehouse, $inventory];
    }
}

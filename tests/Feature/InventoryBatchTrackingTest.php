<?php

namespace Tests\Feature;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryBatchTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_distribution_consumes_earliest_expiring_batch_first(): void
    {
        [$user, $family, $inventory] = $this->fixtures();
        $later = $this->batch($inventory, 'LATE-1', 5, '2027-12-31');
        $earlier = $this->batch($inventory, 'EARLY-1', 5, '2026-09-01');

        $this->actingAs($user)->post(route('distributions.store'), [
            'family_id' => $family->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 7,
            'distribution_date' => '2026-08-14',
        ])->assertRedirect(route('distributions.index'));

        $distribution = Distribution::with('batchAllocations')->firstOrFail();
        $this->assertSame(0, $earlier->fresh()->quantity_remaining);
        $this->assertSame('depleted', $earlier->fresh()->status);
        $this->assertSame(3, $later->fresh()->quantity_remaining);
        $this->assertSame(3, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('distribution_batch_allocations', [
            'distribution_id' => $distribution->id,
            'inventory_batch_id' => $earlier->id,
            'quantity' => 5,
        ]);
        $this->assertDatabaseHas('distribution_batch_allocations', [
            'distribution_id' => $distribution->id,
            'inventory_batch_id' => $later->id,
            'quantity' => 2,
        ]);
    }

    public function test_cancelling_distribution_restores_the_same_batches(): void
    {
        [$user, $family, $inventory] = $this->fixtures();
        $later = $this->batch($inventory, 'LATE-2', 5, '2027-12-31');
        $earlier = $this->batch($inventory, 'EARLY-2', 5, '2026-09-01');

        $this->actingAs($user)->post(route('distributions.store'), [
            'family_id' => $family->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 7,
            'distribution_date' => '2026-08-14',
        ]);
        $distribution = Distribution::firstOrFail();

        $this->actingAs($user)
            ->delete(route('distributions.destroy', $distribution), ['cancellation_reason' => 'تصحيح عملية اختبارية'])
            ->assertRedirect(route('distributions.index'));

        $this->assertSame(5, $earlier->fresh()->quantity_remaining);
        $this->assertSame(5, $later->fresh()->quantity_remaining);
        $this->assertSame('active', $earlier->fresh()->status);
        $this->assertSame(10, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('distributions', [
            'id' => $distribution->id,
            'status' => 'cancelled',
            'cancellation_reason' => 'تصحيح عملية اختبارية',
        ]);
    }

    public function test_storekeeper_can_view_batch_list_and_details(): void
    {
        [$user, $family, $inventory] = $this->fixtures();
        $batch = $this->batch($inventory, 'VISIBLE-1', 10, '2027-01-01');

        $this->actingAs($user)->get(route('inventory-batches.index'))->assertOk()->assertSee('VISIBLE-1');
        $this->actingAs($user)->get(route('inventory-batches.show', $batch))->assertOk()->assertSee($inventory->item_name);
    }

    public function test_distributor_cannot_view_inventory_batches(): void
    {
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($distributor)->get(route('inventory-batches.index'))->assertForbidden();
    }

    public function test_monthly_distribution_limit_is_rechecked_inside_the_stock_transaction(): void
    {
        config(['aid.max_distributions_per_family_per_month' => 2]);
        [$user, $family, $inventory] = $this->fixtures();
        $batch = $this->batch($inventory, 'LIMIT-1', 10, '2027-01-01');

        foreach (['2026-08-01', '2026-08-02'] as $date) {
            $this->actingAs($user)->post(route('distributions.store'), [
                'family_id' => $family->id,
                'item_id' => $inventory->id,
                'quantity_distributed' => 1,
                'distribution_date' => $date,
            ])->assertRedirect(route('distributions.index'));
        }

        $this->actingAs($user)->post(route('distributions.store'), [
            'family_id' => $family->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 1,
            'distribution_date' => '2026-08-03',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('distributions', 2);
        $this->assertSame(8, $inventory->fresh()->quantity);
        $this->assertSame(8, $batch->fresh()->quantity_remaining);
    }

    public function test_user_with_custom_cancel_permission_cannot_cancel_another_users_distribution(): void
    {
        [$owner, $family, $inventory] = $this->fixtures();
        $batch = $this->batch($inventory, 'ACCESS-1', 10, '2027-01-01');
        $distribution = Distribution::create([
            'family_id' => $family->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 2,
            'distribution_date' => '2026-08-14',
            'user_id' => $owner->id,
        ]);
        $distribution->batchAllocations()->create([
            'inventory_batch_id' => $batch->id,
            'quantity' => 2,
        ]);
        $batch->update(['quantity_remaining' => 8]);
        $inventory->update(['quantity' => 8]);

        $limitedCanceller = User::factory()->create([
            'role' => 'Distributor',
            'permission_overrides' => ['distributions.cancel' => true],
        ]);

        $this->actingAs($limitedCanceller)
            ->delete(route('distributions.destroy', $distribution))
            ->assertForbidden();

        $this->assertDatabaseHas('distributions', ['id' => $distribution->id]);
        $this->assertSame(8, $inventory->fresh()->quantity);
        $this->assertSame(8, $batch->fresh()->quantity_remaining);
    }

    public function test_expired_batches_are_not_offered_or_consumed_for_distribution(): void
    {
        [$user, $family, $inventory] = $this->fixtures();
        $expired = $this->batch($inventory, 'EXPIRED-1', 5, today()->subDay()->toDateString());
        $valid = $this->batch($inventory, 'VALID-1', 5, today()->addMonth()->toDateString());

        $search = $this->actingAs($user)->getJson(route('distributions.search.items', ['q' => 'طرد']))
            ->assertOk()
            ->json();
        $this->assertSame(5, $search[0]['quantity']);

        $this->actingAs($user)->post(route('distributions.store'), [
            'family_id' => $family->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 3,
            'distribution_date' => today()->toDateString(),
        ])->assertRedirect(route('distributions.index'));

        $this->assertSame(5, $expired->fresh()->quantity_remaining);
        $this->assertSame(2, $valid->fresh()->quantity_remaining);
    }

    private function fixtures(): array
    {
        $user = User::factory()->create(['role' => 'Storekeeper']);
        $family = Family::create([
            'family_name' => 'عائلة اختبار الدفعات',
            'members_count' => 4,
        ]);
        $warehouse = Warehouse::create([
            'warehouse_name' => 'مخزن الدفعات',
        ]);
        $inventory = Inventory::create([
            'item_name' => 'طرد غذائي',
            'quantity' => 10,
            'warehouse_id' => $warehouse->id,
        ]);

        return [$user, $family, $inventory];
    }

    private function batch(Inventory $inventory, string $number, int $quantity, string $expiry): InventoryBatch
    {
        return InventoryBatch::create([
            'inventory_id' => $inventory->id,
            'batch_number' => $number,
            'quantity_received' => $quantity,
            'quantity_remaining' => $quantity,
            'expiry_date' => $expiry,
            'received_at' => '2026-08-14 08:00:00',
            'status' => 'active',
        ]);
    }
}

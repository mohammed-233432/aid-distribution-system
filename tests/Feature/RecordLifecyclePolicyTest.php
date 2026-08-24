<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\Organization;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordLifecyclePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_unused_family_is_deleted_but_family_with_history_is_archived_and_restorable(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $unused = Family::create(['family_name' => 'عائلة غير مستخدمة', 'members_count' => 2]);

        $this->actingAs($manager)->delete(route('families.destroy', $unused))->assertRedirect(route('families.index'));
        $this->assertDatabaseMissing('families', ['id' => $unused->id]);

        $family = Family::create(['family_name' => 'عائلة لها سجل', 'members_count' => 5]);
        Family::create(['family_name' => 'عائلة جديدة بلا سجل', 'members_count' => 3]);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن دورة الحياة']);
        $inventory = Inventory::create(['item_name' => 'طرد اختباري', 'quantity' => 0, 'warehouse_id' => $warehouse->id]);
        Distribution::create([
            'family_id' => $family->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 1,
            'distribution_date' => today(),
            'status' => 'cancelled',
            'cancellation_reason' => 'سجل سابق ملغي للاختبار',
            'user_id' => $manager->id,
        ]);

        $this->actingAs($manager)->get(route('families.index'))
            ->assertOk()
            ->assertSeeText('أرشفة')
            ->assertSeeText('حذف نهائي');

        $this->actingAs($manager)->delete(route('families.destroy', $family))->assertRedirect(route('families.index'));
        $this->assertSoftDeleted('families', ['id' => $family->id]);
        $this->assertDatabaseHas('distributions', ['family_id' => $family->id]);
        $this->actingAs($manager)->get(route('families.index', ['status' => 'archived']))
            ->assertOk()->assertSee('عائلة لها سجل')->assertSee('استعادة');
        $this->actingAs($manager)->get(route('families.show', $family->id))
            ->assertOk()->assertSee('عائلة مؤرشفة');

        $returnTo = route('families.index', ['status' => 'archived', 'search' => 'سجل', 'page' => 2], false);
        $this->actingAs($manager)->post(route('families.restore', $family->id), ['return_to' => $returnTo])
            ->assertRedirect(url($returnTo))
            ->assertSessionHas('success_actions');
        $this->assertNotSoftDeleted('families', ['id' => $family->id]);
    }

    public function test_received_donation_can_be_cancelled_only_while_its_batch_is_unused(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $organization = Organization::create(['name_ar' => 'جهة اختبار', 'type' => 'donor', 'is_active' => true]);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن التبرع']);
        $inventory = Inventory::create(['item_name' => 'أرز', 'quantity' => 0, 'warehouse_id' => $warehouse->id]);
        $donation = Donation::create([
            'organization_id' => $organization->id,
            'warehouse_id' => $warehouse->id,
            'donation_number' => 'DON-CANCEL-001',
            'donation_type' => 'in_kind',
            'donation_date' => today(),
            'status' => 'draft',
            'created_by' => $manager->id,
        ]);
        $donation->items()->create(['inventory_id' => $inventory->id, 'item_name' => 'أرز', 'quantity' => 10]);

        $this->actingAs($manager)->post(route('donations.receive', $donation))->assertRedirect();
        $this->assertSame(10, $inventory->fresh()->quantity);

        $this->actingAs($manager)->post(route('donations.cancel', $donation), [
            'cancellation_reason' => 'إدخال التبرع بالخطأ',
        ])->assertRedirect(route('donations.show', $donation));

        $this->assertSame(0, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('donations', [
            'id' => $donation->id,
            'status' => 'cancelled',
            'cancellation_reason' => 'إدخال التبرع بالخطأ',
        ]);
        $this->assertDatabaseHas('audit_logs', ['event' => 'donation.cancelled', 'subject_id' => $donation->id]);
        $this->actingAs($manager)->get(route('donations.show', $donation))
            ->assertOk()->assertSee('إدخال التبرع بالخطأ')->assertSee('تبرع ملغي');
    }

    public function test_unused_organization_and_campaign_are_deleted_permanently(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $organization = Organization::create(['name_ar' => 'جهة غير مستخدمة', 'type' => 'partner', 'is_active' => true]);
        $campaign = Campaign::create([
            'code' => 'CMP-UNUSED', 'name' => 'حملة غير مستخدمة',
            'start_date' => today(), 'end_date' => today()->addDay(),
            'status' => 'planned', 'currency' => 'USD',
        ]);

        $this->actingAs($manager)->delete(route('organizations.destroy', $organization))->assertRedirect();
        $this->actingAs($manager)->delete(route('campaigns.destroy', $campaign))->assertRedirect();

        $this->assertDatabaseMissing('organizations', ['id' => $organization->id]);
        $this->assertDatabaseMissing('campaigns', ['id' => $campaign->id]);
    }

    public function test_deactivated_user_can_be_reactivated_without_losing_history(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $user = User::factory()->create(['role' => 'Distributor', 'is_active' => true]);

        $this->actingAs($manager)->delete(route('users.destroy', $user))->assertRedirect();
        $this->assertFalse($user->fresh()->is_active);
        $this->actingAs($manager)->get(route('users.index', ['status' => 'inactive']))
            ->assertOk()->assertSee('إعادة التفعيل');

        $this->actingAs($manager)->post(route('users.restore', $user))->assertRedirect();
        $this->assertTrue($user->fresh()->is_active);
        $this->assertDatabaseHas('audit_logs', ['event' => 'user.reactivated', 'subject_id' => $user->id]);
    }
}

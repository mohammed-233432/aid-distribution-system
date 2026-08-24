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

class CampaignManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_campaign_and_link_multiple_funders(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $first = $this->organization($manager, 'مؤسسة الأمل');
        $second = $this->organization($manager, 'الشريك الإنساني');

        $response = $this->actingAs($manager)->post(route('campaigns.store'), [
            'name' => 'حملة الشتاء 2026',
            'start_date' => '2026-10-01',
            'end_date' => '2027-02-28',
            'status' => 'planned',
            'target_families' => 500,
            'budget' => '75000.00',
            'currency' => 'USD',
            'location' => 'شمال غزة',
            'manager_id' => $manager->id,
            'organization_ids' => [$first->id, $second->id],
            'description' => 'توفير مستلزمات الشتاء للعائلات.',
        ]);

        $campaign = Campaign::with('organizations')->firstOrFail();

        $response->assertRedirect(route('campaigns.show', $campaign));
        $this->assertStringStartsWith('CMP-2026-', $campaign->code);
        $this->assertCount(2, $campaign->organizations);
        $this->assertDatabaseHas('campaign_organization', [
            'campaign_id' => $campaign->id,
            'organization_id' => $first->id,
            'role' => 'funder',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'campaign.created',
            'subject_id' => $campaign->id,
        ]);
        $this->actingAs($manager)->get(route('campaigns.index'))->assertOk()->assertSee('حملة الشتاء 2026');
        $this->actingAs($manager)->get(route('campaigns.show', $campaign))->assertOk()->assertSee('مؤسسة الأمل');
        $this->actingAs($manager)->get(route('campaigns.create'))->assertOk()->assertSee('إنشاء حملة جديدة');
    }

    public function test_storekeeper_can_view_campaigns_but_only_manager_can_manage_them(): void
    {
        $storekeeper = User::factory()->create(['role' => 'Storekeeper']);
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($storekeeper)->get(route('campaigns.index'))->assertOk();
        $this->actingAs($storekeeper)->get(route('campaigns.create'))->assertForbidden();
        $this->actingAs($distributor)->get(route('campaigns.index'))->assertForbidden();
    }

    public function test_donation_and_distribution_can_be_tracked_under_active_campaign(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $organization = $this->organization($manager, 'الجهة المانحة');
        $campaign = Campaign::create([
            'code' => 'CMP-ACTIVE-1',
            'name' => 'حملة الغذاء',
            'start_date' => '2026-08-01',
            'end_date' => '2026-12-31',
            'status' => 'active',
            'target_families' => 10,
            'currency' => 'USD',
            'created_by' => $manager->id,
        ]);
        $campaign->organizations()->attach($organization, ['role' => 'funder']);

        $this->actingAs($manager)->post(route('donations.store'), [
            'organization_id' => $organization->id,
            'campaign_id' => $campaign->id,
            'donation_number' => 'DON-CAMPAIGN-1',
            'donation_type' => 'financial',
            'donation_date' => '2026-08-14',
            'estimated_value' => '1200.00',
            'currency' => 'USD',
        ])->assertRedirect();

        $family = Family::create(['family_name' => 'عائلة الاختبار', 'members_count' => 5]);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن الحملة']);
        $inventory = Inventory::create(['item_name' => 'طرد غذائي', 'quantity' => 20, 'warehouse_id' => $warehouse->id]);

        $this->actingAs($manager)->post(route('distributions.store'), [
            'family_id' => $family->id,
            'campaign_id' => $campaign->id,
            'item_id' => $inventory->id,
            'quantity_distributed' => 3,
            'distribution_date' => '2026-08-14',
        ])->assertRedirect(route('distributions.index'));

        $this->assertDatabaseHas('donations', ['donation_number' => 'DON-CAMPAIGN-1', 'campaign_id' => $campaign->id]);
        $this->assertDatabaseHas('distributions', ['campaign_id' => $campaign->id, 'quantity_distributed' => 3]);
        $this->assertSame($campaign->id, Distribution::firstOrFail()->campaign_id);
        $this->actingAs($manager)
            ->get(route('campaigns.show', $campaign))
            ->assertOk()
            ->assertSee('DON-CAMPAIGN-1')
            ->assertSee('عائلة الاختبار');
    }

    public function test_manager_can_archive_and_restore_campaign_without_losing_links(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $campaign = Campaign::create([
            'code' => 'CMP-ARCHIVE-1',
            'name' => 'حملة قابلة للأرشفة',
            'start_date' => '2026-08-01',
            'end_date' => '2026-09-01',
            'status' => 'completed',
            'currency' => 'USD',
            'created_by' => $manager->id,
        ]);
        $organization = $this->organization($manager, 'جهة مرتبطة بالحملة');
        $donation = Donation::create([
            'organization_id' => $organization->id,
            'campaign_id' => $campaign->id,
            'donation_number' => 'DON-ARCHIVE-CAMPAIGN',
            'donation_type' => 'financial',
            'donation_date' => '2026-08-10',
            'status' => 'draft',
            'created_by' => $manager->id,
        ]);
        $donation->delete();

        $this->actingAs($manager)->get(route('campaigns.index'))
            ->assertOk()
            ->assertSeeText('أرشفة')
            ->assertDontSeeText('حذف نهائي');

        $this->actingAs($manager)->delete(route('campaigns.destroy', $campaign))->assertRedirect(route('campaigns.index'));
        $this->assertSoftDeleted($campaign);

        $this->actingAs($manager)->post(route('campaigns.restore', $campaign->id))
            ->assertRedirect(route('campaigns.index', ['status' => 'archived']))
            ->assertSessionHas('success_actions');
        $this->assertNotSoftDeleted($campaign->fresh());
    }

    private function organization(User $user, string $name): Organization
    {
        return Organization::create([
            'name_ar' => $name,
            'type' => 'donor',
            'is_active' => true,
            'created_by' => $user->id,
        ]);
    }
}

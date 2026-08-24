<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_an_organization_with_primary_contact(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);

        $response = $this->actingAs($manager)->post(route('organizations.store'), [
            'name_ar' => 'مؤسسة العون الدولية',
            'name_en' => 'International Aid Foundation',
            'type' => 'donor',
            'support_type' => 'financial',
            'registration_number' => 'ORG-2026-001',
            'country' => 'فلسطين',
            'phone' => '+970000000000',
            'email' => 'info@example.org',
            'website' => 'https://example.org',
            'address' => 'غزة',
            'notes' => 'جهة مانحة رئيسية',
            'is_active' => '1',
            'contact_name' => 'أحمد محمد',
            'contact_job_title' => 'مسؤول البرامج',
            'contact_phone' => '+970111111111',
            'contact_email' => 'ahmad@example.org',
            'contact_notes' => 'التواصل عبر البريد',
        ]);

        $organization = Organization::firstOrFail();

        $response->assertRedirect(route('organizations.show', $organization));
        $this->assertDatabaseHas('organizations', [
            'name_ar' => 'مؤسسة العون الدولية',
            'type' => 'donor',
            'created_by' => $manager->id,
        ]);
        $this->assertDatabaseHas('organization_contacts', [
            'organization_id' => $organization->id,
            'name' => 'أحمد محمد',
            'is_primary' => true,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'organization.created',
            'subject_id' => $organization->id,
        ]);
        $this->actingAs($manager)
            ->get(route('organizations.show', $organization))
            ->assertOk()
            ->assertSee('مؤسسة العون الدولية');
        $this->actingAs($manager)
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertSee('مؤسسة العون الدولية');
    }

    public function test_storekeeper_can_view_organizations_but_cannot_manage_them(): void
    {
        $storekeeper = User::factory()->create(['role' => 'Storekeeper']);

        $this->actingAs($storekeeper)->get(route('organizations.index'))->assertOk();
        $this->actingAs($storekeeper)->get(route('organizations.create'))->assertForbidden();
    }

    public function test_distributor_cannot_view_organizations(): void
    {
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($distributor)->get(route('organizations.index'))->assertForbidden();
    }

    public function test_manager_can_archive_and_restore_an_organization(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $organization = Organization::create([
            'name_ar' => 'جهة تجريبية',
            'type' => 'partner',
            'is_active' => true,
            'created_by' => $manager->id,
        ]);
        $campaign = Campaign::create([
            'code' => 'CMP-ORG-ARCHIVE',
            'name' => 'حملة مرتبطة بالجهة',
            'start_date' => '2026-08-01',
            'end_date' => '2026-09-01',
            'status' => 'planned',
            'currency' => 'USD',
            'created_by' => $manager->id,
        ]);
        $campaign->organizations()->attach($organization->id);

        $this->actingAs($manager)->get(route('organizations.index'))
            ->assertOk()
            ->assertSeeText('أرشفة')
            ->assertDontSeeText('حذف نهائي');

        $this->actingAs($manager)
            ->delete(route('organizations.destroy', $organization))
            ->assertRedirect(route('organizations.index'));
        $this->assertSoftDeleted($organization);

        $this->actingAs($manager)
            ->post(route('organizations.restore', $organization->id))
            ->assertRedirect(route('organizations.index', ['status' => 'archived']))
            ->assertSessionHas('success_actions');
        $this->assertNotSoftDeleted($organization->fresh());
    }
}

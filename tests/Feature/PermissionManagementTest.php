<?php

namespace Tests\Feature;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_templates_expose_only_the_expected_capabilities(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $storekeeper = User::factory()->create(['role' => 'Storekeeper']);
        $distributor = User::factory()->create(['role' => 'Distributor']);

        $this->assertTrue($manager->hasPermission('users.permissions'));
        $this->assertTrue($manager->hasPermission('backups.restore'));
        $this->assertTrue($manager->hasPermission('stock_counts.approve'));
        $this->assertTrue($storekeeper->hasPermission('inventories.update'));
        $this->assertFalse($storekeeper->hasPermission('users.view'));
        $this->assertFalse($storekeeper->hasPermission('backups.view'));
        $this->assertFalse($storekeeper->hasPermission('stock_counts.approve'));
        $this->assertTrue($distributor->hasPermission('distributions.create'));
        $this->assertFalse($distributor->hasPermission('distributions.view_all'));
        $this->assertFalse($distributor->hasPermission('reports.view'));
    }

    public function test_custom_permission_grants_one_user_access_without_granting_mutation(): void
    {
        $user = User::factory()->create([
            'role' => 'Storekeeper',
            'permission_overrides' => ['users.view' => true],
        ]);

        $this->actingAs($user)->get(route('users.index'))->assertOk();
        $this->actingAs($user)->get(route('users.create'))->assertForbidden();
    }

    public function test_user_creator_cannot_escalate_a_new_account_without_permission_management_access(): void
    {
        $creator = User::factory()->create([
            'role' => 'Storekeeper',
            'permission_overrides' => ['users.create' => true],
        ]);

        $this->actingAs($creator)->post(route('users.store'), [
            'name' => 'Restricted Creator Target',
            'email' => 'restricted-target@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'role' => 'Manager',
            'is_active' => '0',
            'permission_mode' => 'custom',
            'permissions' => ['users.permissions', 'users.deactivate'],
        ])->assertRedirect(route('users.index'));

        $created = User::where('email', 'restricted-target@example.com')->firstOrFail();
        $this->assertSame('Distributor', $created->role);
        $this->assertTrue($created->is_active);
        $this->assertNull($created->permission_overrides);
        $this->assertFalse($created->hasPermission('users.permissions'));
    }

    public function test_manager_can_save_custom_permissions_and_the_routes_apply_them(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $target = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($manager)->put(route('users.permissions.update', $target), [
            'role' => 'Distributor',
            'is_active' => '1',
            'permission_mode' => 'custom',
            'permissions' => ['dashboard.view', 'reports.view'],
        ])->assertRedirect(route('users.index'));

        $target->refresh();
        $this->assertTrue($target->usesCustomPermissions());
        $this->assertTrue($target->hasPermission('reports.view'));
        $this->assertFalse($target->hasPermission('reports.export'));
        $this->assertFalse($target->hasPermission('distributions.create'));
        $this->actingAs($target)->get(route('reports.index'))->assertOk();
        $this->actingAs($target)->get(route('reports.distributions.csv'))->assertForbidden();
    }

    public function test_permissions_page_is_detailed_and_read_only_for_the_current_account(): void
    {
        $manager = User::factory()->create(['name' => 'مدير الاختبار', 'role' => 'Manager']);

        $this->actingAs($manager)->get(route('users.permissions', $manager))
            ->assertOk()
            ->assertSee('إدارة الوصول')
            ->assertSee('حماية الحساب الحالي')
            ->assertSee('عرض توزيعات الجميع')
            ->assertDontSee('حفظ الصلاحيات');
    }

    public function test_user_listing_is_limited_to_eight_accounts_per_page(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        User::factory()->count(10)->create();

        $this->actingAs($manager)->get(route('users.index'))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->perPage() === 8 && $users->count() === 8);
    }

    public function test_system_refuses_to_remove_the_last_full_administrator(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $operator = User::factory()->create([
            'role' => 'Storekeeper',
            'permission_overrides' => ['users.deactivate' => true],
        ]);

        $this->actingAs($operator)->delete(route('users.destroy', $manager))
            ->assertSessionHasErrors('role');

        $this->assertTrue($manager->fresh()->is_active);
    }

    public function test_inactive_accounts_cannot_login_or_continue_an_existing_session(): void
    {
        $inactive = User::factory()->create([
            'email' => 'inactive@example.com',
            'role' => 'Distributor',
            'is_active' => false,
        ]);

        $this->post('/login', ['email' => $inactive->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($inactive)->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_distributor_sees_only_own_distributions_and_cannot_open_another_receipt(): void
    {
        $distributor = User::factory()->create(['role' => 'Distributor']);
        $manager = User::factory()->create(['role' => 'Manager']);
        $warehouse = Warehouse::create(['warehouse_name' => 'مخزن الاختبار', 'location' => 'غزة']);
        $item = Inventory::create(['item_name' => 'طرد غذائي', 'quantity' => 50, 'warehouse_id' => $warehouse->id]);
        $ownFamily = Family::create(['family_name' => 'عائلة الموزع', 'members_count' => 4, 'qr_code' => 'OWN-FAM']);
        $otherFamily = Family::create(['family_name' => 'عائلة مستخدم آخر', 'members_count' => 5, 'qr_code' => 'OTHER-FAM']);
        Distribution::create([
            'family_id' => $ownFamily->id,
            'item_id' => $item->id,
            'quantity_distributed' => 2,
            'distribution_date' => today(),
            'user_id' => $distributor->id,
        ]);
        $otherDistribution = Distribution::create([
            'family_id' => $otherFamily->id,
            'item_id' => $item->id,
            'quantity_distributed' => 3,
            'distribution_date' => today(),
            'user_id' => $manager->id,
        ]);

        $this->actingAs($distributor)->get(route('distributions.index'))
            ->assertOk()
            ->assertSee('عائلة الموزع')
            ->assertDontSee('عائلة مستخدم آخر');
        $this->actingAs($distributor)->get(route('distributions.receipt', $otherDistribution))->assertForbidden();
    }
}

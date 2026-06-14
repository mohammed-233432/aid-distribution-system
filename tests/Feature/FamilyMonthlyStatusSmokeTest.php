<?php

namespace Tests\Feature;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyMonthlyStatusSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_families_index_and_show_render_monthly_status(): void
    {
        $user = User::create(['name' => 'T', 'email' => 't@t.com', 'password' => bcrypt('x'), 'role' => 'Distributor']);
        $warehouse = Warehouse::create(['warehouse_name' => 'W1']);
        $item = Inventory::create(['item_name' => 'Rice', 'warehouse_id' => $warehouse->id, 'quantity' => 100]);

        $received = Family::create(['family_name' => 'AlphaThisMonth', 'members_count' => 4]);
        Family::create(['family_name' => 'BetaNever', 'members_count' => 3]);
        $old = Family::create(['family_name' => 'GammaOldOnly', 'members_count' => 5]);

        Distribution::create(['family_id' => $received->id, 'item_id' => $item->id, 'quantity_distributed' => 1, 'distribution_date' => now(), 'user_id' => $user->id]);
        Distribution::create(['family_id' => $old->id, 'item_id' => $item->id, 'quantity_distributed' => 1, 'distribution_date' => now()->subMonths(2), 'user_id' => $user->id]);

        $index = $this->actingAs($user)->get('/families');
        $index->assertOk();
        $index->assertSee('حالة هذا الشهر', false);
        $index->assertSee('استلم هذا الشهر', false);
        $index->assertSee('لم يستلم', false);
        $index->assertSee('تسجيل استلام', false);
        $index->assertSee('آخر استلام', false);

        $show = $this->actingAs($user)->get('/families/'.$received->id);
        $show->assertOk();
        $show->assertSee('استلم هذا الشهر', false);
        $show->assertSee('آخر استلام', false);

        $showOld = $this->actingAs($user)->get('/families/'.$old->id);
        $showOld->assertOk();
        $showOld->assertSee('لم يستلم هذا الشهر', false);
    }
}

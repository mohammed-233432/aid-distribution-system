<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_distributor_cannot_open_stock_activity(): void
    {
        $user = User::factory()->create(['role' => 'Distributor']);

        $this->actingAs($user)->get('/activity')->assertForbidden();
    }

    public function test_storekeeper_can_open_stock_activity(): void
    {
        $user = User::factory()->create(['role' => 'Storekeeper']);

        $this->actingAs($user)->get('/activity')->assertOk();
    }
}

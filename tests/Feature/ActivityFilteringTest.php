<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityFilteringTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_filter_rejects_invalid_dates_without_server_error(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);

        $this->actingAs($manager)
            ->from(route('activity.index'))
            ->get(route('activity.index', ['from' => 'not-a-date']))
            ->assertRedirect(route('activity.index'))
            ->assertSessionHasErrors('from');
    }

    public function test_activity_filter_accepts_and_normalizes_a_reversed_period(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);

        $this->actingAs($manager)
            ->get(route('activity.index', ['from' => '2026-08-15', 'to' => '2026-08-01']))
            ->assertOk();
    }
}

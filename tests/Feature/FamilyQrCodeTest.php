<?php

namespace Tests\Feature;

use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyQrCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_user_can_render_a_family_qr_card(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $family = Family::create([
            'family_name' => 'عائلة بطاقة الاختبار',
            'members_count' => 5,
            'qr_code' => 'FAM-QR-001',
        ]);

        $this->actingAs($manager)
            ->get(route('families.qr', $family))
            ->assertOk()
            ->assertSee('FAM-QR-001')
            ->assertSee('<svg', false);
    }
}

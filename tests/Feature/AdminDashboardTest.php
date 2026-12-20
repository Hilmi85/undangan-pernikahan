<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\User;
use App\Models\WeddingEvent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_dashboard_lists_recent_invitation_details(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invitation = Invitation::factory()->create([
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
            'slug' => 'siti-andi',
            'status' => Invitation::STATUS_PUBLISHED,
        ]);
        WeddingEvent::factory()->for($invitation)->create(['event_type' => 'akad']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSeeText('Siti & Andi')
            ->assertSeeText('/siti-andi')
            ->assertSeeText('Terbit')
            ->assertSeeText('1')
            ->assertSee(route('admin.invitations.edit', $invitation));
    }
}

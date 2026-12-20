<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_regular_user_is_forbidden_from_admin_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_sign_in_and_open_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'is_admin' => true,
        ]);

        $loginResponse = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));

        $dashboardResponse = $this->get(route('admin.dashboard'));

        $dashboardResponse->assertOk()
            ->assertSeeText('Ringkasan')
            ->assertSeeText('Total undangan')
            ->assertSeeText('Terbit')
            ->assertSeeText('Draft')
            ->assertSeeText('Belum ada undangan')
            ->assertSee('aria-current="page"', false)
            ->assertSee('button button-danger admin-logout-button', false)
            ->assertSee(route('admin.invitations.create'))
            ->assertSee(route('admin.invitations.index'))
            ->assertSee(route('admin.themes.index'));
    }

    public function test_admin_login_is_rate_limited_after_five_attempts(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from(route('admin.login'))
                ->post(route('admin.login.store'), [
                    'email' => 'unknown@example.test',
                    'password' => 'invalid-password',
                ])->assertRedirect(route('admin.login'));
        }

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'unknown@example.test',
                'password' => 'invalid-password',
            ])->assertTooManyRequests();
    }

    public function test_regular_account_is_logged_out_after_successful_password_check(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.test',
            'is_admin' => false,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_logout_invalidates_the_authenticated_session(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}

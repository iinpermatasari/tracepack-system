<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_password_visibility_control_and_traceability_flow(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke TracePack')
            ->assertSee('Alur traceability')
            ->assertSee('Produksi')
            ->assertSee('Packing')
            ->assertSee('id="password"', false)
            ->assertSee('type="password"', false)
            ->assertSee('id="toggle-password"', false)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('aria-controls="password"', false)
            ->assertSee('autocomplete="current-password"', false);
    }

    #[DataProvider('roleDashboardRoutes')]
    public function test_login_redirects_to_the_dashboard_for_the_users_role(string $role, string $dashboardRoute): void
    {
        $user = $this->createUser($role);

        $this->post(route('login.post'), [
            'username' => $user->username,
            'password' => 'password123',
        ])->assertRedirect(route($dashboardRoute));

        $this->assertAuthenticatedAs($user);

        $this->get(route($dashboardRoute))
            ->assertOk()
            ->assertSee('href="'.route($dashboardRoute).'"', false)
            ->assertSee('aria-label="Toggle navigation"', false);
    }

    public static function roleDashboardRoutes(): array
    {
        return [
            'operator 1' => ['operator_1', 'operator1.dashboard'],
            'operator 2' => ['operator_2', 'operator2.dashboard'],
            'supervisor' => ['supervisor', 'supervisor.dashboard'],
        ];
    }

    public function test_login_with_invalid_credentials_returns_an_error(): void
    {
        $user = $this->createUser('operator_1');

        $this->from(route('login'))
            ->post(route('login.post'), [
                'username' => $user->username,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts_in_one_minute(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.post'), [
                'username' => 'missing-user',
                'password' => 'incorrect-password',
            ])->assertSessionHasErrors('username');
        }

        $this->post(route('login.post'), [
            'username' => 'missing-user',
            'password' => 'incorrect-password',
        ])->assertStatus(429);
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $this->actingAs($this->createUser('operator_1'))
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    private function createUser(string $role): User
    {
        return User::unguarded(fn (): User => User::create([
            'name' => 'User '.$role,
            'username' => 'auth-'.$role,
            'email' => 'auth-'.$role.'@example.com',
            'password' => 'password123',
            'role' => $role,
        ]));
    }
}

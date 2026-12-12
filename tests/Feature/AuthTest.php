<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Portal SMK N 1 Surakarta');
    }

    public function test_users_redirect_to_their_role_dashboard_after_login(): void
    {
        $cases = [
            ['role' => Role::Admin, 'username' => 'admin_uji', 'redirect' => '/admin'],
            ['role' => Role::Guru, 'username' => '99990001', 'redirect' => '/guru'],
            ['role' => Role::Siswa, 'username' => '20260001', 'redirect' => '/siswa'],
        ];

        foreach ($cases as $case) {
            $user = User::factory()->create([
                'username' => $case['username'],
                'password' => Hash::make('Rahasia123'),
                'role' => $case['role'],
                'is_active' => true,
            ]);

            $response = $this->post('/login', [
                'username' => $user->username,
                'password' => 'Rahasia123',
            ]);

            $response->assertRedirect($case['redirect']);
            $this->assertAuthenticatedAs($user);

            $this->post('/logout')->assertRedirect('/');
            $this->assertGuest();
        }
    }

    public function test_invalid_credentials_return_generic_error(): void
    {
        User::factory()->create([
            'username' => 'admin_uji',
            'password' => Hash::make('Rahasia123'),
            'role' => Role::Admin,
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'admin_uji',
            'password' => 'SalahTotal123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_inactive_account_cannot_login(): void
    {
        User::factory()->nonaktif()->create([
            'username' => 'nonaktif1',
            'password' => Hash::make('Rahasia123'),
            'role' => Role::Siswa,
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'nonaktif1',
            'password' => 'Rahasia123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'username' => 'uji_throttle',
            'password' => Hash::make('Rahasia123'),
            'role' => Role::Guru,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => 'uji_throttle',
                'password' => 'Salah123',
            ]);
        }

        $response = $this->post('/login', [
            'username' => 'uji_throttle',
            'password' => 'Rahasia123',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('username'));
        $this->assertGuest();
    }
}

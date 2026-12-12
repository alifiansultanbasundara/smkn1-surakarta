<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboards(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/guru')->assertRedirect('/login');
        $this->get('/siswa')->assertRedirect('/login');
    }

    public function test_role_access_matrix_is_enforced(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $guru = User::factory()->create(['role' => Role::Guru]);
        $siswa = User::factory()->create(['role' => Role::Siswa]);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/guru')->assertForbidden();
        $this->actingAs($admin)->get('/siswa')->assertForbidden();

        $this->actingAs($guru)->get('/guru')->assertOk();
        $this->actingAs($guru)->get('/admin')->assertForbidden();
        $this->actingAs($guru)->get('/siswa')->assertForbidden();

        $this->actingAs($siswa)->get('/siswa')->assertOk();
        $this->actingAs($siswa)->get('/admin')->assertForbidden();
        $this->actingAs($siswa)->get('/guru')->assertForbidden();
    }
}

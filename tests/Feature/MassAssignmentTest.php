<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\StatusSiswa;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MassAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_sensitive_user_attributes_cannot_be_mass_assigned(): void
    {
        $user = new User([
            'username' => 'uji_mass',
            'name' => 'Uji Mass',
            'password' => 'Rahasia123',
            'role' => Role::Admin->value,
            'is_active' => false,
        ]);

        $this->assertNull($user->role);
        $this->assertNull($user->is_active);
    }

    public function test_updating_siswa_ignores_injected_role_and_user_id(): void
    {
        $this->seed();
        $admin = User::query()->where('role', Role::Admin)->firstOrFail();
        $siswa = Siswa::query()->firstOrFail();
        $originalUserId = $siswa->user_id;

        $this->actingAs($admin)
            ->put(route('admin.siswa.update', $siswa), [
                'nis' => $siswa->nis,
                'nama_lengkap' => $siswa->nama_lengkap,
                'jenis_kelamin' => $siswa->jenis_kelamin,
                'tahun_masuk' => $siswa->tahun_masuk,
                'status' => StatusSiswa::Aktif->value,
                'role' => 'admin',
                'user_id' => $admin->id,
            ])
            ->assertRedirect(route('admin.siswa.show', $siswa));

        $siswa->refresh();
        $this->assertSame($originalUserId, $siswa->user_id);
        $this->assertSame(Role::Siswa, $siswa->user->role);
    }
}

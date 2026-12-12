<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Enums\StatusSiswa;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        $nis = (string) fake()->unique()->numberBetween(20260001, 20269999);
        $nama = 'Siswa Contoh '.fake()->unique()->numberBetween(100, 9999);

        return [
            'user_id' => User::factory()->state([
                'username' => $nis,
                'name' => $nama,
                'email' => null,
                'role' => Role::Siswa,
            ]),
            'nis' => $nis,
            'nisn' => (string) fake()->unique()->numberBetween(1000000000, 9999999999),
            'nama_lengkap' => $nama,
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => fake()->dateTimeBetween('-18 years', '-15 years')->format('Y-m-d'),
            'alamat' => 'Jl. Contoh No. '.fake()->numberBetween(1, 99).', Surakarta',
            'no_hp' => '0812'.fake()->numerify('########'),
            'nama_wali' => 'Wali Contoh '.fake()->lastName(),
            'tahun_masuk' => 2026,
            'status' => StatusSiswa::Aktif,
        ];
    }
}

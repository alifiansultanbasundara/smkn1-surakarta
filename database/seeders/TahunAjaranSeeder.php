<?php

namespace Database\Seeders;

use App\Enums\Semester;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjaran::query()->updateOrCreate(
            ['nama' => '2026/2027', 'semester' => Semester::Ganjil],
            [
                'tanggal_mulai' => '2026-07-13',
                'tanggal_selesai' => '2026-12-18',
                'is_active' => true,
            ]
        );
    }
}

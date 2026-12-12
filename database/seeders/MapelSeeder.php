<?php

namespace Database\Seeders;

use App\Enums\KelompokMapel;
use App\Models\Jurusan;
use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MapelSeeder extends Seeder
{
    public function run(): void
    {
        $jurusan = Jurusan::query()->pluck('id', 'kode');

        $daftar = [
            ['kode' => 'MTK', 'nama' => 'Matematika', 'kelompok' => KelompokMapel::Umum, 'jurusan' => null],
            ['kode' => 'BIND', 'nama' => 'Bahasa Indonesia', 'kelompok' => KelompokMapel::Umum, 'jurusan' => null],
            ['kode' => 'BING', 'nama' => 'Bahasa Inggris', 'kelompok' => KelompokMapel::Umum, 'jurusan' => null],
            ['kode' => 'PKN', 'nama' => 'Pendidikan Pancasila', 'kelompok' => KelompokMapel::Umum, 'jurusan' => null],
            ['kode' => 'INF', 'nama' => 'Informatika', 'kelompok' => KelompokMapel::Umum, 'jurusan' => null],
            ['kode' => 'SEJ', 'nama' => 'Sejarah', 'kelompok' => KelompokMapel::Umum, 'jurusan' => null],
            ['kode' => 'AKL-DAS', 'nama' => 'Dasar-Dasar Akuntansi', 'kelompok' => KelompokMapel::Kejuruan, 'jurusan' => 'AKL'],
            ['kode' => 'MPLB-ADM', 'nama' => 'Administrasi Perkantoran', 'kelompok' => KelompokMapel::Kejuruan, 'jurusan' => 'MPLB'],
            ['kode' => 'PM-DIG', 'nama' => 'Bisnis Digital dan Pemasaran', 'kelompok' => KelompokMapel::Kejuruan, 'jurusan' => 'PM'],
            ['kode' => 'TJKT-JAR', 'nama' => 'Administrasi Sistem Jaringan', 'kelompok' => KelompokMapel::Kejuruan, 'jurusan' => 'TJKT'],
        ];

        foreach ($daftar as $item) {
            MataPelajaran::query()->updateOrCreate(
                ['kode' => $item['kode']],
                [
                    'nama' => $item['nama'],
                    'kelompok' => $item['kelompok'],
                    'jurusan_id' => $item['jurusan'] ? ($jurusan[$item['jurusan']] ?? null) : null,
                    'is_active' => true,
                ]
            );
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Services\StatistikService;
use Illuminate\Console\Command;

class SekolahStatistik extends Command
{
    protected $signature = 'sekolah:statistik';

    protected $description = 'Menampilkan ringkasan statistik SMK N 1 Surakarta di terminal.';

    public function handle(StatistikService $statistikService): int
    {
        $data = $statistikService->ringkasanSekolah();

        $this->info('=== Statistik Sekolah SMK N 1 Surakarta ===');
        $this->table(
            ['Metrik', 'Jumlah'],
            [
                ['Siswa Aktif (L / P)', "{$data['siswa_aktif']} ({$data['siswa_laki']} L / {$data['siswa_perempuan']} P)"],
                ['Guru Aktif (L / P)', "{$data['guru_aktif']} ({$data['guru_laki']} L / {$data['guru_perempuan']} P)"],
                ['Kelas', $data['kelas']],
                ['Kompetensi Keahlian (Terbit)', $data['jurusan']],
                ['Mitra Industri Aktif', $data['mitra']],
                ['Pendaftaran Ekskul Menunggu', $data['ekskul_menunggu']],
                ['Lowongan BKK Terbuka', $data['lowongan_buka']],
            ]
        );

        return self::SUCCESS;
    }
}

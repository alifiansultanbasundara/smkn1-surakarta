<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Catatan: Jurusan di bawah adalah contoh program keahlian SMK umum,
     * bukan klaim resmi kompetensi keahlian SMK N 1 Surakarta.
     */
    public function run(): void
    {
        $daftar = [
            [
                'kode' => 'AKL',
                'nama' => 'Akuntansi dan Keuangan Lembaga (Contoh)',
                'singkatan' => 'AKL',
                'deskripsi' => 'Program keahlian contoh yang mempelajari pembukuan, akuntansi perusahaan, perpajakan, dan aplikasi keuangan digital.',
                'is_published' => true,
            ],
            [
                'kode' => 'MPLB',
                'nama' => 'Manajemen Perkantoran dan Layanan Bisnis (Contoh)',
                'singkatan' => 'MPLB',
                'deskripsi' => 'Program keahlian contoh yang fokus pada administrasi perkantoran modern, kearsipan digital, dan komunikasi bisnis.',
                'is_published' => true,
            ],
            [
                'kode' => 'PM',
                'nama' => 'Pemasaran dan Bisnis Digital (Contoh)',
                'singkatan' => 'PM',
                'deskripsi' => 'Program keahlian contoh yang membekali siswa keterampilan pemasaran ritel, e-commerce, dan layanan pelanggan.',
                'is_published' => true,
            ],
            [
                'kode' => 'TJKT',
                'nama' => 'Teknik Jaringan Komputer dan Telekomunikasi (Contoh)',
                'singkatan' => 'TJKT',
                'deskripsi' => 'Program keahlian contoh di bidang administrasi jaringan komputer, server, keamanan dasar, dan layanan telekomunikasi.',
                'is_published' => true,
            ],
        ];

        foreach ($daftar as $item) {
            Jurusan::query()->updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Enums\TipePegawai;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Pegawai;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $ta = TahunAjaran::aktifSekarang();
        if (! $ta) {
            return;
        }

        $jurusanByKode = Jurusan::query()->pluck('id', 'kode');
        $guruIds = Pegawai::query()->where('tipe', TipePegawai::Guru)->orderBy('id')->pluck('id')->values();

        $daftar = [
            ['nama' => 'X AKL 1', 'kode' => 'AKL', 'tingkat' => 10, 'wali_idx' => 0],
            ['nama' => 'XI AKL 1', 'kode' => 'AKL', 'tingkat' => 11, 'wali_idx' => 3],
            ['nama' => 'X MPLB 1', 'kode' => 'MPLB', 'tingkat' => 10, 'wali_idx' => 4],
            ['nama' => 'X PM 1', 'kode' => 'PM', 'tingkat' => 10, 'wali_idx' => 5],
            ['nama' => 'X TJKT 1', 'kode' => 'TJKT', 'tingkat' => 10, 'wali_idx' => 6],
            ['nama' => 'XI TJKT 1', 'kode' => 'TJKT', 'tingkat' => 11, 'wali_idx' => 7],
        ];

        foreach ($daftar as $item) {
            $jurusanId = $jurusanByKode[$item['kode']] ?? null;
            if (! $jurusanId) {
                continue;
            }

            Kelas::query()->updateOrCreate(
                ['tahun_ajaran_id' => $ta->id, 'nama' => $item['nama']],
                [
                    'jurusan_id' => $jurusanId,
                    'tingkat' => $item['tingkat'],
                    'wali_kelas_id' => $guruIds[$item['wali_idx']] ?? null,
                ]
            );
        }
    }
}

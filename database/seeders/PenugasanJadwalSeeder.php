<?php

namespace Database\Seeders;

use App\Enums\HariSekolah;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PenugasanMengajar;
use Illuminate\Database\Seeder;

class PenugasanJadwalSeeder extends Seeder
{
    public function run(): void
    {
        $guruByNip = Pegawai::query()->pluck('id', 'nip');
        $kelasByNama = Kelas::query()->pluck('id', 'nama');
        $mapelByKode = MataPelajaran::query()->pluck('id', 'kode');

        $daftar = [
            ['nip' => '99990001', 'kelas' => 'X AKL 1', 'mapel' => 'MTK', 'jpm' => 4, 'hari' => HariSekolah::Senin, 'mulai' => '07:00', 'selesai' => '08:30', 'ruang' => 'R.101'],
            ['nip' => '99990002', 'kelas' => 'X AKL 1', 'mapel' => 'BIND', 'jpm' => 4, 'hari' => HariSekolah::Selasa, 'mulai' => '07:00', 'selesai' => '08:30', 'ruang' => 'R.101'],
            ['nip' => '99990004', 'kelas' => 'X AKL 1', 'mapel' => 'AKL-DAS', 'jpm' => 6, 'hari' => HariSekolah::Rabu, 'mulai' => '08:30', 'selesai' => '10:00', 'ruang' => 'Lab AKL'],
            ['nip' => '99990001', 'kelas' => 'XI AKL 1', 'mapel' => 'MTK', 'jpm' => 4, 'hari' => HariSekolah::Senin, 'mulai' => '08:30', 'selesai' => '10:00', 'ruang' => 'R.102'],
            ['nip' => '99990005', 'kelas' => 'X MPLB 1', 'mapel' => 'MPLB-ADM', 'jpm' => 6, 'hari' => HariSekolah::Kamis, 'mulai' => '07:00', 'selesai' => '08:30', 'ruang' => 'Lab MPLB'],
            ['nip' => '99990006', 'kelas' => 'X PM 1', 'mapel' => 'PM-DIG', 'jpm' => 6, 'hari' => HariSekolah::Jumat, 'mulai' => '07:00', 'selesai' => '08:30', 'ruang' => 'Lab PM'],
            ['nip' => '99990007', 'kelas' => 'X TJKT 1', 'mapel' => 'TJKT-JAR', 'jpm' => 6, 'hari' => HariSekolah::Senin, 'mulai' => '10:15', 'selesai' => '11:45', 'ruang' => 'Lab TJKT'],
            ['nip' => '99990008', 'kelas' => 'XI TJKT 1', 'mapel' => 'INF', 'jpm' => 4, 'hari' => HariSekolah::Selasa, 'mulai' => '10:15', 'selesai' => '11:45', 'ruang' => 'Lab Komp'],
        ];

        foreach ($daftar as $item) {
            $pegawaiId = $guruByNip[$item['nip']] ?? null;
            $kelasId = $kelasByNama[$item['kelas']] ?? null;
            $mapelId = $mapelByKode[$item['mapel']] ?? null;

            if (! $pegawaiId || ! $kelasId || ! $mapelId) {
                continue;
            }

            $penugasan = PenugasanMengajar::query()->updateOrCreate(
                ['kelas_id' => $kelasId, 'mata_pelajaran_id' => $mapelId],
                ['pegawai_id' => $pegawaiId, 'jam_per_minggu' => $item['jpm']]
            );

            JadwalPelajaran::query()->updateOrCreate(
                [
                    'penugasan_mengajar_id' => $penugasan->id,
                    'hari' => $item['hari'],
                    'jam_mulai' => $item['mulai'],
                ],
                [
                    'jam_selesai' => $item['selesai'],
                    'ruang' => $item['ruang'],
                ]
            );
        }
    }
}

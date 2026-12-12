<?php

namespace Database\Seeders;

use App\Enums\JenisNilai;
use App\Enums\StatusPresensi;
use App\Enums\TipeMateri;
use App\Enums\TipePengumpulan;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\PengumpulanTugas;
use App\Models\Penilaian;
use App\Models\PenugasanMengajar;
use App\Models\PresensiDetail;
use App\Models\PresensiSesi;
use App\Models\RiwayatKelasSiswa;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAkademikSeeder extends Seeder
{
    public function run(): void
    {
        $penugasanList = PenugasanMengajar::query()->with(['kelas', 'mataPelajaran'])->limit(3)->get();
        $adminId = User::query()->where('username', 'admin')->value('id');

        foreach ($penugasanList as $penugasan) {
            $siswaIds = RiwayatKelasSiswa::query()
                ->where('kelas_id', $penugasan->kelas_id)
                ->where('is_current', true)
                ->pluck('siswa_id');

            if ($siswaIds->isEmpty()) {
                continue;
            }

            // Penilaian contoh: Tugas 1, UH 1, UTS
            $pTugas = Penilaian::query()->updateOrCreate(
                ['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Tugas, 'urutan' => 1],
                ['judul' => 'Tugas Latihan 1', 'tanggal' => now()->subDays(10)->toDateString(), 'dibuat_oleh' => $adminId]
            );

            $pUh = Penilaian::query()->updateOrCreate(
                ['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::UlanganHarian, 'urutan' => 1],
                ['judul' => 'Ulangan Harian Bab 1', 'tanggal' => now()->subDays(5)->toDateString(), 'dibuat_oleh' => $adminId]
            );

            $pUts = Penilaian::query()->updateOrCreate(
                ['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Uts, 'urutan' => 1],
                ['judul' => 'Penilaian Tengah Semester', 'tanggal' => now()->subDays(2)->toDateString(), 'dibuat_oleh' => $adminId]
            );

            foreach ($siswaIds as $idx => $siswaId) {
                Nilai::query()->updateOrCreate(
                    ['penilaian_id' => $pTugas->id, 'siswa_id' => $siswaId],
                    ['skor' => 78 + (($idx * 3) % 20)]
                );
                Nilai::query()->updateOrCreate(
                    ['penilaian_id' => $pUh->id, 'siswa_id' => $siswaId],
                    ['skor' => 74 + (($idx * 4) % 22)]
                );
                Nilai::query()->updateOrCreate(
                    ['penilaian_id' => $pUts->id, 'siswa_id' => $siswaId],
                    ['skor' => 72 + (($idx * 5) % 24)]
                );
            }

            // Materi link contoh
            Materi::query()->updateOrCreate(
                ['penugasan_mengajar_id' => $penugasan->id, 'judul' => 'Modul Pengantar '.$penugasan->mataPelajaran->nama],
                [
                    'deskripsi' => 'Materi pembelajaran contoh berjenis tautan.',
                    'tipe' => TipeMateri::Link,
                    'url' => 'https://contoh-materi.invalid/modul-pengantar',
                    'is_published' => true,
                ]
            );

            // Tugas praktik contoh
            $tugas = Tugas::query()->updateOrCreate(
                ['penugasan_mengajar_id' => $penugasan->id, 'judul' => 'Tugas Praktik 1 - '.$penugasan->mataPelajaran->nama],
                [
                    'instruksi' => 'Kerjakan latihan mandiri sesuai petunjuk guru dan kirimkan tautan atau berkas hasil kerja.',
                    'tipe_pengumpulan' => TipePengumpulan::Keduanya,
                    'batas_waktu' => now()->addDays(5),
                    'is_published' => true,
                ]
            );

            $pertamaSiswaId = $siswaIds->first();
            if ($pertamaSiswaId) {
                $kumpul = PengumpulanTugas::query()->firstOrNew([
                    'tugas_id' => $tugas->id,
                    'siswa_id' => $pertamaSiswaId,
                ]);
                $kumpul->link = 'https://contoh-kumpul.invalid/tugas-1';
                $kumpul->catatan = 'Pengumpulan contoh dari siswa pertama.';
                $kumpul->dikumpulkan_pada = now()->subDay();
                $kumpul->terlambat = false;
                $kumpul->save();
            }

            // Presensi sesi contoh
            $sesi = PresensiSesi::query()->updateOrCreate(
                [
                    'penugasan_mengajar_id' => $penugasan->id,
                    'tanggal' => now()->subDays(3)->toDateString(),
                    'pertemuan_ke' => 1,
                ],
                ['topik' => 'Pertemuan Pembuka & Kontrak Belajar', 'dibuat_oleh' => $adminId]
            );

            foreach ($siswaIds as $idx => $siswaId) {
                $status = match ($idx % 7) {
                    5 => StatusPresensi::Izin,
                    6 => StatusPresensi::Sakit,
                    default => StatusPresensi::Hadir,
                };
                PresensiDetail::query()->updateOrCreate(
                    ['presensi_sesi_id' => $sesi->id, 'siswa_id' => $siswaId],
                    ['status' => $status, 'catatan' => $status === StatusPresensi::Hadir ? null : 'Contoh catatan presensi']
                );
            }
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Enums\StatusSiswa;
use App\Models\Nilai;
use App\Models\PenugasanMengajar;
use App\Models\PresensiDetail;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Console\Command;

class SekolahCekIntegritas extends Command
{
    protected $signature = 'sekolah:cek-integritas';

    protected $description = 'Memeriksa integritas relasi data sekolah dan melaporkan data yatim.';

    public function handle(): int
    {
        $masalah = [];

        $siswaTanpaKelas = Siswa::query()
            ->where('status', StatusSiswa::Aktif)
            ->whereDoesntHave('riwayatKelasAktif')
            ->count();

        if ($siswaTanpaKelas > 0) {
            $masalah[] = "{$siswaTanpaKelas} siswa aktif tidak memiliki kelas aktif.";
        }

        $penugasanGuruNonaktif = PenugasanMengajar::query()
            ->whereHas('pegawai', fn ($q) => $q->where('status_aktif', false))
            ->count();

        if ($penugasanGuruNonaktif > 0) {
            $masalah[] = "{$penugasanGuruNonaktif} penugasan mengajar tertaut ke guru nonaktif.";
        }

        $guruTanpaProfil = User::query()
            ->where('role', Role::Guru)
            ->whereDoesntHave('pegawai')
            ->count();

        if ($guruTanpaProfil > 0) {
            $masalah[] = "{$guruTanpaProfil} akun guru tidak memiliki profil pegawai.";
        }

        $siswaTanpaProfil = User::query()
            ->where('role', Role::Siswa)
            ->whereDoesntHave('siswa')
            ->count();

        if ($siswaTanpaProfil > 0) {
            $masalah[] = "{$siswaTanpaProfil} akun siswa tidak memiliki profil siswa.";
        }

        $nilaiLuarKelas = Nilai::query()
            ->with('penilaian.penugasanMengajar')
            ->get()
            ->filter(function (Nilai $nilai): bool {
                $kelasId = $nilai->penilaian?->penugasanMengajar?->kelas_id;
                if (! $kelasId) {
                    return true;
                }

                return ! RiwayatKelasSiswa::query()
                    ->where('siswa_id', $nilai->siswa_id)
                    ->where('kelas_id', $kelasId)
                    ->exists();
            })
            ->count();

        if ($nilaiLuarKelas > 0) {
            $masalah[] = "{$nilaiLuarKelas} baris nilai tertaut ke siswa di luar kelas penugasan.";
        }

        $presensiLuarKelas = PresensiDetail::query()
            ->with('sesi.penugasanMengajar')
            ->get()
            ->filter(function (PresensiDetail $detail): bool {
                $kelasId = $detail->sesi?->penugasanMengajar?->kelas_id;
                if (! $kelasId) {
                    return true;
                }

                return ! RiwayatKelasSiswa::query()
                    ->where('siswa_id', $detail->siswa_id)
                    ->where('kelas_id', $kelasId)
                    ->exists();
            })
            ->count();

        if ($presensiLuarKelas > 0) {
            $masalah[] = "{$presensiLuarKelas} baris presensi tertaut ke siswa di luar kelas penugasan.";
        }

        if (empty($masalah)) {
            $this->info('OK: Seluruh integritas data bersih tanpa masalah.');

            return self::SUCCESS;
        }

        $this->error('Ditemukan masalah integritas data:');
        foreach ($masalah as $item) {
            $this->line(' - '.$item);
        }

        return self::FAILURE;
    }
}

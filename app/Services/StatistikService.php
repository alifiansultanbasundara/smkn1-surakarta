<?php

namespace App\Services;

use App\Enums\StatusLowongan;
use App\Enums\StatusPendaftaranEkskul;
use App\Enums\StatusSiswa;
use App\Enums\TipePegawai;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MitraIndustri;
use App\Models\Pegawai;
use App\Models\PendaftaranEkskul;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\LowonganBkk;

class StatistikService
{
    /**
     * Menghitung statistik ringkas sekolah secara real-time dari database.
     *
     * @return array<string, int>
     */
    public function ringkasanSekolah(): array
    {
        $siswaAktif = Siswa::query()->where('status', StatusSiswa::Aktif);
        $guruAktif = Pegawai::query()->where('tipe', TipePegawai::Guru)->where('status_aktif', true);

        return [
            'siswa_aktif' => (clone $siswaAktif)->count(),
            'siswa_laki' => (clone $siswaAktif)->where('jenis_kelamin', 'L')->count(),
            'siswa_perempuan' => (clone $siswaAktif)->where('jenis_kelamin', 'P')->count(),
            'guru_aktif' => (clone $guruAktif)->count(),
            'guru_laki' => (clone $guruAktif)->where('jenis_kelamin', 'L')->count(),
            'guru_perempuan' => (clone $guruAktif)->where('jenis_kelamin', 'P')->count(),
            'jurusan' => Jurusan::query()->published()->count(),
            'mitra' => MitraIndustri::query()->aktif()->count(),
            'kelas' => Kelas::query()->count(),
            'ekskul_menunggu' => PendaftaranEkskul::query()
                ->where('status', StatusPendaftaranEkskul::Menunggu)
                ->count(),
            'lowongan_buka' => LowonganBkk::query()->terbuka()->count(),
        ];
    }

    /**
     * Menghitung jumlah siswa aktif per jurusan untuk grafik dashboard Admin.
     *
     * @return array{labels: list<string>, counts: list<int>}
     */
    public function siswaPerJurusan(): array
    {
        $jurusanList = Jurusan::query()->orderBy('singkatan')->get();
        $labels = [];
        $counts = [];

        foreach ($jurusanList as $jurusan) {
            $jumlah = RiwayatKelasSiswa::query()
                ->where('is_current', true)
                ->whereHas('kelas', fn ($q) => $q->where('jurusan_id', $jurusan->id))
                ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
                ->count();

            $labels[] = $jurusan->singkatan;
            $counts[] = $jumlah;
        }

        return [
            'labels' => $labels,
            'counts' => $counts,
        ];
    }
}

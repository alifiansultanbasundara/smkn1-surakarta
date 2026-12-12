<?php

namespace App\Services;

use App\Enums\StatusPendaftaranEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\PendaftaranEkskul;
use App\Models\Pengaturan;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EkskulService
{
    /**
     * Mendaftarkan siswa ke ekstrakurikuler pada tahun ajaran aktif.
     */
    public function daftar(Siswa $siswa, Ekstrakurikuler $ekskul, ?string $alasan = null): PendaftaranEkskul
    {
        if (! $ekskul->is_active) {
            throw ValidationException::withMessages([
                'ekstrakurikuler_id' => 'Ekstrakurikuler ini sedang tidak aktif.',
            ]);
        }

        $tahunAjaran = TahunAjaran::aktifSekarang();
        if (! $tahunAjaran) {
            throw ValidationException::withMessages([
                'ekstrakurikuler_id' => 'Belum ada tahun ajaran aktif. Hubungi Tata Usaha.',
            ]);
        }

        $maks = (int) Pengaturan::ambil('maks_ekskul_per_siswa', config('sekolah.maks_ekskul_per_siswa', 2));

        return DB::transaction(function () use ($siswa, $ekskul, $tahunAjaran, $alasan, $maks): PendaftaranEkskul {
            $ada = PendaftaranEkskul::query()
                ->where('siswa_id', $siswa->id)
                ->where('ekstrakurikuler_id', $ekskul->id)
                ->where('tahun_ajaran_id', $tahunAjaran->id)
                ->lockForUpdate()
                ->first();

            if ($ada && in_array($ada->status, [StatusPendaftaranEkskul::Menunggu, StatusPendaftaranEkskul::Disetujui], true)) {
                throw ValidationException::withMessages([
                    'ekstrakurikuler_id' => 'Anda sudah terdaftar pada ekstrakurikuler ini.',
                ]);
            }

            $jumlahAktif = PendaftaranEkskul::query()
                ->where('siswa_id', $siswa->id)
                ->where('tahun_ajaran_id', $tahunAjaran->id)
                ->whereIn('status', [StatusPendaftaranEkskul::Menunggu, StatusPendaftaranEkskul::Disetujui])
                ->count();

            if ($jumlahAktif >= $maks) {
                throw ValidationException::withMessages([
                    'ekstrakurikuler_id' => "Anda sudah mencapai batas maksimal {$maks} pendaftaran ekstrakurikuler aktif.",
                ]);
            }

            $pendaftaran = $ada ?? new PendaftaranEkskul([
                'ekstrakurikuler_id' => $ekskul->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
            ]);
            $pendaftaran->siswa_id = $siswa->id;
            $pendaftaran->alasan = $alasan;
            $pendaftaran->status = StatusPendaftaranEkskul::Menunggu;
            $pendaftaran->catatan_admin = null;
            $pendaftaran->diproses_oleh = null;
            $pendaftaran->diproses_pada = null;
            $pendaftaran->save();

            return $pendaftaran;
        });
    }

    /**
     * Menyetujui pendaftaran ekstrakurikuler dengan pemeriksaan kuota dan batas per siswa dalam transaksi terkunci.
     */
    public function setujui(PendaftaranEkskul $pendaftaran, User $admin): void
    {
        $maks = (int) Pengaturan::ambil('maks_ekskul_per_siswa', config('sekolah.maks_ekskul_per_siswa', 2));

        DB::transaction(function () use ($pendaftaran, $admin, $maks): void {
            $locked = PendaftaranEkskul::query()
                ->whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== StatusPendaftaranEkskul::Menunggu) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Hanya pendaftaran berstatus menunggu yang dapat disetujui.',
                ]);
            }

            $ekskul = Ekstrakurikuler::query()
                ->whereKey($locked->ekstrakurikuler_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ekskul->kuota !== null) {
                $terisi = PendaftaranEkskul::query()
                    ->where('ekstrakurikuler_id', $ekskul->id)
                    ->where('tahun_ajaran_id', $locked->tahun_ajaran_id)
                    ->where('status', StatusPendaftaranEkskul::Disetujui)
                    ->lockForUpdate()
                    ->count();

                if ($terisi >= $ekskul->kuota) {
                    throw ValidationException::withMessages([
                        'pendaftaran' => "Kuota ekstrakurikuler {$ekskul->nama} sudah penuh ({$ekskul->kuota} siswa).",
                    ]);
                }
            }

            $disetujuiSiswa = PendaftaranEkskul::query()
                ->where('siswa_id', $locked->siswa_id)
                ->where('tahun_ajaran_id', $locked->tahun_ajaran_id)
                ->where('status', StatusPendaftaranEkskul::Disetujui)
                ->lockForUpdate()
                ->count();

            if ($disetujuiSiswa >= $maks) {
                throw ValidationException::withMessages([
                    'pendaftaran' => "Siswa sudah mencapai batas maksimal {$maks} ekstrakurikuler yang disetujui.",
                ]);
            }

            $locked->status = StatusPendaftaranEkskul::Disetujui;
            $locked->catatan_admin = null;
            $locked->diproses_oleh = $admin->id;
            $locked->diproses_pada = now();
            $locked->save();
        });
    }

    /**
     * Menolak pendaftaran ekstrakurikuler dengan catatan wajib.
     */
    public function tolak(PendaftaranEkskul $pendaftaran, User $admin, string $catatanAdmin): void
    {
        DB::transaction(function () use ($pendaftaran, $admin, $catatanAdmin): void {
            $locked = PendaftaranEkskul::query()
                ->whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== StatusPendaftaranEkskul::Menunggu) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Hanya pendaftaran berstatus menunggu yang dapat ditolak.',
                ]);
            }

            $locked->status = StatusPendaftaranEkskul::Ditolak;
            $locked->catatan_admin = $catatanAdmin;
            $locked->diproses_oleh = $admin->id;
            $locked->diproses_pada = now();
            $locked->save();
        });
    }

    /**
     * Membatalkan pendaftaran milik siswa selama masih berstatus menunggu.
     */
    public function batalkan(PendaftaranEkskul $pendaftaran): void
    {
        if ($pendaftaran->status !== StatusPendaftaranEkskul::Menunggu) {
            throw ValidationException::withMessages([
                'pendaftaran' => 'Pendaftaran yang sudah diproses tidak dapat dibatalkan.',
            ]);
        }

        $pendaftaran->status = StatusPendaftaranEkskul::Dibatalkan;
        $pendaftaran->save();
    }
}

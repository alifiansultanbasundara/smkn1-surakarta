<?php

namespace App\Services;

use App\Enums\HariSekolah;
use App\Models\JadwalPelajaran;
use App\Models\PenugasanMengajar;

class JadwalService
{
    /**
     * Memeriksa bentrok jadwal pada guru yang sama atau kelas yang sama pada hari dan jam beririsan.
     * Rumus irisan: mulaiBaru < selesaiLama && selesaiBaru > mulaiLama (ujung bersentuhan tidak bentrok).
     */
    public function adaBentrok(
        PenugasanMengajar $penugasan,
        HariSekolah $hari,
        string $jamMulai,
        string $jamSelesai,
        ?int $abaikanJadwalId = null,
    ): ?string {
        $mulaiNorm = strlen($jamMulai) === 5 ? $jamMulai.':00' : $jamMulai;
        $selesaiNorm = strlen($jamSelesai) === 5 ? $jamSelesai.':00' : $jamSelesai;

        // 1. Cek bentrok pada kelas yang sama
        $bentrokKelas = JadwalPelajaran::query()
            ->with(['penugasanMengajar.mataPelajaran', 'penugasanMengajar.pegawai', 'penugasanMengajar.kelas'])
            ->where('hari', $hari->value)
            ->when($abaikanJadwalId, fn ($q) => $q->where('id', '!=', $abaikanJadwalId))
            ->whereHas('penugasanMengajar', fn ($q) => $q->where('kelas_id', $penugasan->kelas_id))
            ->where('jam_mulai', '<', $selesaiNorm)
            ->where('jam_selesai', '>', $mulaiNorm)
            ->first();

        if ($bentrokKelas) {
            $pm = $bentrokKelas->penugasanMengajar;

            return sprintf(
                'Jadwal bentrok dengan %s di kelas %s (%s %s).',
                $pm->mataPelajaran->nama,
                $pm->kelas->nama,
                $hari->label(),
                $bentrokKelas->rentangJam()
            );
        }

        // 2. Cek bentrok pada guru yang sama
        $bentrokGuru = JadwalPelajaran::query()
            ->with(['penugasanMengajar.mataPelajaran', 'penugasanMengajar.pegawai', 'penugasanMengajar.kelas'])
            ->where('hari', $hari->value)
            ->when($abaikanJadwalId, fn ($q) => $q->where('id', '!=', $abaikanJadwalId))
            ->whereHas('penugasanMengajar', fn ($q) => $q->where('pegawai_id', $penugasan->pegawai_id))
            ->where('jam_mulai', '<', $selesaiNorm)
            ->where('jam_selesai', '>', $mulaiNorm)
            ->first();

        if ($bentrokGuru) {
            $pm = $bentrokGuru->penugasanMengajar;

            return sprintf(
                'Guru %s sudah mengajar %s di kelas %s (%s %s).',
                $pm->pegawai->nama_lengkap,
                $pm->mataPelajaran->nama,
                $pm->kelas->nama,
                $hari->label(),
                $bentrokGuru->rentangJam()
            );
        }

        return null;
    }
}

<?php

namespace App\Policies;

use App\Models\Tugas;
use App\Models\User;

class TugasPolicy
{
    public function view(User $user, Tugas $tugas): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $tugas->loadMissing('penugasanMengajar');

        if ($user->isGuru()) {
            return $user->pegawai !== null
                && $tugas->penugasanMengajar->pegawai_id === $user->pegawai->id;
        }

        if ($user->isSiswa()) {
            $kelasAktifId = $user->siswa?->riwayatKelasAktif?->kelas_id;

            return $tugas->is_published
                && $kelasAktifId !== null
                && $tugas->penugasanMengajar->kelas_id === $kelasAktifId;
        }

        return false;
    }

    public function kumpulkan(User $user, Tugas $tugas): bool
    {
        return $user->isSiswa() && $this->view($user, $tugas);
    }
}

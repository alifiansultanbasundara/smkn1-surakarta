<?php

namespace App\Policies;

use App\Models\Materi;
use App\Models\User;

class MateriPolicy
{
    public function view(User $user, Materi $materi): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $materi->loadMissing('penugasanMengajar');

        if ($user->isGuru()) {
            return $user->pegawai !== null
                && $materi->penugasanMengajar->pegawai_id === $user->pegawai->id;
        }

        if ($user->isSiswa()) {
            $kelasAktifId = $user->siswa?->riwayatKelasAktif?->kelas_id;

            return $materi->is_published
                && $kelasAktifId !== null
                && $materi->penugasanMengajar->kelas_id === $kelasAktifId;
        }

        return false;
    }
}

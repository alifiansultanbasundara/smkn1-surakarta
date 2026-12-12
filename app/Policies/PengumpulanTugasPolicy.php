<?php

namespace App\Policies;

use App\Models\PengumpulanTugas;
use App\Models\User;

class PengumpulanTugasPolicy
{
    public function view(User $user, PengumpulanTugas $pengumpulan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $pengumpulan->loadMissing('tugas.penugasanMengajar');

        if ($user->isGuru()) {
            return $user->pegawai !== null
                && $pengumpulan->tugas->penugasanMengajar->pegawai_id === $user->pegawai->id;
        }

        if ($user->isSiswa()) {
            return $user->siswa !== null
                && $pengumpulan->siswa_id === $user->siswa->id;
        }

        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\PresensiDetail;
use App\Models\User;

class PresensiDetailPolicy
{
    public function view(User $user, PresensiDetail $detail): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $detail->loadMissing('sesi.penugasanMengajar');

        if ($user->isGuru()) {
            return $user->pegawai !== null
                && $detail->sesi->penugasanMengajar->pegawai_id === $user->pegawai->id;
        }

        if ($user->isSiswa()) {
            return $user->siswa !== null
                && $detail->siswa_id === $user->siswa->id;
        }

        return false;
    }
}

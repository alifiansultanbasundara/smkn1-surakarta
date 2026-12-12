<?php

namespace App\Policies;

use App\Models\PenugasanMengajar;
use App\Models\User;

class PenugasanMengajarPolicy
{
    public function kelola(User $user, PenugasanMengajar $penugasan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isGuru()
            && $user->pegawai !== null
            && $penugasan->pegawai_id === $user->pegawai->id;
    }
}

<?php

namespace App\Policies;

use App\Enums\StatusPendaftaranEkskul;
use App\Models\PendaftaranEkskul;
use App\Models\User;

class PendaftaranEkskulPolicy
{
    public function batalkan(User $user, PendaftaranEkskul $pendaftaran): bool
    {
        return $user->isSiswa()
            && $user->siswa !== null
            && $pendaftaran->siswa_id === $user->siswa->id
            && $pendaftaran->status === StatusPendaftaranEkskul::Menunggu;
    }
}

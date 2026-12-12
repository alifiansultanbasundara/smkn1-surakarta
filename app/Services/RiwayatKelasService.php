<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class RiwayatKelasService
{
    /**
     * Menempatkan atau memindahkan siswa ke kelas baru sambil menjaga tepat satu baris is_current=true.
     */
    public function pindahkan(Siswa $siswa, Kelas $kelasBaru, ?string $tanggalMulai = null): RiwayatKelasSiswa
    {
        $mulai = $tanggalMulai ?: today()->toDateString();

        return DB::transaction(function () use ($siswa, $kelasBaru, $mulai): RiwayatKelasSiswa {
            // Tutup riwayat aktif sebelumnya
            RiwayatKelasSiswa::query()
                ->where('siswa_id', $siswa->id)
                ->where('is_current', true)
                ->update([
                    'is_current' => false,
                    'tanggal_selesai' => today()->toDateString(),
                ]);

            return RiwayatKelasSiswa::query()->updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'tahun_ajaran_id' => $kelasBaru->tahun_ajaran_id,
                ],
                [
                    'kelas_id' => $kelasBaru->id,
                    'tanggal_mulai' => $mulai,
                    'tanggal_selesai' => null,
                    'is_current' => true,
                ]
            );
        });
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\RiwayatKelasSiswa;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function index(): View
    {
        $jurusanList = Jurusan::query()
            ->published()
            ->orderBy('nama')
            ->get();

        // Hitung jumlah siswa aktif per jurusan
        $jumlahPerJurusan = RiwayatKelasSiswa::query()
            ->join('kelas', 'kelas.id', '=', 'riwayat_kelas_siswa.kelas_id')
            ->join('siswa', 'siswa.id', '=', 'riwayat_kelas_siswa.siswa_id')
            ->where('riwayat_kelas_siswa.is_current', true)
            ->whereNull('siswa.deleted_at')
            ->where('siswa.status', StatusSiswa::Aktif->value)
            ->selectRaw('kelas.jurusan_id, COUNT(*) as total')
            ->groupBy('kelas.jurusan_id')
            ->pluck('total', 'kelas.jurusan_id');

        return view('public.jurusan', compact('jurusanList', 'jumlahPerJurusan'));
    }
}

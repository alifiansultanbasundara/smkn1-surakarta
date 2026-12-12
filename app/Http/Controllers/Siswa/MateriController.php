<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\PenugasanMengajar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user()?->siswa;
        if (! $siswa) {
            return view('siswa.tanpa-profil');
        }

        $kelasAktif = $siswa->riwayatKelasAktif?->kelas;
        $q = trim((string) $request->query('q', ''));
        $mapelId = $request->query('mata_pelajaran_id');

        if (! $kelasAktif) {
            return view('siswa.materi.index', [
                'kelasAktif' => null,
                'materiList' => collect(),
                'mapelList' => collect(),
                'q' => $q,
                'mapelId' => $mapelId,
            ]);
        }

        $penugasanList = PenugasanMengajar::query()
            ->with('mataPelajaran')
            ->where('kelas_id', $kelasAktif->id)
            ->get();

        $penugasanIds = $penugasanList->pluck('id');
        $mapelList = $penugasanList
            ->pluck('mataPelajaran')
            ->filter()
            ->unique('id')
            ->pluck('nama', 'id');

        $materiList = Materi::query()
            ->with(['penugasanMengajar.mataPelajaran', 'penugasanMengajar.pegawai'])
            ->published()
            ->whereIn('penugasan_mengajar_id', $penugasanIds)
            ->when($mapelId, fn ($query) => $query->whereHas('penugasanMengajar', fn ($pq) => $pq->where('mata_pelajaran_id', (int) $mapelId)))
            ->search($q)
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('siswa.materi.index', compact('kelasAktif', 'materiList', 'mapelList', 'q', 'mapelId'));
    }
}

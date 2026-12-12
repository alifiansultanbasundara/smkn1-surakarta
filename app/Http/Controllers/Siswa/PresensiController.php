<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PenugasanMengajar;
use App\Models\PresensiDetail;
use App\Services\PresensiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresensiController extends Controller
{
    public function __construct(private PresensiService $presensiService) {}

    public function index(Request $request): View
    {
        $siswa = $request->user()?->siswa;
        if (! $siswa) {
            return view('siswa.tanpa-profil');
        }

        $kelasAktif = $siswa->riwayatKelasAktif?->kelas;
        $mapelId = $request->query('mata_pelajaran_id');
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $rekapTotal = $this->presensiService->rekapSiswa($siswa);

        $mapelList = collect();
        $rekapPerMapel = [];

        if ($kelasAktif) {
            $penugasanList = PenugasanMengajar::query()
                ->with(['mataPelajaran', 'pegawai'])
                ->where('kelas_id', $kelasAktif->id)
                ->get();

            $mapelList = $penugasanList->pluck('mataPelajaran')->filter()->unique('id')->pluck('nama', 'id');

            foreach ($penugasanList as $pm) {
                $rekapPerMapel[] = [
                    'penugasan' => $pm,
                    'rekap' => $this->presensiService->rekapSiswa($siswa, $pm->id),
                ];
            }
        }

        $riwayat = PresensiDetail::query()
            ->with(['sesi.penugasanMengajar.mataPelajaran', 'sesi.penugasanMengajar.pegawai'])
            ->where('siswa_id', $siswa->id)
            ->when($mapelId, fn ($q) => $q->whereHas('sesi.penugasanMengajar', fn ($pq) => $pq->where('mata_pelajaran_id', (int) $mapelId)))
            ->when($dari, fn ($q) => $q->whereHas('sesi', fn ($sq) => $sq->whereDate('tanggal', '>=', $dari)))
            ->when($sampai, fn ($q) => $q->whereHas('sesi', fn ($sq) => $sq->whereDate('tanggal', '<=', $sampai)))
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('siswa.presensi.index', compact(
            'siswa',
            'kelasAktif',
            'rekapTotal',
            'rekapPerMapel',
            'riwayat',
            'mapelList',
            'mapelId',
            'dari',
            'sampai',
        ));
    }
}

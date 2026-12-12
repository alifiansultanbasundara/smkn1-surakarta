<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\KumpulTugasRequest;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanMengajar;
use App\Models\Tugas;
use App\Services\TugasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TugasController extends Controller
{
    public function __construct(private TugasService $tugasService) {}

    public function index(Request $request): View
    {
        $siswa = $request->user()?->siswa;
        if (! $siswa) {
            return view('siswa.tanpa-profil');
        }

        $kelasAktif = $siswa->riwayatKelasAktif?->kelas;
        $q = trim((string) $request->query('q', ''));
        $mapelId = $request->query('mata_pelajaran_id');
        $statusFilter = $request->query('status');

        if (! $kelasAktif) {
            return view('siswa.tugas.index', [
                'kelasAktif' => null,
                'tugasList' => collect(),
                'pengumpulanMap' => collect(),
                'mapelList' => collect(),
                'q' => $q,
                'mapelId' => $mapelId,
                'statusFilter' => $statusFilter,
            ]);
        }

        $penugasanList = PenugasanMengajar::query()
            ->with('mataPelajaran')
            ->where('kelas_id', $kelasAktif->id)
            ->get();

        $mapelList = $penugasanList->pluck('mataPelajaran')->filter()->unique('id')->pluck('nama', 'id');

        $tugasQuery = Tugas::query()
            ->with(['penugasanMengajar.mataPelajaran', 'penugasanMengajar.pegawai'])
            ->published()
            ->whereIn('penugasan_mengajar_id', $penugasanList->pluck('id'))
            ->when($mapelId, fn ($query) => $query->whereHas('penugasanMengajar', fn ($pq) => $pq->where('mata_pelajaran_id', (int) $mapelId)))
            ->search($q);

        if ($statusFilter === 'belum') {
            $tugasQuery->whereDoesntHave('pengumpulan', fn ($pq) => $pq->where('siswa_id', $siswa->id));
        } elseif ($statusFilter === 'sudah') {
            $tugasQuery->whereHas('pengumpulan', fn ($pq) => $pq->where('siswa_id', $siswa->id));
        } elseif ($statusFilter === 'dinilai') {
            $tugasQuery->whereHas('pengumpulan', fn ($pq) => $pq->where('siswa_id', $siswa->id)->whereNotNull('skor'));
        }

        $tugasList = $tugasQuery->orderBy('batas_waktu')->paginate((int) config('sekolah.pagination.admin', 15))->withQueryString();

        $pengumpulanMap = PengumpulanTugas::query()
            ->with('tugas')
            ->where('siswa_id', $siswa->id)
            ->whereIn('tugas_id', $tugasList->pluck('id'))
            ->get()
            ->keyBy('tugas_id');

        return view('siswa.tugas.index', compact(
            'kelasAktif',
            'tugasList',
            'pengumpulanMap',
            'mapelList',
            'q',
            'mapelId',
            'statusFilter',
        ));
    }

    public function show(Request $request, Tugas $tugas): View
    {
        $siswa = $request->user()?->siswa;
        $kelasAktifId = $siswa?->riwayatKelasAktif?->kelas_id;
        $tugas->loadMissing('penugasanMengajar.mataPelajaran', 'penugasanMengajar.pegawai');

        if (! $siswa || ! $tugas->is_published || $tugas->penugasanMengajar->kelas_id !== $kelasAktifId) {
            abort(404);
        }

        $pengumpulan = PengumpulanTugas::query()
            ->where('tugas_id', $tugas->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        return view('siswa.tugas.show', compact('tugas', 'pengumpulan'));
    }

    public function kumpulkan(KumpulTugasRequest $request, Tugas $tugas): RedirectResponse
    {
        $siswa = $request->user()->siswa;

        try {
            $this->tugasService->kumpulkan(
                $tugas,
                $siswa,
                $request->validated(),
                $request->file('file_tugas')
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('siswa.tugas.show', $tugas)
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function tarik(Request $request, Tugas $tugas): RedirectResponse
    {
        $siswa = $request->user()?->siswa;
        $pengumpulan = PengumpulanTugas::query()
            ->where('tugas_id', $tugas->id)
            ->where('siswa_id', $siswa?->id)
            ->firstOrFail();

        try {
            $this->tugasService->tarikPengumpulan($pengumpulan);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first() ?? 'Tidak dapat menarik pengumpulan.');
        }

        return redirect()->route('siswa.tugas.show', $tugas)
            ->with('success', 'Pengumpulan tugas telah ditarik kembali.');
    }
}

<?php

namespace App\Http\Controllers\Guru;

use App\Enums\StatusPresensi;
use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StorePresensiRequest;
use App\Models\PenugasanMengajar;
use App\Models\PresensiSesi;
use App\Models\RiwayatKelasSiswa;
use App\Services\PresensiService;
use App\Support\Helpers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresensiController extends Controller
{
    public function __construct(private PresensiService $presensiService) {}

    public function index(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas.jurusan', 'mataPelajaran']);

        $q = trim((string) $request->query('q', ''));
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $sesiList = PresensiSesi::query()
            ->with('detail')
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->when($dari, fn ($query) => $query->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($query) => $query->whereDate('tanggal', '<=', $sampai))
            ->orderBy('pertemuan_ke')
            ->orderBy('tanggal')
            ->get();

        $siswaList = RiwayatKelasSiswa::query()
            ->with('siswa')
            ->where('kelas_id', $penugasan->kelas_id)
            ->where('is_current', true)
            ->whereHas('siswa', function ($query) use ($q): void {
                $query->where('status', StatusSiswa::Aktif);
                if ($q !== '') {
                    $query->where('nama_lengkap', 'like', '%'.Helpers::escapeLike($q).'%');
                }
            })
            ->get()
            ->pluck('siswa')
            ->filter()
            ->sortBy('nama_lengkap')
            ->values();

        $detailMatriks = [];
        $rekapPerSiswa = [];

        foreach ($sesiList as $sesi) {
            foreach ($sesi->detail as $d) {
                $detailMatriks[$d->siswa_id][$sesi->id] = $d;
            }
        }

        foreach ($siswaList as $siswa) {
            $hadir = 0;
            $sakit = 0;
            $izin = 0;
            $alpha = 0;
            $total = 0;
            foreach ($sesiList as $sesi) {
                $d = $detailMatriks[$siswa->id][$sesi->id] ?? null;
                if (! $d) {
                    continue;
                }
                $total++;
                match ($d->status) {
                    StatusPresensi::Hadir => $hadir++,
                    StatusPresensi::Sakit => $sakit++,
                    StatusPresensi::Izin => $izin++,
                    StatusPresensi::Alpha => $alpha++,
                };
            }
            $rekapPerSiswa[$siswa->id] = [
                'total' => $total,
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alpha' => $alpha,
                'persentase' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0.0,
            ];
        }

        return view('guru.presensi.index', compact(
            'penugasan',
            'sesiList',
            'siswaList',
            'detailMatriks',
            'rekapPerSiswa',
            'q',
            'dari',
            'sampai',
        ));
    }

    public function create(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas', 'mataPelajaran']);

        $siswaList = $this->ambilSiswaKelas($penugasan);
        $pertemuanBerikut = ((int) PresensiSesi::query()
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->max('pertemuan_ke')) + 1;

        return view('guru.presensi.create', compact('penugasan', 'siswaList', 'pertemuanBerikut'));
    }

    public function store(StorePresensiRequest $request, PenugasanMengajar $penugasan): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);

        $sesi = $this->presensiService->simpanSesi(
            $penugasan,
            $request->user(),
            $request->validated(),
            $request->file('bukti', [])
        );

        return redirect()->route('guru.presensi.show', [$penugasan, $sesi])
            ->with('success', 'Sesi presensi berhasil dicatat.');
    }

    public function show(Request $request, PenugasanMengajar $penugasan, PresensiSesi $presensi): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($presensi->penugasan_mengajar_id !== $penugasan->id, 404);

        $penugasan->load(['kelas', 'mataPelajaran']);
        $presensi->load(['detail.siswa']);

        return view('guru.presensi.show', ['penugasan' => $penugasan, 'sesi' => $presensi]);
    }

    public function edit(Request $request, PenugasanMengajar $penugasan, PresensiSesi $presensi): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($presensi->penugasan_mengajar_id !== $penugasan->id, 404);

        $penugasan->load(['kelas', 'mataPelajaran']);
        $siswaList = $this->ambilSiswaKelas($penugasan);
        $detailLama = $presensi->detail()->get()->keyBy('siswa_id');

        return view('guru.presensi.edit', [
            'penugasan' => $penugasan,
            'sesi' => $presensi,
            'siswaList' => $siswaList,
            'detailLama' => $detailLama,
        ]);
    }

    public function update(StorePresensiRequest $request, PenugasanMengajar $penugasan, PresensiSesi $presensi): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($presensi->penugasan_mengajar_id !== $penugasan->id, 404);

        $this->presensiService->simpanSesi(
            $penugasan,
            $request->user(),
            $request->validated(),
            $request->file('bukti', []),
            $presensi
        );

        return redirect()->route('guru.presensi.show', [$penugasan, $presensi])
            ->with('success', 'Sesi presensi berhasil diperbarui.');
    }

    public function destroy(Request $request, PenugasanMengajar $penugasan, PresensiSesi $presensi): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($presensi->penugasan_mengajar_id !== $penugasan->id, 404);

        $this->presensiService->hapusSesi($presensi);

        return redirect()->route('guru.presensi.index', $penugasan)
            ->with('success', 'Sesi presensi dan bukti terkait berhasil dihapus.');
    }

    private function pastikanMilikGuru(Request $request, PenugasanMengajar $penugasan): void
    {
        $pegawai = $request->user()?->pegawai;
        if (! $pegawai || $penugasan->pegawai_id !== $pegawai->id) {
            abort(404);
        }
    }

    private function ambilSiswaKelas(PenugasanMengajar $penugasan)
    {
        return RiwayatKelasSiswa::query()
            ->with('siswa')
            ->where('kelas_id', $penugasan->kelas_id)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->get()
            ->pluck('siswa')
            ->filter()
            ->sortBy('nama_lengkap')
            ->values();
    }
}

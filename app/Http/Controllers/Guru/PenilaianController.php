<?php

namespace App\Http\Controllers\Guru;

use App\Enums\JenisNilai;
use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StorePenilaianRequest;
use App\Models\Nilai;
use App\Models\Penilaian;
use App\Models\PenugasanMengajar;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Services\NilaiService;
use App\Support\Helpers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function __construct(private NilaiService $nilaiService) {}

    public function index(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas.jurusan', 'mataPelajaran']);

        $q = trim((string) $request->query('q', ''));
        $jenisFilter = $request->query('jenis');
        $validJenis = array_column(JenisNilai::cases(), 'value');

        $penilaianList = Penilaian::query()
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->when(in_array($jenisFilter, $validJenis, true), fn ($query) => $query->where('jenis', $jenisFilter))
            ->orderBy('jenis')
            ->orderBy('urutan')
            ->get();

        $siswaList = Siswa::query()
            ->where('status', StatusSiswa::Aktif)
            ->whereHas('riwayatKelasAktif', fn ($query) => $query->where('kelas_id', $penugasan->kelas_id))
            ->when($q !== '', fn ($query) => $query->where('nama_lengkap', 'like', '%'.Helpers::escapeLike($q).'%'))
            ->orderBy('nama_lengkap')
            ->get();

        $semuaPenilaianIds = Penilaian::query()
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->pluck('id');

        $nilaiTerload = Nilai::query()
            ->with('penilaian')
            ->whereIn('penilaian_id', $semuaPenilaianIds)
            ->whereIn('siswa_id', $siswaList->pluck('id'))
            ->get();

        $nilaiMap = [];
        foreach ($nilaiTerload as $n) {
            $nilaiMap[$n->siswa_id][$n->penilaian_id] = $n;
        }

        $nilaiBySiswa = $nilaiTerload->groupBy('siswa_id');
        $rekapAkhir = [];
        foreach ($siswaList as $siswa) {
            $rekapAkhir[$siswa->id] = $this->nilaiService->hitungNilaiAkhir(
                $penugasan,
                $siswa,
                $nilaiBySiswa->get($siswa->id, collect())
            );
        }

        $kkm = $this->nilaiService->kkmAktif();

        return view('guru.penilaian.index', compact(
            'penugasan',
            'penilaianList',
            'siswaList',
            'nilaiMap',
            'rekapAkhir',
            'kkm',
            'q',
            'jenisFilter',
        ));
    }

    public function create(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas', 'mataPelajaran']);

        $siswaList = $this->ambilSiswaKelas($penugasan);

        $urutanBerikut = [];
        foreach (JenisNilai::cases() as $jenis) {
            if ($jenis->isTunggal()) {
                $urutanBerikut[$jenis->value] = 1;
            } else {
                $maks = (int) Penilaian::query()
                    ->where('penugasan_mengajar_id', $penugasan->id)
                    ->where('jenis', $jenis->value)
                    ->max('urutan');
                $urutanBerikut[$jenis->value] = $maks + 1;
            }
        }

        return view('guru.penilaian.create', compact('penugasan', 'siswaList', 'urutanBerikut'));
    }

    public function store(StorePenilaianRequest $request, PenugasanMengajar $penugasan): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);

        $this->nilaiService->simpanPenilaian($penugasan, $request->user(), $request->validated());

        return redirect()->route('guru.penilaian.index', $penugasan)
            ->with('success', 'Penilaian dan skor siswa berhasil disimpan.');
    }

    public function edit(Request $request, PenugasanMengajar $penugasan, Penilaian $penilaian): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($penilaian->penugasan_mengajar_id !== $penugasan->id, 404);

        $penugasan->load(['kelas', 'mataPelajaran']);
        $siswaList = $this->ambilSiswaKelas($penugasan);
        $nilaiLama = $penilaian->nilai()->get()->keyBy('siswa_id');

        return view('guru.penilaian.edit', compact('penugasan', 'penilaian', 'siswaList', 'nilaiLama'));
    }

    public function update(StorePenilaianRequest $request, PenugasanMengajar $penugasan, Penilaian $penilaian): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($penilaian->penugasan_mengajar_id !== $penugasan->id, 404);

        $this->nilaiService->simpanPenilaian($penugasan, $request->user(), $request->validated(), $penilaian);

        return redirect()->route('guru.penilaian.index', $penugasan)
            ->with('success', 'Penilaian berhasil diperbarui.');
    }

    public function destroy(Request $request, PenugasanMengajar $penugasan, Penilaian $penilaian): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($penilaian->penugasan_mengajar_id !== $penugasan->id, 404);

        $penilaian->delete();

        return redirect()->route('guru.penilaian.index', $penugasan)
            ->with('success', 'Penilaian beserta skor siswanya berhasil dihapus.');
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

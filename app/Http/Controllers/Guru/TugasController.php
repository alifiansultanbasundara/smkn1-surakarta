<?php

namespace App\Http\Controllers\Guru;

use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\NilaiPengumpulanRequest;
use App\Http\Requests\Guru\StoreTugasRequest;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanMengajar;
use App\Models\RiwayatKelasSiswa;
use App\Models\Tugas;
use App\Services\BerkasService;
use App\Services\TugasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TugasController extends Controller
{
    public function __construct(
        private BerkasService $berkasService,
        private TugasService $tugasService,
    ) {}

    public function index(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas.jurusan', 'mataPelajaran']);

        $q = trim((string) $request->query('q', ''));

        $totalSiswa = RiwayatKelasSiswa::query()
            ->where('kelas_id', $penugasan->kelas_id)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($query) => $query->where('status', StatusSiswa::Aktif))
            ->count();

        $tugasList = Tugas::query()
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->withCount([
                'pengumpulan',
                'pengumpulan as terlambat_count' => fn ($query) => $query->where('terlambat', true),
                'pengumpulan as belum_dinilai_count' => fn ($query) => $query->whereNull('skor'),
            ])
            ->search($q)
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('guru.tugas.index', compact('penugasan', 'tugasList', 'totalSiswa', 'q'));
    }

    public function create(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas', 'mataPelajaran']);

        return view('guru.tugas.create', compact('penugasan'));
    }

    public function store(StoreTugasRequest $request, PenugasanMengajar $penugasan): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $data = $request->validated();

        $atribut = [
            'penugasan_mengajar_id' => $penugasan->id,
            'judul' => $data['judul'],
            'instruksi' => $data['instruksi'],
            'tipe_pengumpulan' => $data['tipe_pengumpulan'],
            'batas_waktu' => $data['batas_waktu'],
            'is_published' => (bool) ($data['is_published'] ?? false),
        ];

        if ($request->hasFile('lampiran')) {
            $simpan = $this->berkasService->simpan($request->file('lampiran'), 'tugas/lampiran', 'private');
            $atribut['lampiran_path'] = $simpan['path'];
            $atribut['lampiran_nama_asli'] = $simpan['nama_asli'];
        }

        $tugas = Tugas::query()->create($atribut);

        return redirect()->route('guru.tugas.show', [$penugasan, $tugas])
            ->with('success', 'Tugas praktik berhasil dibuat.');
    }

    public function show(Request $request, PenugasanMengajar $penugasan, Tugas $tugas): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($tugas->penugasan_mengajar_id !== $penugasan->id, 404);
        $penugasan->load(['kelas.jurusan', 'mataPelajaran']);

        $statusFilter = $request->query('status');

        $siswaList = RiwayatKelasSiswa::query()
            ->with('siswa')
            ->where('kelas_id', $penugasan->kelas_id)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->get()
            ->pluck('siswa')
            ->filter()
            ->sortBy('nama_lengkap')
            ->values();

        $pengumpulanMap = $tugas->pengumpulan()->with('tugas')->get()->keyBy('siswa_id');

        if ($statusFilter) {
            $siswaList = $siswaList->filter(function ($siswa) use ($pengumpulanMap, $statusFilter): bool {
                $p = $pengumpulanMap->get($siswa->id);

                return match ($statusFilter) {
                    'belum' => $p === null,
                    'sudah' => $p !== null,
                    'terlambat' => $p !== null && $p->apakahTerlambat(),
                    'belum_dinilai' => $p !== null && ! $p->sudahDinilai(),
                    default => true,
                };
            })->values();
        }

        return view('guru.tugas.show', compact('penugasan', 'tugas', 'siswaList', 'pengumpulanMap', 'statusFilter'));
    }

    public function edit(Request $request, PenugasanMengajar $penugasan, Tugas $tugas): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($tugas->penugasan_mengajar_id !== $penugasan->id, 404);
        $penugasan->load(['kelas', 'mataPelajaran']);

        return view('guru.tugas.edit', compact('penugasan', 'tugas'));
    }

    public function update(StoreTugasRequest $request, PenugasanMengajar $penugasan, Tugas $tugas): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($tugas->penugasan_mengajar_id !== $penugasan->id, 404);

        $data = $request->validated();
        $lampiranLama = $tugas->lampiran_path;

        $atribut = [
            'judul' => $data['judul'],
            'instruksi' => $data['instruksi'],
            'tipe_pengumpulan' => $data['tipe_pengumpulan'],
            'batas_waktu' => $data['batas_waktu'],
            'is_published' => (bool) ($data['is_published'] ?? false),
        ];

        if ($request->hasFile('lampiran')) {
            $simpan = $this->berkasService->simpan($request->file('lampiran'), 'tugas/lampiran', 'private');
            $atribut['lampiran_path'] = $simpan['path'];
            $atribut['lampiran_nama_asli'] = $simpan['nama_asli'];
        }

        $tugas->update($atribut);

        if ($request->hasFile('lampiran') && $lampiranLama) {
            $this->berkasService->hapus($lampiranLama, 'private');
        }

        return redirect()->route('guru.tugas.show', [$penugasan, $tugas])
            ->with('success', 'Tugas praktik berhasil diperbarui.');
    }

    public function nilai(NilaiPengumpulanRequest $request, PenugasanMengajar $penugasan, Tugas $tugas, PengumpulanTugas $pengumpulan): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($tugas->penugasan_mengajar_id !== $penugasan->id, 404);
        abort_if($pengumpulan->tugas_id !== $tugas->id, 404);

        $skor = $request->validated('skor');
        $this->tugasService->nilaiPengumpulan(
            $pengumpulan,
            $skor !== null && $skor !== '' ? (float) $skor : null,
            $request->validated('umpan_balik')
        );

        $pesan = $skor !== null && $skor !== ''
            ? 'Nilai pengumpulan tugas berhasil disimpan.'
            : 'Penilaian dibuka kembali agar siswa dapat mengirim ulang.';

        return redirect()->route('guru.tugas.show', [$penugasan, $tugas])
            ->with('success', $pesan);
    }

    public function destroy(Request $request, PenugasanMengajar $penugasan, Tugas $tugas): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($tugas->penugasan_mengajar_id !== $penugasan->id, 404);

        $jumlahPengumpulan = $tugas->pengumpulan()->count();
        if ($jumlahPengumpulan > 0 && ! $request->boolean('hapus_bersama_pengumpulan')) {
            return back()->with('error', "Tugas sudah memiliki {$jumlahPengumpulan} pengumpulan siswa. Centang opsi hapus beserta pengumpulan jika tetap ingin menghapus.");
        }

        $filePengumpulan = $tugas->pengumpulan()->whereNotNull('file_path')->pluck('file_path')->all();
        $lampiranLama = $tugas->lampiran_path;

        $tugas->delete();

        $this->berkasService->hapus($lampiranLama, 'private');
        foreach ($filePengumpulan as $path) {
            $this->berkasService->hapus($path, 'private');
        }

        return redirect()->route('guru.tugas.index', $penugasan)
            ->with('success', 'Tugas berhasil dihapus.');
    }

    private function pastikanMilikGuru(Request $request, PenugasanMengajar $penugasan): void
    {
        $pegawai = $request->user()?->pegawai;
        if (! $pegawai || $penugasan->pegawai_id !== $pegawai->id) {
            abort(404);
        }
    }
}

<?php

namespace App\Http\Controllers\Guru;

use App\Enums\TipeMateri;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreMateriRequest;
use App\Models\Materi;
use App\Models\PenugasanMengajar;
use App\Services\BerkasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function __construct(private BerkasService $berkasService) {}

    public function index(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas.jurusan', 'mataPelajaran']);

        $q = trim((string) $request->query('q', ''));
        $materiList = Materi::query()
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->search($q)
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('guru.materi.index', compact('penugasan', 'materiList', 'q'));
    }

    public function create(Request $request, PenugasanMengajar $penugasan): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $penugasan->load(['kelas', 'mataPelajaran']);

        return view('guru.materi.create', compact('penugasan'));
    }

    public function store(StoreMateriRequest $request, PenugasanMengajar $penugasan): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        $data = $request->validated();
        $isFile = $data['tipe'] === TipeMateri::File->value;

        $atribut = [
            'penugasan_mengajar_id' => $penugasan->id,
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'tipe' => $data['tipe'],
            'is_published' => (bool) ($data['is_published'] ?? false),
            'url' => $isFile ? null : ($data['url'] ?? null),
        ];

        if ($isFile && $request->hasFile('file_materi')) {
            $simpan = $this->berkasService->simpan($request->file('file_materi'), 'materi', 'private');
            $atribut['file_path'] = $simpan['path'];
            $atribut['file_nama_asli'] = $simpan['nama_asli'];
            $atribut['file_mime'] = $simpan['mime'];
            $atribut['file_ukuran'] = $simpan['ukuran'];
        }

        Materi::query()->create($atribut);

        return redirect()->route('guru.materi.index', $penugasan)
            ->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    public function edit(Request $request, PenugasanMengajar $penugasan, Materi $materi): View
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($materi->penugasan_mengajar_id !== $penugasan->id, 404);
        $penugasan->load(['kelas', 'mataPelajaran']);

        return view('guru.materi.edit', compact('penugasan', 'materi'));
    }

    public function update(StoreMateriRequest $request, PenugasanMengajar $penugasan, Materi $materi): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($materi->penugasan_mengajar_id !== $penugasan->id, 404);

        $data = $request->validated();
        $isFile = $data['tipe'] === TipeMateri::File->value;
        $fileLama = $materi->file_path;

        $atribut = [
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'tipe' => $data['tipe'],
            'is_published' => (bool) ($data['is_published'] ?? false),
            'url' => $isFile ? null : ($data['url'] ?? null),
        ];

        if ($isFile && $request->hasFile('file_materi')) {
            $simpan = $this->berkasService->simpan($request->file('file_materi'), 'materi', 'private');
            $atribut['file_path'] = $simpan['path'];
            $atribut['file_nama_asli'] = $simpan['nama_asli'];
            $atribut['file_mime'] = $simpan['mime'];
            $atribut['file_ukuran'] = $simpan['ukuran'];
        } elseif (! $isFile) {
            $atribut['file_path'] = null;
            $atribut['file_nama_asli'] = null;
            $atribut['file_mime'] = null;
            $atribut['file_ukuran'] = null;
        }

        $materi->update($atribut);

        if ($fileLama && (($isFile && $request->hasFile('file_materi')) || ! $isFile)) {
            $this->berkasService->hapus($fileLama, 'private');
        }

        return redirect()->route('guru.materi.index', $penugasan)
            ->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroy(Request $request, PenugasanMengajar $penugasan, Materi $materi): RedirectResponse
    {
        $this->pastikanMilikGuru($request, $penugasan);
        abort_if($materi->penugasan_mengajar_id !== $penugasan->id, 404);

        $fileLama = $materi->file_path;
        $materi->delete();
        $this->berkasService->hapus($fileLama, 'private');

        return redirect()->route('guru.materi.index', $penugasan)
            ->with('success', 'Materi pembelajaran berhasil dihapus.');
    }

    private function pastikanMilikGuru(Request $request, PenugasanMengajar $penugasan): void
    {
        $pegawai = $request->user()?->pegawai;
        if (! $pegawai || $penugasan->pegawai_id !== $pegawai->id) {
            abort(404);
        }
    }
}

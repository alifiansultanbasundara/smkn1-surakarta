<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJurusanRequest;
use App\Models\Jurusan;
use App\Services\BerkasService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function __construct(private BerkasService $berkasService) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $jurusanList = Jurusan::query()
            ->withCount(['kelas', 'mataPelajaran'])
            ->search($q)
            ->orderBy('nama')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.jurusan.index', compact('jurusanList', 'q'));
    }

    public function create(): View
    {
        return view('admin.jurusan.create');
    }

    public function store(StoreJurusanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kode'] = strtoupper(trim($data['kode']));
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->berkasService->simpan($request->file('gambar'), 'jurusan', 'public')['path'];
        }

        Jurusan::query()->create($data);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Kompetensi keahlian berhasil ditambahkan.');
    }

    public function edit(Jurusan $jurusan): View
    {
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(StoreJurusanRequest $request, Jurusan $jurusan): RedirectResponse
    {
        $data = $request->validated();
        $data['kode'] = strtoupper(trim($data['kode']));
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        $gambarLama = $jurusan->gambar;
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->berkasService->simpan($request->file('gambar'), 'jurusan', 'public')['path'];
        } else {
            unset($data['gambar']);
        }

        $jurusan->update($data);

        if ($request->hasFile('gambar') && $gambarLama) {
            $this->berkasService->hapus($gambarLama, 'public');
        }

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Kompetensi keahlian berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan): RedirectResponse
    {
        $jumlahKelas = $jurusan->kelas()->count();
        if ($jumlahKelas > 0) {
            return back()->with('error', "Jurusan tidak dapat dihapus karena masih dipakai oleh {$jumlahKelas} kelas.");
        }

        $jumlahMapel = $jurusan->mataPelajaran()->count();
        if ($jumlahMapel > 0) {
            return back()->with('error', "Jurusan tidak dapat dihapus karena masih dipakai oleh {$jumlahMapel} mata pelajaran.");
        }

        $jumlahLowongan = $jurusan->lowonganBkk()->count();
        if ($jumlahLowongan > 0) {
            return back()->with('error', "Jurusan tidak dapat dihapus karena masih tertaut pada {$jumlahLowongan} lowongan BKK.");
        }

        try {
            $jurusan->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Jurusan tidak dapat dihapus karena masih memiliki data terkait.');
            }
            throw $e;
        }

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Kompetensi keahlian berhasil dihapus.');
    }
}

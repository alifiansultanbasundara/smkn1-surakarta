<?php

namespace App\Http\Controllers\Admin;

use App\Enums\KelompokMapel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MataPelajaranRequest;
use App\Models\Jurusan;
use App\Models\MataPelajaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MataPelajaranController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kelompok = $request->query('kelompok');
        $validKelompok = array_column(KelompokMapel::cases(), 'value');

        $mapelList = MataPelajaran::query()
            ->with('jurusan')
            ->withCount('penugasanMengajar')
            ->search($q)
            ->when(in_array($kelompok, $validKelompok, true), fn ($query) => $query->where('kelompok', $kelompok))
            ->orderBy('nama')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.mata-pelajaran.index', compact('mapelList', 'q', 'kelompok'));
    }

    public function create(): View
    {
        $jurusanList = Jurusan::query()->orderBy('nama')->pluck('nama', 'id');

        return view('admin.mata-pelajaran.create', compact('jurusanList'));
    }

    public function store(MataPelajaranRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kode'] = strtoupper(trim($data['kode']));
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        if ($data['kelompok'] === KelompokMapel::Umum->value) {
            $data['jurusan_id'] = null;
        }

        MataPelajaran::query()->create($data);

        return redirect()->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mataPelajaran): View
    {
        $jurusanList = Jurusan::query()->orderBy('nama')->pluck('nama', 'id');

        return view('admin.mata-pelajaran.edit', compact('mataPelajaran', 'jurusanList'));
    }

    public function update(MataPelajaranRequest $request, MataPelajaran $mataPelajaran): RedirectResponse
    {
        $data = $request->validated();
        $data['kode'] = strtoupper(trim($data['kode']));
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        if ($data['kelompok'] === KelompokMapel::Umum->value) {
            $data['jurusan_id'] = null;
        }

        $mataPelajaran->update($data);

        return redirect()->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran): RedirectResponse
    {
        $jumlahPenugasan = $mataPelajaran->penugasanMengajar()->count();
        if ($jumlahPenugasan > 0) {
            return back()->with('error', "Mata pelajaran tidak dapat dihapus karena masih dipakai pada {$jumlahPenugasan} penugasan mengajar.");
        }

        try {
            $mataPelajaran->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan.');
            }
            throw $e;
        }

        return redirect()->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}

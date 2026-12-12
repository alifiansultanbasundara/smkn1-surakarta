<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MitraIndustriRequest;
use App\Models\MitraIndustri;
use App\Services\BerkasService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MitraIndustriController extends Controller
{
    public function __construct(private BerkasService $berkasService) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $mitraList = MitraIndustri::query()
            ->withCount('lowonganBkk')
            ->search($q)
            ->orderBy('nama')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.mitra-industri.index', compact('mitraList', 'q'));
    }

    public function create(): View
    {
        return view('admin.mitra-industri.create');
    }

    public function store(MitraIndustriRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->berkasService->simpan($request->file('logo'), 'mitra', 'public')['path'];
        }

        MitraIndustri::query()->create($data);

        return redirect()->route('admin.mitra-industri.index')
            ->with('success', 'Mitra industri berhasil ditambahkan.');
    }

    public function edit(MitraIndustri $mitraIndustri): View
    {
        return view('admin.mitra-industri.edit', compact('mitraIndustri'));
    }

    public function update(MitraIndustriRequest $request, MitraIndustri $mitraIndustri): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $logoLama = $mitraIndustri->logo;
        if ($request->hasFile('logo')) {
            $data['logo'] = $this->berkasService->simpan($request->file('logo'), 'mitra', 'public')['path'];
        } else {
            unset($data['logo']);
        }

        $mitraIndustri->update($data);

        if ($request->hasFile('logo') && $logoLama) {
            $this->berkasService->hapus($logoLama, 'public');
        }

        return redirect()->route('admin.mitra-industri.index')
            ->with('success', 'Mitra industri berhasil diperbarui.');
    }

    public function destroy(MitraIndustri $mitraIndustri): RedirectResponse
    {
        $jumlahLowongan = $mitraIndustri->lowonganBkk()->count();
        if ($jumlahLowongan > 0) {
            return back()->with('error', "Mitra industri tidak dapat dihapus karena masih memiliki {$jumlahLowongan} lowongan BKK.");
        }

        try {
            $logo = $mitraIndustri->logo;
            $mitraIndustri->delete();
            $this->berkasService->hapus($logo, 'public');
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Mitra industri tidak dapat dihapus karena masih digunakan.');
            }
            throw $e;
        }

        return redirect()->route('admin.mitra-industri.index')
            ->with('success', 'Mitra industri berhasil dihapus.');
    }
}

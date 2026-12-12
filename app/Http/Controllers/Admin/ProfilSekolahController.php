<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfilSekolahRequest;
use App\Models\ProfilSekolah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilSekolahController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $profilList = ProfilSekolah::query()
            ->search($q)
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.profil-sekolah.index', compact('profilList', 'q'));
    }

    public function create(): View
    {
        return view('admin.profil-sekolah.create');
    }

    public function store(ProfilSekolahRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        ProfilSekolah::query()->create($data);

        return redirect()->route('admin.profil-sekolah.index')
            ->with('success', 'Baris profil sekolah berhasil ditambahkan.');
    }

    public function edit(ProfilSekolah $profilSekolah): View
    {
        return view('admin.profil-sekolah.edit', compact('profilSekolah'));
    }

    public function update(ProfilSekolahRequest $request, ProfilSekolah $profilSekolah): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        $profilSekolah->update($data);

        return redirect()->route('admin.profil-sekolah.index')
            ->with('success', 'Baris profil sekolah berhasil diperbarui.');
    }

    public function destroy(ProfilSekolah $profilSekolah): RedirectResponse
    {
        $profilSekolah->delete();

        return redirect()->route('admin.profil-sekolah.index')
            ->with('success', 'Baris profil sekolah berhasil dihapus.');
    }
}

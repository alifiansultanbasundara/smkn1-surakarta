<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusLowongan;
use App\Enums\TipeLowongan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LowonganBkkRequest;
use App\Models\Jurusan;
use App\Models\LowonganBkk;
use App\Models\MitraIndustri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganBkkController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tipe = $request->query('tipe');
        $status = $request->query('status');

        $validTipes = array_column(TipeLowongan::cases(), 'value');
        $validStatus = array_column(StatusLowongan::cases(), 'value');

        $lowonganList = LowonganBkk::query()
            ->with(['mitraIndustri', 'jurusan'])
            ->search($q)
            ->when(in_array($tipe, $validTipes, true), fn ($query) => $query->where('tipe', $tipe))
            ->when(in_array($status, $validStatus, true), fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.lowongan-bkk.index', compact('lowonganList', 'q', 'tipe', 'status'));
    }

    public function create(): View
    {
        $mitraList = MitraIndustri::query()->orderBy('nama')->pluck('nama', 'id');
        $jurusanList = Jurusan::query()->orderBy('nama')->pluck('nama', 'id');

        return view('admin.lowongan-bkk.create', compact('mitraList', 'jurusanList'));
    }

    public function store(LowonganBkkRequest $request): RedirectResponse
    {
        LowonganBkk::query()->create($request->validated());

        return redirect()->route('admin.lowongan-bkk.index')
            ->with('success', 'Lowongan BKK berhasil ditambahkan.');
    }

    public function edit(LowonganBkk $lowonganBkk): View
    {
        $mitraList = MitraIndustri::query()->orderBy('nama')->pluck('nama', 'id');
        $jurusanList = Jurusan::query()->orderBy('nama')->pluck('nama', 'id');

        return view('admin.lowongan-bkk.edit', compact('lowonganBkk', 'mitraList', 'jurusanList'));
    }

    public function update(LowonganBkkRequest $request, LowonganBkk $lowonganBkk): RedirectResponse
    {
        $lowonganBkk->update($request->validated());

        return redirect()->route('admin.lowongan-bkk.index')
            ->with('success', 'Lowongan BKK berhasil diperbarui.');
    }

    public function destroy(LowonganBkk $lowonganBkk): RedirectResponse
    {
        $lowonganBkk->delete();

        return redirect()->route('admin.lowongan-bkk.index')
            ->with('success', 'Lowongan BKK berhasil dihapus.');
    }
}

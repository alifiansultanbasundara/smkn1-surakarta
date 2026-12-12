<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TahunAjaranRequest;
use App\Models\TahunAjaran;
use App\Support\Helpers;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TahunAjaranController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $tahunAjaranList = TahunAjaran::query()
            ->withCount('kelas')
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', '%'.Helpers::escapeLike($q).'%'))
            ->orderByDesc('is_active')
            ->orderByDesc('nama')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.tahun-ajaran.index', compact('tahunAjaranList', 'q'));
    }

    public function create(): View
    {
        return view('admin.tahun-ajaran.create');
    }

    public function store(TahunAjaranRequest $request): RedirectResponse
    {
        TahunAjaran::query()->create($request->validated());

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function edit(TahunAjaran $tahunAjaran): View
    {
        return view('admin.tahun-ajaran.edit', compact('tahunAjaran'));
    }

    public function update(TahunAjaranRequest $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $tahunAjaran->update($request->validated());

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function aktifkan(TahunAjaran $tahunAjaran): RedirectResponse
    {
        DB::transaction(function () use ($tahunAjaran): void {
            TahunAjaran::query()->update(['is_active' => false]);
            $tahunAjaran->update(['is_active' => true]);
        });

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', "Tahun ajaran {$tahunAjaran->labelLengkap()} sekarang aktif.");
    }

    public function destroy(TahunAjaran $tahunAjaran): RedirectResponse
    {
        if ($tahunAjaran->is_active) {
            return back()->with('error', 'Tahun ajaran yang sedang aktif tidak dapat dihapus.');
        }

        $jumlahKelas = $tahunAjaran->kelas()->count();
        if ($jumlahKelas > 0) {
            return back()->with('error', "Tahun ajaran tidak dapat dihapus karena masih dipakai oleh {$jumlahKelas} kelas.");
        }

        try {
            $tahunAjaran->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Tahun ajaran tidak dapat dihapus karena masih memiliki data terkait.');
            }
            throw $e;
        }

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}

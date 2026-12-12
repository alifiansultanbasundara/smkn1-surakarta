<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TipeGaleri;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGaleriRequest;
use App\Http\Requests\Admin\UpdateGaleriRequest;
use App\Models\Galeri;
use App\Services\BerkasService;
use App\Support\Helpers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function __construct(private BerkasService $berkasService) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tipe = $request->query('tipe');
        $validTipes = array_column(TipeGaleri::cases(), 'value');

        $galeriList = Galeri::query()
            ->search($q)
            ->when(in_array($tipe, $validTipes, true), fn ($query) => $query->where('tipe', $tipe))
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.galeri.index', compact('galeriList', 'q', 'tipe'));
    }

    public function create(): View
    {
        return view('admin.galeri.create');
    }

    public function store(StoreGaleriRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isFoto = $validated['tipe'] === TipeGaleri::Foto->value;

        $galeri = new Galeri([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kategori' => $validated['kategori'] ?? 'Kegiatan',
            'tipe' => $validated['tipe'],
            'file_path' => $isFoto && $request->hasFile('file_foto')
                ? $this->berkasService->simpan($request->file('file_foto'), 'galeri', 'public')['path']
                : null,
            'youtube_id' => $isFoto ? null : Helpers::ekstrakYoutubeId($validated['youtube_url'] ?? ''),
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'is_published' => (bool) ($validated['is_published'] ?? false),
        ]);
        $galeri->diunggah_oleh = $request->user()?->id;
        $galeri->save();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil disimpan.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(UpdateGaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $validated = $request->validated();
        $isFoto = $validated['tipe'] === TipeGaleri::Foto->value;
        $fileLama = $galeri->file_path;
        $fileBaru = $fileLama;

        if ($isFoto && $request->hasFile('file_foto')) {
            $fileBaru = $this->berkasService->simpan($request->file('file_foto'), 'galeri', 'public')['path'];
        } elseif (! $isFoto) {
            $fileBaru = null;
        }

        $galeri->update([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kategori' => $validated['kategori'] ?? 'Kegiatan',
            'tipe' => $validated['tipe'],
            'file_path' => $fileBaru,
            'youtube_id' => $isFoto ? null : Helpers::ekstrakYoutubeId($validated['youtube_url'] ?? ''),
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'is_published' => (bool) ($validated['is_published'] ?? false),
        ]);

        if ($fileLama && $fileLama !== $fileBaru) {
            $this->berkasService->hapus($fileLama, 'public');
        }

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $fileLama = $galeri->file_path;
        $galeri->delete();
        $this->berkasService->hapus($fileLama, 'public');

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil dihapus.');
    }
}

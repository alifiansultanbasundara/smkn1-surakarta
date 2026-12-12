<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusBerita;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBeritaRequest;
use App\Http\Requests\Admin\UpdateBeritaRequest;
use App\Models\Berita;
use App\Services\BerkasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __construct(private BerkasService $berkasService) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $validStatus = array_column(StatusBerita::cases(), 'value');

        $beritaList = Berita::query()
            ->with('penulis')
            ->search($q)
            ->when(in_array($status, $validStatus, true), fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.berita.index', compact('beritaList', 'q', 'status'));
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(StoreBeritaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->buatSlugUnik($data['judul']);
        $data['terbit_pada'] = $data['status'] === StatusBerita::Terbit->value
            ? ($data['terbit_pada'] ?? now())
            : $data['terbit_pada'];

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->berkasService->simpan($request->file('cover'), 'berita', 'public')['path'];
        }

        $berita = new Berita($data);
        $berita->penulis_id = $request->user()?->id;
        $berita->save();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(Berita $beritum): View
    {
        return view('admin.berita.edit', ['berita' => $beritum]);
    }

    public function update(UpdateBeritaRequest $request, Berita $beritum): RedirectResponse
    {
        $data = $request->validated();
        if ($beritum->judul !== $data['judul']) {
            $data['slug'] = $this->buatSlugUnik($data['judul'], $beritum->id);
        }

        if ($data['status'] === StatusBerita::Terbit->value && empty($data['terbit_pada'])) {
            $data['terbit_pada'] = $beritum->terbit_pada ?? now();
        }

        $coverLama = $beritum->cover;
        if ($request->hasFile('cover')) {
            $data['cover'] = $this->berkasService->simpan($request->file('cover'), 'berita', 'public')['path'];
        } else {
            unset($data['cover']);
        }

        $beritum->update($data);

        if ($request->hasFile('cover') && $coverLama) {
            $this->berkasService->hapus($coverLama, 'public');
        }

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $beritum): RedirectResponse
    {
        $beritum->delete();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function buatSlugUnik(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul) ?: 'berita';
        $slug = $dasar;
        $urutan = 2;

        while (Berita::withTrashed()
            ->where('slug', $slug)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->exists()) {
            $slug = $dasar.'-'.$urutan;
            $urutan++;
        }

        return $slug;
    }
}

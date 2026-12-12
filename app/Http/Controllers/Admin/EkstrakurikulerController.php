<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPendaftaranEkskul;
use App\Enums\TipePegawai;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEkstrakurikulerRequest;
use App\Models\Ekstrakurikuler;
use App\Models\Pegawai;
use App\Services\BerkasService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EkstrakurikulerController extends Controller
{
    public function __construct(private BerkasService $berkasService) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $ekskulList = Ekstrakurikuler::query()
            ->with('pembina')
            ->withCount([
                'pendaftaran as anggota_disetujui_count' => fn ($query) => $query->where('status', StatusPendaftaranEkskul::Disetujui),
            ])
            ->search($q)
            ->orderBy('nama')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.ekstrakurikuler.index', compact('ekskulList', 'q'));
    }

    public function create(): View
    {
        $pembinaList = Pegawai::query()
            ->where('tipe', TipePegawai::Guru)
            ->aktif()
            ->orderBy('nama_lengkap')
            ->pluck('nama_lengkap', 'id');

        return view('admin.ekstrakurikuler.create', compact('pembinaList'));
    }

    public function store(StoreEkstrakurikulerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->buatSlugUnik($data['nama']);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->berkasService->simpan($request->file('gambar'), 'ekskul', 'public')['path'];
        }

        Ekstrakurikuler::query()->create($data);

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function show(Ekstrakurikuler $ekstrakurikuler): View
    {
        $ekstrakurikuler->load('pembina');
        $anggotaDisetujui = $ekstrakurikuler->pendaftaran()
            ->with(['siswa.riwayatKelasAktif.kelas', 'tahunAjaran'])
            ->where('status', StatusPendaftaranEkskul::Disetujui)
            ->latest('diproses_pada')
            ->get();

        return view('admin.ekstrakurikuler.show', compact('ekstrakurikuler', 'anggotaDisetujui'));
    }

    public function edit(Ekstrakurikuler $ekstrakurikuler): View
    {
        $pembinaList = Pegawai::query()
            ->where('tipe', TipePegawai::Guru)
            ->aktif()
            ->orderBy('nama_lengkap')
            ->pluck('nama_lengkap', 'id');

        return view('admin.ekstrakurikuler.edit', compact('ekstrakurikuler', 'pembinaList'));
    }

    public function update(StoreEkstrakurikulerRequest $request, Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        $data = $request->validated();
        if ($ekstrakurikuler->nama !== $data['nama']) {
            $data['slug'] = $this->buatSlugUnik($data['nama'], $ekstrakurikuler->id);
        }
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $gambarLama = $ekstrakurikuler->gambar;
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->berkasService->simpan($request->file('gambar'), 'ekskul', 'public')['path'];
        } else {
            unset($data['gambar']);
        }

        $ekstrakurikuler->update($data);

        if ($request->hasFile('gambar') && $gambarLama) {
            $this->berkasService->hapus($gambarLama, 'public');
        }

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        $jumlahPendaftaran = $ekstrakurikuler->pendaftaran()->count();
        if ($jumlahPendaftaran > 0) {
            return back()->with('error', "Ekstrakurikuler tidak dapat dihapus karena memiliki {$jumlahPendaftaran} riwayat pendaftaran. Nonaktifkan saja bila tidak digunakan.");
        }

        try {
            $gambar = $ekstrakurikuler->gambar;
            $ekstrakurikuler->delete();
            $this->berkasService->hapus($gambar, 'public');
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Ekstrakurikuler masih terhubung dengan data lain.');
            }
            throw $e;
        }

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }

    private function buatSlugUnik(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama) ?: 'ekskul';
        $slug = $dasar;
        $urutan = 2;

        while (Ekstrakurikuler::query()
            ->where('slug', $slug)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->exists()) {
            $slug = $dasar.'-'.$urutan;
            $urutan++;
        }

        return $slug;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusSiswa;
use App\Enums\TipePegawai;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KelasRequest;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Pegawai;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Services\RiwayatKelasService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function __construct(private RiwayatKelasService $riwayatKelasService) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $jurusanId = $request->query('jurusan_id');

        $kelasList = Kelas::query()
            ->with(['tahunAjaran', 'jurusan', 'waliKelas'])
            ->withCount(['riwayatAktif', 'penugasanMengajar'])
            ->search($q)
            ->when($jurusanId, fn ($query) => $query->where('jurusan_id', (int) $jurusanId))
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        $jurusanList = Jurusan::query()->orderBy('nama')->pluck('nama', 'id');

        return view('admin.kelas.index', compact('kelasList', 'jurusanList', 'q', 'jurusanId'));
    }

    public function create(): View
    {
        return view('admin.kelas.create', $this->dataForm());
    }

    public function store(KelasRequest $request): RedirectResponse
    {
        Kelas::query()->create($request->validated());

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kela): View
    {
        $kela->load([
            'tahunAjaran',
            'jurusan',
            'waliKelas',
            'riwayatAktif.siswa',
            'penugasanMengajar.pegawai',
            'penugasanMengajar.mataPelajaran',
        ]);

        $siswaTersedia = Siswa::query()
            ->where('status', StatusSiswa::Aktif)
            ->whereDoesntHave('riwayatKelasAktif', fn ($q) => $q->where('kelas_id', $kela->id))
            ->orderBy('nama_lengkap')
            ->get()
            ->mapWithKeys(fn (Siswa $s) => [$s->id => "{$s->nis} - {$s->nama_lengkap}"])
            ->all();

        return view('admin.kelas.show', [
            'kelas' => $kela,
            'siswaTersedia' => $siswaTersedia,
        ]);
    }

    public function tambahSiswa(Request $request, Kelas $kela): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
        ], [
            'siswa_id.required' => 'Pilih siswa terlebih dahulu.',
        ]);

        $siswa = Siswa::query()->findOrFail((int) $validated['siswa_id']);
        $this->riwayatKelasService->pindahkan($siswa, $kela);

        return redirect()->route('admin.kelas.show', $kela)
            ->with('success', "Siswa {$siswa->nama_lengkap} berhasil ditempatkan di kelas {$kela->nama}.");
    }

    public function edit(Kelas $kela): View
    {
        return view('admin.kelas.edit', array_merge(['kelas' => $kela], $this->dataForm()));
    }

    public function update(KelasRequest $request, Kelas $kela): RedirectResponse
    {
        $kela->update($request->validated());

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela): RedirectResponse
    {
        $jumlahAnggota = $kela->riwayatKelasSiswa()->count();
        if ($jumlahAnggota > 0) {
            return back()->with('error', "Kelas tidak dapat dihapus karena masih memiliki {$jumlahAnggota} riwayat anggota siswa.");
        }

        $jumlahPenugasan = $kela->penugasanMengajar()->count();
        if ($jumlahPenugasan > 0) {
            return back()->with('error', "Kelas tidak dapat dihapus karena masih dipakai oleh {$jumlahPenugasan} penugasan mengajar.");
        }

        try {
            $kela->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Kelas tidak dapat dihapus karena masih digunakan.');
            }
            throw $e;
        }

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function dataForm(): array
    {
        return [
            'tahunAjaranList' => TahunAjaran::query()->orderByDesc('is_active')->orderByDesc('nama')->get()->mapWithKeys(fn (TahunAjaran $ta) => [$ta->id => $ta->labelLengkap()])->all(),
            'jurusanList' => Jurusan::query()->orderBy('nama')->pluck('nama', 'id')->all(),
            'guruList' => Pegawai::query()->where('tipe', TipePegawai::Guru)->aktif()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id')->all(),
        ];
    }
}

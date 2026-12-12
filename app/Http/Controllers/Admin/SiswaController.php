<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSiswaRequest;
use App\Http\Requests\Admin\UpdateSiswaRequest;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Services\AkunService;
use App\Services\BerkasService;
use App\Services\RiwayatKelasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function __construct(
        private AkunService $akunService,
        private RiwayatKelasService $riwayatKelasService,
        private BerkasService $berkasService,
    ) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kelasId = $request->query('kelas_id');
        $jurusanId = $request->query('jurusan_id');
        $status = $request->query('status');
        $validStatus = array_column(StatusSiswa::cases(), 'value');

        $siswaList = Siswa::query()
            ->with(['user', 'riwayatKelasAktif.kelas.jurusan'])
            ->search($q)
            ->when(in_array($status, $validStatus, true), fn ($query) => $query->where('status', $status))
            ->when($kelasId, fn ($query) => $query->whereHas('riwayatKelasAktif', fn ($rq) => $rq->where('kelas_id', (int) $kelasId)))
            ->when($jurusanId, fn ($query) => $query->whereHas('riwayatKelasAktif.kelas', fn ($kq) => $kq->where('jurusan_id', (int) $jurusanId)))
            ->orderBy('nama_lengkap')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        $kelasList = Kelas::query()->orderBy('nama')->pluck('nama', 'id');
        $jurusanList = Jurusan::query()->orderBy('nama')->pluck('nama', 'id');

        return view('admin.siswa.index', compact('siswaList', 'kelasList', 'jurusanList', 'q', 'kelasId', 'jurusanId', 'status'));
    }

    public function create(): View
    {
        $kelasList = Kelas::query()
            ->with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get()
            ->mapWithKeys(fn (Kelas $k) => [$k->id => "{$k->nama} ({$k->tahunAjaran?->nama})"])
            ->all();

        return view('admin.siswa.create', compact('kelasList'));
    }

    public function store(StoreSiswaRequest $request): RedirectResponse
    {
        $hasil = $this->akunService->buatSiswa(
            $request->validated(),
            $request->file('foto')
        );

        return redirect()->route('admin.siswa.index')
            ->with('success', "Siswa {$hasil['siswa']->nama_lengkap} berhasil didaftarkan dan ditempatkan di kelas.")
            ->with('password_sementara', [
                'username' => $hasil['siswa']->nis,
                'password' => $hasil['password_sementara'],
            ]);
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load(['user', 'riwayatKelas.kelas.jurusan', 'riwayatKelas.tahunAjaran']);

        $kelasList = Kelas::query()
            ->with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get()
            ->mapWithKeys(fn (Kelas $k) => [$k->id => "{$k->nama} ({$k->tahunAjaran?->labelLengkap()})"])
            ->all();

        return view('admin.siswa.show', compact('siswa', 'kelasList'));
    }

    public function edit(Siswa $siswa): View
    {
        return view('admin.siswa.edit', compact('siswa'));
    }

    public function update(UpdateSiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $data = $request->validated();
        $fotoLama = $siswa->foto;
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->berkasService->simpan($request->file('foto'), 'siswa', 'public')['path'];
        } else {
            unset($data['foto']);
        }

        DB::transaction(function () use ($siswa, $data): void {
            $siswa->update($data);

            $siswa->user->update([
                'username' => $data['nis'],
                'name' => $data['nama_lengkap'],
            ]);
            $siswa->user->forceFill([
                'is_active' => $data['status'] === StatusSiswa::Aktif->value,
            ])->save();
        });

        if ($request->hasFile('foto') && $fotoLama) {
            $this->berkasService->hapus($fotoLama, 'public');
        }

        return redirect()->route('admin.siswa.show', $siswa)
            ->with('success', 'Biodata siswa berhasil diperbarui.');
    }

    public function pindahKelas(Request $request, Siswa $siswa): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'tanggal_mulai' => ['nullable', 'date'],
        ], [
            'kelas_id.required' => 'Kelas tujuan wajib dipilih.',
        ]);

        $kelasBaru = Kelas::query()->findOrFail((int) $validated['kelas_id']);
        $this->riwayatKelasService->pindahkan($siswa, $kelasBaru, $validated['tanggal_mulai'] ?? null);

        return redirect()->route('admin.siswa.show', $siswa)
            ->with('success', "Siswa berhasil dipindahkan ke kelas {$kelasBaru->nama}.");
    }

    public function resetPassword(Siswa $siswa): RedirectResponse
    {
        $passwordBaru = $this->akunService->resetPassword($siswa->user);

        return back()
            ->with('success', "Password akun siswa {$siswa->nama_lengkap} berhasil disetel ulang.")
            ->with('password_sementara', [
                'username' => $siswa->user->username,
                'password' => $passwordBaru,
            ]);
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        DB::transaction(function () use ($siswa): void {
            $siswa->user->forceFill(['is_active' => false])->save();
            $siswa->delete();
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa diarsipkan (soft delete) dan akun dinonaktifkan.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TipePegawai;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePegawaiRequest;
use App\Http\Requests\Admin\UpdatePegawaiRequest;
use App\Models\Pegawai;
use App\Services\AkunService;
use App\Services\BerkasService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function __construct(
        private AkunService $akunService,
        private BerkasService $berkasService,
    ) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tipe = $request->query('tipe');
        $validTipes = array_column(TipePegawai::cases(), 'value');

        $pegawaiList = Pegawai::query()
            ->with(['user', 'penugasanMengajar.mataPelajaran', 'penugasanMengajar.kelas'])
            ->search($q)
            ->when(in_array($tipe, $validTipes, true), fn ($query) => $query->where('tipe', $tipe))
            ->orderBy('nama_lengkap')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.pegawai.index', compact('pegawaiList', 'q', 'tipe'));
    }

    public function create(): View
    {
        return view('admin.pegawai.create');
    }

    public function store(StorePegawaiRequest $request): RedirectResponse
    {
        $hasil = $this->akunService->buatPegawai(
            $request->validated(),
            $request->file('foto')
        );

        $redirect = redirect()->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');

        if ($hasil['password_sementara']) {
            $redirect->with('password_sementara', [
                'username' => $hasil['pegawai']->nip,
                'password' => $hasil['password_sementara'],
            ]);
        }

        return $redirect;
    }

    public function show(Pegawai $pegawai): View
    {
        $pegawai->load([
            'user',
            'penugasanMengajar.kelas.jurusan',
            'penugasanMengajar.mataPelajaran',
            'kelasWali',
            'ekstrakurikulerBinaan',
        ]);

        return view('admin.pegawai.show', compact('pegawai'));
    }

    public function edit(Pegawai $pegawai): View
    {
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function update(UpdatePegawaiRequest $request, Pegawai $pegawai): RedirectResponse
    {
        $data = $request->validated();
        $data['status_aktif'] = (bool) ($data['status_aktif'] ?? false);

        if ($pegawai->tipe === TipePegawai::Guru && $data['tipe'] === TipePegawai::Karyawan->value) {
            $jumlahPenugasan = $pegawai->penugasanMengajar()->count();
            if ($jumlahPenugasan > 0) {
                return back()->withInput()->with('error', "Tipe tidak dapat diubah menjadi karyawan karena masih mengampu {$jumlahPenugasan} penugasan mengajar.");
            }
        }

        $fotoLama = $pegawai->foto;
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->berkasService->simpan($request->file('foto'), 'pegawai', 'public')['path'];
        } else {
            unset($data['foto']);
        }

        $passwordBaru = null;

        DB::transaction(function () use ($pegawai, $data, &$passwordBaru): void {
            $pegawai->update($data);

            if ($pegawai->user) {
                $pegawai->user->update([
                    'username' => $data['nip'],
                    'name' => $data['nama_lengkap'],
                    'email' => $data['email'] ?? null,
                ]);
                $pegawai->user->forceFill([
                    'is_active' => $data['tipe'] === TipePegawai::Guru->value && $data['status_aktif'],
                ])->save();
            } elseif ($data['tipe'] === TipePegawai::Guru->value) {
                $passwordBaru = $this->akunService->buatAkunUntukGuru($pegawai);
            }
        });

        if ($request->hasFile('foto') && $fotoLama) {
            $this->berkasService->hapus($fotoLama, 'public');
        }

        $redirect = redirect()->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');

        if ($passwordBaru) {
            $redirect->with('password_sementara', [
                'username' => $pegawai->nip,
                'password' => $passwordBaru,
            ]);
        }

        return $redirect;
    }

    public function resetPassword(Pegawai $pegawai): RedirectResponse
    {
        if (! $pegawai->user) {
            return back()->with('error', 'Pegawai ini tidak memiliki akun login.');
        }

        $passwordBaru = $this->akunService->resetPassword($pegawai->user);

        return back()
            ->with('success', "Password akun {$pegawai->nama_lengkap} berhasil disetel ulang.")
            ->with('password_sementara', [
                'username' => $pegawai->user->username,
                'password' => $passwordBaru,
            ]);
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $jumlahPenugasan = $pegawai->penugasanMengajar()->count();
        if ($jumlahPenugasan > 0) {
            return back()->with('error', "Pegawai tidak dapat dihapus karena masih mengampu {$jumlahPenugasan} penugasan mengajar.");
        }

        $jumlahWali = $pegawai->kelasWali()->count();
        if ($jumlahWali > 0) {
            return back()->with('error', "Pegawai tidak dapat dihapus karena masih menjadi wali untuk {$jumlahWali} kelas.");
        }

        $jumlahEkskul = $pegawai->ekstrakurikulerBinaan()->where('is_active', true)->count();
        if ($jumlahEkskul > 0) {
            return back()->with('error', "Pegawai tidak dapat dihapus karena masih membina {$jumlahEkskul} ekstrakurikuler aktif.");
        }

        try {
            DB::transaction(function () use ($pegawai): void {
                if ($pegawai->user) {
                    $pegawai->user->forceFill(['is_active' => false])->save();
                }
                $pegawai->delete();
            });
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Pegawai tidak dapat dihapus karena masih terhubung dengan data akademik.');
            }
            throw $e;
        }

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Pegawai berhasil dinonaktifkan dan dihapus.');
    }
}

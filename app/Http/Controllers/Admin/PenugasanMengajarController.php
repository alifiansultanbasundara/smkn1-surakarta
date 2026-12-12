<?php

namespace App\Http\Controllers\Admin;

use App\Enums\HariSekolah;
use App\Enums\TipePegawai;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJadwalRequest;
use App\Http\Requests\Admin\StorePenugasanRequest;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PenugasanMengajar;
use App\Services\JadwalService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenugasanMengajarController extends Controller
{
    public function __construct(private JadwalService $jadwalService) {}

    public function index(Request $request): View
    {
        $pegawaiId = $request->query('pegawai_id');
        $kelasId = $request->query('kelas_id');
        $mapelId = $request->query('mata_pelajaran_id');

        $penugasanList = PenugasanMengajar::query()
            ->with(['pegawai', 'kelas.jurusan', 'mataPelajaran', 'jadwalPelajaran'])
            ->when($pegawaiId, fn ($q) => $q->where('pegawai_id', (int) $pegawaiId))
            ->when($kelasId, fn ($q) => $q->where('kelas_id', (int) $kelasId))
            ->when($mapelId, fn ($q) => $q->where('mata_pelajaran_id', (int) $mapelId))
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        return view('admin.penugasan-mengajar.index', [
            'penugasanList' => $penugasanList,
            'guruList' => Pegawai::query()->where('tipe', TipePegawai::Guru)->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id'),
            'kelasList' => Kelas::query()->orderBy('nama')->pluck('nama', 'id'),
            'mapelList' => MataPelajaran::query()->orderBy('nama')->pluck('nama', 'id'),
            'pegawaiId' => $pegawaiId,
            'kelasId' => $kelasId,
            'mapelId' => $mapelId,
        ]);
    }

    public function create(): View
    {
        return view('admin.penugasan-mengajar.create', $this->dataForm());
    }

    public function store(StorePenugasanRequest $request): RedirectResponse
    {
        $penugasan = PenugasanMengajar::query()->create($request->validated());

        return redirect()->route('admin.penugasan-mengajar.show', $penugasan)
            ->with('success', 'Penugasan mengajar berhasil dibuat. Silakan atur jadwal pelajaran.');
    }

    public function show(PenugasanMengajar $penugasanMengajar): View
    {
        $penugasanMengajar->load(['pegawai', 'kelas.jurusan', 'mataPelajaran', 'jadwalPelajaran']);

        return view('admin.penugasan-mengajar.show', ['penugasan' => $penugasanMengajar]);
    }

    public function edit(PenugasanMengajar $penugasanMengajar): View
    {
        return view('admin.penugasan-mengajar.edit', array_merge(
            ['penugasan' => $penugasanMengajar],
            $this->dataForm()
        ));
    }

    public function update(StorePenugasanRequest $request, PenugasanMengajar $penugasanMengajar): RedirectResponse
    {
        $penugasanMengajar->update($request->validated());

        return redirect()->route('admin.penugasan-mengajar.show', $penugasanMengajar)
            ->with('success', 'Penugasan mengajar berhasil diperbarui.');
    }

    public function destroy(PenugasanMengajar $penugasanMengajar): RedirectResponse
    {
        $jumlahData = $penugasanMengajar->penilaian()->count()
            + $penugasanMengajar->materi()->count()
            + $penugasanMengajar->tugas()->count()
            + $penugasanMengajar->presensiSesi()->count();

        if ($jumlahData > 0) {
            return back()->with('error', "Penugasan tidak dapat dihapus karena sudah memiliki {$jumlahData} data penilaian/materi/tugas/presensi. Gunakan Edit untuk mengganti guru.");
        }

        try {
            $penugasanMengajar->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'Penugasan tidak dapat dihapus karena masih digunakan.');
            }
            throw $e;
        }

        return redirect()->route('admin.penugasan-mengajar.index')
            ->with('success', 'Penugasan mengajar berhasil dihapus.');
    }

    public function storeJadwal(StoreJadwalRequest $request, PenugasanMengajar $penugasanMengajar): RedirectResponse
    {
        $data = $request->validated();
        $hari = HariSekolah::from($data['hari']);

        $pesanBentrok = $this->jadwalService->adaBentrok(
            $penugasanMengajar,
            $hari,
            $data['jam_mulai'],
            $data['jam_selesai']
        );

        if ($pesanBentrok !== null) {
            return back()->withInput()->with('error', $pesanBentrok);
        }

        $penugasanMengajar->jadwalPelajaran()->create($data);

        return redirect()->route('admin.penugasan-mengajar.show', $penugasanMengajar)
            ->with('success', 'Slot jadwal berhasil ditambahkan.');
    }

    public function destroyJadwal(PenugasanMengajar $penugasanMengajar, JadwalPelajaran $jadwal): RedirectResponse
    {
        if ($jadwal->penugasan_mengajar_id !== $penugasanMengajar->id) {
            abort(404);
        }

        $jadwal->delete();

        return redirect()->route('admin.penugasan-mengajar.show', $penugasanMengajar)
            ->with('success', 'Slot jadwal berhasil dihapus.');
    }

    public function jadwalMingguan(Request $request): View
    {
        $kelasId = $request->query('kelas_id');
        $pegawaiId = $request->query('pegawai_id');

        $jadwalList = JadwalPelajaran::query()
            ->with(['penugasanMengajar.kelas', 'penugasanMengajar.mataPelajaran', 'penugasanMengajar.pegawai'])
            ->when($kelasId, fn ($q) => $q->whereHas('penugasanMengajar', fn ($pq) => $pq->where('kelas_id', (int) $kelasId)))
            ->when($pegawaiId, fn ($q) => $q->whereHas('penugasanMengajar', fn ($pq) => $pq->where('pegawai_id', (int) $pegawaiId)))
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy(fn (JadwalPelajaran $j) => $j->hari->value);

        return view('admin.penugasan-mengajar.jadwal-mingguan', [
            'jadwalPerHari' => $jadwalList,
            'kelasList' => Kelas::query()->orderBy('nama')->pluck('nama', 'id'),
            'guruList' => Pegawai::query()->where('tipe', TipePegawai::Guru)->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id'),
            'kelasId' => $kelasId,
            'pegawaiId' => $pegawaiId,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dataForm(): array
    {
        return [
            'guruList' => Pegawai::query()->where('tipe', TipePegawai::Guru)->aktif()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id')->all(),
            'kelasList' => Kelas::query()->with('jurusan')->orderBy('nama')->get()->mapWithKeys(fn (Kelas $k) => [$k->id => "{$k->nama} ({$k->jurusan?->singkatan})"])->all(),
            'mapelList' => MataPelajaran::query()->aktif()->with('jurusan')->orderBy('nama')->get()->mapWithKeys(fn (MataPelajaran $m) => [$m->id => $m->nama.($m->jurusan ? " [{$m->jurusan->singkatan}]" : ' [Umum]')])->all(),
        ];
    }
}

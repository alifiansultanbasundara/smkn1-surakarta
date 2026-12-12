<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\PenugasanMengajar;
use App\Models\RiwayatKelasSiswa;
use App\Models\TahunAjaran;
use App\Services\NilaiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function __construct(private NilaiService $nilaiService) {}

    public function index(Request $request): View
    {
        $siswa = $request->user()?->siswa;
        if (! $siswa) {
            return view('siswa.tanpa-profil');
        }

        $riwayatList = RiwayatKelasSiswa::query()
            ->with(['kelas', 'tahunAjaran'])
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('is_current')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $tahunAjaranDipilihId = (int) ($request->query('tahun_ajaran_id')
            ?: ($riwayatList->firstWhere('is_current', true)?->tahun_ajaran_id ?? TahunAjaran::aktifSekarang()?->id));

        $riwayatTerpilih = $riwayatList->firstWhere('tahun_ajaran_id', $tahunAjaranDipilihId);
        $kkm = $this->nilaiService->kkmAktif();

        $transkrip = [];
        $daftarNilaiAkhir = [];

        if ($riwayatTerpilih) {
            $penugasanList = PenugasanMengajar::query()
                ->with(['mataPelajaran', 'pegawai'])
                ->where('kelas_id', $riwayatTerpilih->kelas_id)
                ->get();

            $nilaiSemua = Nilai::query()
                ->with('penilaian')
                ->where('siswa_id', $siswa->id)
                ->whereHas('penilaian', fn ($q) => $q->whereIn('penugasan_mengajar_id', $penugasanList->pluck('id')))
                ->get()
                ->groupBy(fn (Nilai $n) => $n->penilaian->penugasan_mengajar_id);

            foreach ($penugasanList as $pm) {
                $rincian = $nilaiSemua->get($pm->id, collect())
                    ->sortBy(fn (Nilai $n) => $n->penilaian->tanggal)
                    ->values();
                $hasil = $this->nilaiService->hitungNilaiAkhir($pm, $siswa, $rincian);

                if ($hasil['nilai_akhir'] !== null) {
                    $daftarNilaiAkhir[] = $hasil['nilai_akhir'];
                }

                $transkrip[] = [
                    'penugasan' => $pm,
                    'hasil' => $hasil,
                    'rincian' => $rincian,
                ];
            }
        }

        $rataKeseluruhan = ! empty($daftarNilaiAkhir)
            ? round(array_sum($daftarNilaiAkhir) / count($daftarNilaiAkhir), 2)
            : null;

        return view('siswa.nilai.index', compact(
            'siswa',
            'riwayatList',
            'riwayatTerpilih',
            'tahunAjaranDipilihId',
            'transkrip',
            'rataKeseluruhan',
            'kkm',
        ));
    }
}

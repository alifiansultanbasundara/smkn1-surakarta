<?php

namespace Tests\Unit;

use App\Enums\JenisNilai;
use App\Enums\KelompokMapel;
use App\Enums\Semester;
use App\Enums\TipePegawai;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pegawai;
use App\Models\Penilaian;
use App\Models\PenugasanMengajar;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Services\NilaiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NilaiServiceTest extends TestCase
{
    use RefreshDatabase;

    private function buatPenugasanDanSiswa(): array
    {
        $ta = TahunAjaran::query()->create([
            'nama' => '2026/2027',
            'semester' => Semester::Ganjil,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
            'is_active' => true,
        ]);
        $jurusan = Jurusan::query()->create([
            'kode' => 'TJKT',
            'nama' => 'TJKT',
            'singkatan' => 'TJKT',
            'deskripsi' => '-',
            'is_published' => true,
        ]);
        $kelas = Kelas::query()->create([
            'tahun_ajaran_id' => $ta->id,
            'jurusan_id' => $jurusan->id,
            'tingkat' => 10,
            'nama' => 'X TJKT 1',
        ]);
        $guru = Pegawai::query()->create([
            'nip' => '99990100',
            'nama_lengkap' => 'Guru Uji',
            'tipe' => TipePegawai::Guru,
            'jabatan' => 'Guru',
            'jenis_kelamin' => 'L',
            'status_aktif' => true,
        ]);
        $mapel = MataPelajaran::query()->create([
            'kode' => 'INF',
            'nama' => 'Informatika',
            'kelompok' => KelompokMapel::Umum,
            'is_active' => true,
        ]);
        $penugasan = PenugasanMengajar::query()->create([
            'pegawai_id' => $guru->id,
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => $mapel->id,
        ]);
        $siswa = Siswa::factory()->create();

        return [$penugasan, $siswa];
    }

    public function test_hitung_nilai_akhir_with_all_components(): void
    {
        [$penugasan, $siswa] = $this->buatPenugasanDanSiswa();

        $pTugas = Penilaian::query()->create(['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Tugas, 'urutan' => 1, 'judul' => 'T1', 'tanggal' => today()]);
        $pUh = Penilaian::query()->create(['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::UlanganHarian, 'urutan' => 1, 'judul' => 'UH1', 'tanggal' => today()]);
        $pUts = Penilaian::query()->create(['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Uts, 'urutan' => 1, 'judul' => 'UTS', 'tanggal' => today()]);
        $pUas = Penilaian::query()->create(['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Uas, 'urutan' => 1, 'judul' => 'UAS', 'tanggal' => today()]);

        Nilai::query()->create(['penilaian_id' => $pTugas->id, 'siswa_id' => $siswa->id, 'skor' => 80]);
        Nilai::query()->create(['penilaian_id' => $pUh->id, 'siswa_id' => $siswa->id, 'skor' => 90]);
        Nilai::query()->create(['penilaian_id' => $pUts->id, 'siswa_id' => $siswa->id, 'skor' => 70]);
        Nilai::query()->create(['penilaian_id' => $pUas->id, 'siswa_id' => $siswa->id, 'skor' => 60]);

        $service = app(NilaiService::class);
        $hasil = $service->hitungNilaiAkhir($penugasan, $siswa);

        $this->assertSame(73.0, $hasil['nilai_akhir']);
        $this->assertSame('C', $hasil['predikat']);
        $this->assertFalse($hasil['lulus_kkm']);
    }

    public function test_hitung_nilai_akhir_renormalizes_weights_when_some_jenis_missing(): void
    {
        [$penugasan, $siswa] = $this->buatPenugasanDanSiswa();

        $pTugas1 = Penilaian::query()->create(['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Tugas, 'urutan' => 1, 'judul' => 'T1', 'tanggal' => today()]);
        $pTugas2 = Penilaian::query()->create(['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Tugas, 'urutan' => 2, 'judul' => 'T2', 'tanggal' => today()]);
        $pUts = Penilaian::query()->create(['penugasan_mengajar_id' => $penugasan->id, 'jenis' => JenisNilai::Uts, 'urutan' => 1, 'judul' => 'UTS', 'tanggal' => today()]);

        Nilai::query()->create(['penilaian_id' => $pTugas1->id, 'siswa_id' => $siswa->id, 'skor' => 70]);
        Nilai::query()->create(['penilaian_id' => $pTugas2->id, 'siswa_id' => $siswa->id, 'skor' => 90]); // rata tugas = 80
        Nilai::query()->create(['penilaian_id' => $pUts->id, 'siswa_id' => $siswa->id, 'skor' => 90]);    // UTS = 90

        $service = app(NilaiService::class);
        $hasil = $service->hitungNilaiAkhir($penugasan, $siswa);

        // (20*80 + 30*90) / 50 = 4300 / 50 = 86.0
        $this->assertSame(80.0, $hasil['rata_per_jenis']['tugas']);
        $this->assertNull($hasil['rata_per_jenis']['ulangan_harian']);
        $this->assertSame(86.0, $hasil['nilai_akhir']);
        $this->assertSame('B', $hasil['predikat']);
        $this->assertTrue($hasil['lulus_kkm']);
    }
}

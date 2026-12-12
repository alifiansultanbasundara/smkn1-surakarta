<?php

namespace Tests\Feature;

use App\Enums\JenisNilai;
use App\Enums\KelompokMapel;
use App\Enums\Role;
use App\Enums\Semester;
use App\Enums\TipePegawai;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PenugasanMengajar;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NilaiFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_save_penilaian_and_non_class_student_is_rejected(): void
    {
        $ta = TahunAjaran::query()->create([
            'nama' => '2026/2027',
            'semester' => Semester::Ganjil,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
            'is_active' => true,
        ]);
        $jurusan = Jurusan::query()->create(['kode' => 'AKL', 'nama' => 'AKL', 'singkatan' => 'AKL', 'deskripsi' => '-', 'is_published' => true]);
        $kelas = Kelas::query()->create(['tahun_ajaran_id' => $ta->id, 'jurusan_id' => $jurusan->id, 'tingkat' => 10, 'nama' => 'X AKL 1']);
        $kelasLain = Kelas::query()->create(['tahun_ajaran_id' => $ta->id, 'jurusan_id' => $jurusan->id, 'tingkat' => 10, 'nama' => 'X AKL 2']);

        $userGuru = User::factory()->create(['role' => Role::Guru]);
        $guru = Pegawai::query()->create([
            'nip' => '99990201',
            'nama_lengkap' => 'Guru Nilai',
            'tipe' => TipePegawai::Guru,
            'jabatan' => 'Guru',
            'jenis_kelamin' => 'L',
            'status_aktif' => true,
        ]);
        $guru->user_id = $userGuru->id;
        $guru->save();

        $mapel = MataPelajaran::query()->create(['kode' => 'MTK', 'nama' => 'Matematika', 'kelompok' => KelompokMapel::Umum, 'is_active' => true]);
        $penugasan = PenugasanMengajar::query()->create(['pegawai_id' => $guru->id, 'kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mapel->id]);

        $siswaSah = Siswa::factory()->create(['nama_lengkap' => 'Siswa Kelas Sah']);
        RiwayatKelasSiswa::query()->create([
            'siswa_id' => $siswaSah->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $ta->id,
            'tanggal_mulai' => today(),
            'is_current' => true,
        ]);

        $siswaLuar = Siswa::factory()->create(['nama_lengkap' => 'Siswa Kelas Luar']);
        RiwayatKelasSiswa::query()->create([
            'siswa_id' => $siswaLuar->id,
            'kelas_id' => $kelasLain->id,
            'tahun_ajaran_id' => $ta->id,
            'tanggal_mulai' => today(),
            'is_current' => true,
        ]);

        // Siswa sah berhasil disimpan
        $this->actingAs($userGuru)
            ->post(route('guru.penilaian.store', $penugasan), [
                'jenis' => JenisNilai::Uts->value,
                'urutan' => 1,
                'judul' => 'UTS Ganjil',
                'tanggal' => today()->toDateString(),
                'skor' => [$siswaSah->id => 88.5],
            ])
            ->assertRedirect(route('guru.penilaian.index', $penugasan));

        $this->assertDatabaseHas('nilai', [
            'siswa_id' => $siswaSah->id,
            'skor' => 88.5,
        ]);

        // UTS kedua ditolak
        $this->actingAs($userGuru)
            ->post(route('guru.penilaian.store', $penugasan), [
                'jenis' => JenisNilai::Uts->value,
                'urutan' => 1,
                'judul' => 'UTS Kedua',
                'tanggal' => today()->toDateString(),
                'skor' => [$siswaSah->id => 90],
            ])
            ->assertSessionHasErrors('jenis');

        // Siswa luar kelas ditolak
        $this->actingAs($userGuru)
            ->post(route('guru.penilaian.store', $penugasan), [
                'jenis' => JenisNilai::Tugas->value,
                'urutan' => 1,
                'judul' => 'Tugas Luar',
                'tanggal' => today()->toDateString(),
                'skor' => [$siswaLuar->id => 90],
            ])
            ->assertSessionHasErrors('skor');
    }
}

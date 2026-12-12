<?php

namespace Tests\Feature;

use App\Enums\KelompokMapel;
use App\Enums\Semester;
use App\Enums\TipePegawai;
use App\Models\Ekstrakurikuler;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PendaftaranEkskul;
use App\Models\PenugasanMengajar;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HapusTerlindungiTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_referenced_master_records_returns_friendly_error_instead_of_500(): void
    {
        $admin = User::factory()->admin()->create();
        $ta = TahunAjaran::query()->create([
            'nama' => '2026/2027',
            'semester' => Semester::Ganjil,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
            'is_active' => true,
        ]);
        $jurusan = Jurusan::query()->create([
            'kode' => 'AKL',
            'nama' => 'Akuntansi Contoh',
            'singkatan' => 'AKL',
            'deskripsi' => 'Deskripsi',
            'is_published' => true,
        ]);
        $kelas = Kelas::query()->create([
            'tahun_ajaran_id' => $ta->id,
            'jurusan_id' => $jurusan->id,
            'tingkat' => 10,
            'nama' => 'X AKL 1',
        ]);
        $guru = Pegawai::query()->create([
            'nip' => '99997001',
            'nama_lengkap' => 'Guru Terpakai',
            'tipe' => TipePegawai::Guru,
            'jabatan' => 'Guru',
            'jenis_kelamin' => 'L',
            'status_aktif' => true,
        ]);
        $mapel = MataPelajaran::query()->create([
            'kode' => 'MTK',
            'nama' => 'Matematika',
            'kelompok' => KelompokMapel::Umum,
            'is_active' => true,
        ]);
        PenugasanMengajar::query()->create([
            'pegawai_id' => $guru->id,
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => $mapel->id,
        ]);

        $ekskul = Ekstrakurikuler::query()->create([
            'nama' => 'Pramuka',
            'slug' => 'pramuka',
            'deskripsi' => 'Pramuka',
            'is_active' => true,
        ]);
        $siswa = Siswa::factory()->create();
        $daftar = new PendaftaranEkskul([
            'ekstrakurikuler_id' => $ekskul->id,
            'tahun_ajaran_id' => $ta->id,
        ]);
        $daftar->siswa_id = $siswa->id;
        $daftar->save();

        $this->actingAs($admin)->delete(route('admin.jurusan.destroy', $jurusan))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)->delete(route('admin.kelas.destroy', $kelas))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)->delete(route('admin.pegawai.destroy', $guru))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)->delete(route('admin.mata-pelajaran.destroy', $mapel))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)->delete(route('admin.ekstrakurikuler.destroy', $ekskul))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jurusan', ['id' => $jurusan->id, 'deleted_at' => null]);
        $this->assertDatabaseHas('kelas', ['id' => $kelas->id]);
        $this->assertDatabaseHas('pegawai', ['id' => $guru->id, 'deleted_at' => null]);
        $this->assertDatabaseHas('mata_pelajaran', ['id' => $mapel->id]);
        $this->assertDatabaseHas('ekstrakurikuler', ['id' => $ekskul->id]);
    }
}

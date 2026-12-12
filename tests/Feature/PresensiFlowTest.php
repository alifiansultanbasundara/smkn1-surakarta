<?php

namespace Tests\Feature;

use App\Enums\KelompokMapel;
use App\Enums\Role;
use App\Enums\Semester;
use App\Enums\StatusPresensi;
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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PresensiFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_presensi_session_creation_rules_and_duplicate_rejection(): void
    {
        Storage::fake('private');

        $ta = TahunAjaran::query()->create([
            'nama' => '2026/2027',
            'semester' => Semester::Ganjil,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
            'is_active' => true,
        ]);
        $jurusan = Jurusan::query()->create(['kode' => 'PM', 'nama' => 'PM', 'singkatan' => 'PM', 'deskripsi' => '-', 'is_published' => true]);
        $kelas = Kelas::query()->create(['tahun_ajaran_id' => $ta->id, 'jurusan_id' => $jurusan->id, 'tingkat' => 10, 'nama' => 'X PM 1']);

        $userGuru = User::factory()->create(['role' => Role::Guru]);
        $guru = Pegawai::query()->create([
            'nip' => '99990202',
            'nama_lengkap' => 'Guru Presensi',
            'tipe' => TipePegawai::Guru,
            'jabatan' => 'Guru',
            'jenis_kelamin' => 'P',
            'status_aktif' => true,
        ]);
        $guru->user_id = $userGuru->id;
        $guru->save();

        $mapel = MataPelajaran::query()->create(['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'kelompok' => KelompokMapel::Umum, 'is_active' => true]);
        $penugasan = PenugasanMengajar::query()->create(['pegawai_id' => $guru->id, 'kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mapel->id]);

        $siswa = Siswa::factory()->create();
        RiwayatKelasSiswa::query()->create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $ta->id,
            'tanggal_mulai' => today(),
            'is_current' => true,
        ]);

        // Tanggal masa depan ditolak
        $this->actingAs($userGuru)
            ->post(route('guru.presensi.store', $penugasan), [
                'tanggal' => now()->addDay()->toDateString(),
                'pertemuan_ke' => 1,
                'status' => [$siswa->id => StatusPresensi::Hadir->value],
            ])
            ->assertSessionHasErrors('tanggal');

        // Upload bukti untuk status Hadir ditolak
        $this->actingAs($userGuru)
            ->post(route('guru.presensi.store', $penugasan), [
                'tanggal' => today()->toDateString(),
                'pertemuan_ke' => 1,
                'status' => [$siswa->id => StatusPresensi::Hadir->value],
                'bukti' => [$siswa->id => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf')],
            ])
            ->assertSessionHasErrors("bukti.{$siswa->id}");

        // Status Izin + bukti PDF diterima
        $this->actingAs($userGuru)
            ->post(route('guru.presensi.store', $penugasan), [
                'tanggal' => today()->toDateString(),
                'pertemuan_ke' => 1,
                'topik' => 'Pertemuan 1',
                'status' => [$siswa->id => StatusPresensi::Izin->value],
                'catatan' => [$siswa->id => 'Izin lomba'],
                'bukti' => [$siswa->id => UploadedFile::fake()->create('izin.pdf', 100, 'application/pdf')],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('presensi_detail', [
            'siswa_id' => $siswa->id,
            'status' => StatusPresensi::Izin->value,
        ]);

        // Duplikat tanggal & pertemuan_ke ditolak
        $this->actingAs($userGuru)
            ->post(route('guru.presensi.store', $penugasan), [
                'tanggal' => today()->toDateString(),
                'pertemuan_ke' => 1,
                'status' => [$siswa->id => StatusPresensi::Hadir->value],
            ])
            ->assertSessionHasErrors('pertemuan_ke');
    }
}

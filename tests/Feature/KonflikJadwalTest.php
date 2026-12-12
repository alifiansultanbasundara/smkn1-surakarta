<?php

namespace Tests\Feature;

use App\Enums\HariSekolah;
use App\Enums\KelompokMapel;
use App\Enums\Semester;
use App\Enums\TipePegawai;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PenugasanMengajar;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KonflikJadwalTest extends TestCase
{
    use RefreshDatabase;

    private function siapkanDataDasar(): array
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
            'nama' => 'TJKT Contoh',
            'singkatan' => 'TJKT',
            'deskripsi' => 'Deskripsi',
            'is_published' => true,
        ]);

        $kelasA = Kelas::query()->create([
            'tahun_ajaran_id' => $ta->id,
            'jurusan_id' => $jurusan->id,
            'tingkat' => 10,
            'nama' => 'X TJKT 1',
        ]);
        $kelasB = Kelas::query()->create([
            'tahun_ajaran_id' => $ta->id,
            'jurusan_id' => $jurusan->id,
            'tingkat' => 10,
            'nama' => 'X TJKT 2',
        ]);

        $guru1 = Pegawai::query()->create([
            'nip' => '99998001',
            'nama_lengkap' => 'Guru Satu',
            'tipe' => TipePegawai::Guru,
            'jabatan' => 'Guru',
            'jenis_kelamin' => 'L',
            'status_aktif' => true,
        ]);
        $guru2 = Pegawai::query()->create([
            'nip' => '99998002',
            'nama_lengkap' => 'Guru Dua',
            'tipe' => TipePegawai::Guru,
            'jabatan' => 'Guru',
            'jenis_kelamin' => 'P',
            'status_aktif' => true,
        ]);

        $mapel1 = MataPelajaran::query()->create([
            'kode' => 'MTK',
            'nama' => 'Matematika',
            'kelompok' => KelompokMapel::Umum,
            'is_active' => true,
        ]);
        $mapel2 = MataPelajaran::query()->create([
            'kode' => 'BIN',
            'nama' => 'Bahasa Indonesia',
            'kelompok' => KelompokMapel::Umum,
            'is_active' => true,
        ]);

        $pm1 = PenugasanMengajar::query()->create([
            'pegawai_id' => $guru1->id,
            'kelas_id' => $kelasA->id,
            'mata_pelajaran_id' => $mapel1->id,
        ]);
        $pmGuruSamaKelasB = PenugasanMengajar::query()->create([
            'pegawai_id' => $guru1->id,
            'kelas_id' => $kelasB->id,
            'mata_pelajaran_id' => $mapel1->id,
        ]);
        $pmKelasSamaGuru2 = PenugasanMengajar::query()->create([
            'pegawai_id' => $guru2->id,
            'kelas_id' => $kelasA->id,
            'mata_pelajaran_id' => $mapel2->id,
        ]);

        return compact('pm1', 'pmGuruSamaKelasB', 'pmKelasSamaGuru2');
    }

    public function test_same_teacher_overlap_and_same_class_overlap_are_rejected_but_touching_slots_are_allowed(): void
    {
        $admin = User::factory()->admin()->create();
        $data = $this->siapkanDataDasar();

        // Slot awal: Senin 07:00 - 08:30 untuk pm1 (Guru 1 di Kelas A)
        $this->actingAs($admin)
            ->post(route('admin.penugasan-mengajar.jadwal.store', $data['pm1']), [
                'hari' => HariSekolah::Senin->value,
                'jam_mulai' => '07:00',
                'jam_selesai' => '08:30',
                'ruang' => 'R.101',
            ])
            ->assertRedirect(route('admin.penugasan-mengajar.show', $data['pm1']));

        // Bentrok guru yang sama (Guru 1 di Kelas B, Senin 08:00 - 09:00) -> ditolak
        $this->actingAs($admin)
            ->post(route('admin.penugasan-mengajar.jadwal.store', $data['pmGuruSamaKelasB']), [
                'hari' => HariSekolah::Senin->value,
                'jam_mulai' => '08:00',
                'jam_selesai' => '09:00',
            ])
            ->assertSessionHas('error');

        // Bentrok kelas yang sama (Guru 2 di Kelas A, Senin 07:30 - 09:00) -> ditolak
        $this->actingAs($admin)
            ->post(route('admin.penugasan-mengajar.jadwal.store', $data['pmKelasSamaGuru2']), [
                'hari' => HariSekolah::Senin->value,
                'jam_mulai' => '07:30',
                'jam_selesai' => '09:00',
            ])
            ->assertSessionHas('error');

        // Bersentuhan ujung (08:30 - 10:00) -> diperbolehkan!
        $this->actingAs($admin)
            ->post(route('admin.penugasan-mengajar.jadwal.store', $data['pmKelasSamaGuru2']), [
                'hari' => HariSekolah::Senin->value,
                'jam_mulai' => '08:30',
                'jam_selesai' => '10:00',
            ])
            ->assertSessionHas('success');
    }
}

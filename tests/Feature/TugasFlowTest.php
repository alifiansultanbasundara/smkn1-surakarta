<?php

namespace Tests\Feature;

use App\Enums\KelompokMapel;
use App\Enums\Role;
use App\Enums\Semester;
use App\Enums\TipePegawai;
use App\Enums\TipePengumpulan;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanMengajar;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TugasFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_resubmit_and_withdraw_before_graded_and_is_locked_after_graded(): void
    {
        Storage::fake('private');

        $ta = TahunAjaran::query()->create([
            'nama' => '2026/2027',
            'semester' => Semester::Ganjil,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
            'is_active' => true,
        ]);
        $jurusan = Jurusan::query()->create(['kode' => 'TJKT', 'nama' => 'TJKT', 'singkatan' => 'TJKT', 'deskripsi' => '-', 'is_published' => true]);
        $kelas = Kelas::query()->create(['tahun_ajaran_id' => $ta->id, 'jurusan_id' => $jurusan->id, 'tingkat' => 10, 'nama' => 'X TJKT 1']);

        $userGuru = User::factory()->create(['role' => Role::Guru]);
        $guru = Pegawai::query()->create([
            'nip' => '99990301',
            'nama_lengkap' => 'Guru Tugas',
            'tipe' => TipePegawai::Guru,
            'jabatan' => 'Guru',
            'jenis_kelamin' => 'L',
            'status_aktif' => true,
        ]);
        $guru->user_id = $userGuru->id;
        $guru->save();

        $mapel = MataPelajaran::query()->create(['kode' => 'INF', 'nama' => 'Informatika', 'kelompok' => KelompokMapel::Umum, 'is_active' => true]);
        $penugasan = PenugasanMengajar::query()->create(['pegawai_id' => $guru->id, 'kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mapel->id]);

        $siswa = Siswa::factory()->create();
        RiwayatKelasSiswa::query()->create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $ta->id,
            'tanggal_mulai' => today(),
            'is_current' => true,
        ]);

        // 1. Tugas tepat waktu
        $this->actingAs($userGuru)
            ->post(route('guru.tugas.store', $penugasan), [
                'judul' => 'Tugas Praktik 1',
                'instruksi' => 'Kerjakan dengan baik.',
                'tipe_pengumpulan' => TipePengumpulan::Keduanya->value,
                'batas_waktu' => now()->addDay()->format('Y-m-d\TH:i'),
                'is_published' => 1,
            ])
            ->assertRedirect();

        $tugas = Tugas::query()->firstOrFail();

        // Siswa kumpulkan tepat waktu
        $this->actingAs($siswa->user)
            ->post(route('siswa.tugas.kumpulkan', $tugas), [
                'file_tugas' => UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf'),
                'link' => 'https://contoh.invalid/tugas',
                'catatan' => 'Pengumpulan 1',
            ])
            ->assertRedirect(route('siswa.tugas.show', $tugas));

        $pengumpulan = PengumpulanTugas::query()->firstOrFail();
        $this->assertFalse($pengumpulan->terlambat);

        // Siswa kirim ulang sebelum dinilai
        $this->actingAs($siswa->user)
            ->post(route('siswa.tugas.kumpulkan', $tugas), [
                'link' => 'https://contoh.invalid/tugas-revisi',
                'catatan' => 'Revisi',
            ])
            ->assertRedirect(route('siswa.tugas.show', $tugas));

        $pengumpulan->refresh();
        $this->assertSame('https://contoh.invalid/tugas-revisi', $pengumpulan->link);

        // Guru menilai pengumpulan
        $this->actingAs($userGuru)
            ->post(route('guru.tugas.pengumpulan.nilai', [$penugasan, $tugas, $pengumpulan]), [
                'skor' => 92,
                'umpan_balik' => 'Bagus sekali',
            ])
            ->assertRedirect(route('guru.tugas.show', [$penugasan, $tugas]));

        // Siswa tidak boleh kirim ulang atau tarik setelah dinilai
        $this->actingAs($siswa->user)
            ->post(route('siswa.tugas.kumpulkan', $tugas), [
                'link' => 'https://contoh.invalid/tugas-revisi-2',
            ])
            ->assertSessionHasErrors('tugas');

        $this->actingAs($siswa->user)
            ->delete(route('siswa.tugas.tarik', $tugas))
            ->assertSessionHas('error');

        // Tugas melewati batas waktu tercatat terlambat
        $tugasTelat = Tugas::query()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'judul' => 'Tugas Telat',
            'instruksi' => 'Instruksi',
            'tipe_pengumpulan' => TipePengumpulan::Link,
            'batas_waktu' => now()->subHour(),
            'is_published' => true,
        ]);

        $this->actingAs($siswa->user)
            ->post(route('siswa.tugas.kumpulkan', $tugasTelat), [
                'link' => 'https://contoh.invalid/telat',
            ])
            ->assertRedirect(route('siswa.tugas.show', $tugasTelat));

        $this->assertDatabaseHas('pengumpulan_tugas', [
            'tugas_id' => $tugasTelat->id,
            'siswa_id' => $siswa->id,
            'terlambat' => true,
        ]);
    }
}

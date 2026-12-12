<?php

namespace Tests\Feature;

use App\Enums\KelompokMapel;
use App\Enums\Role;
use App\Enums\Semester;
use App\Enums\StatusPresensi;
use App\Enums\TipeMateri;
use App\Enums\TipePegawai;
use App\Enums\TipePengumpulan;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Pegawai;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanMengajar;
use App\Models\PresensiDetail;
use App\Models\PresensiSesi;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IdorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_and_siswa_cannot_access_other_users_resources(): void
    {
        Storage::fake('private');
        Storage::disk('private')->put('materi/rahasia.pdf', 'isi');
        Storage::disk('private')->put('tugas/pengumpulan/kumpul.pdf', 'isi');
        Storage::disk('private')->put('bukti-presensi/izin.pdf', 'isi');

        $ta = TahunAjaran::query()->create([
            'nama' => '2026/2027',
            'semester' => Semester::Ganjil,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
            'is_active' => true,
        ]);
        $jurusan = Jurusan::query()->create(['kode' => 'TJKT', 'nama' => 'TJKT', 'singkatan' => 'TJKT', 'deskripsi' => '-', 'is_published' => true]);
        $kelasA = Kelas::query()->create(['tahun_ajaran_id' => $ta->id, 'jurusan_id' => $jurusan->id, 'tingkat' => 10, 'nama' => 'X TJKT 1']);
        $kelasB = Kelas::query()->create(['tahun_ajaran_id' => $ta->id, 'jurusan_id' => $jurusan->id, 'tingkat' => 10, 'nama' => 'X TJKT 2']);

        $userGuruA = User::factory()->create(['role' => Role::Guru]);
        $guruA = Pegawai::query()->create(['nip' => '99990401', 'nama_lengkap' => 'Guru A', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru', 'jenis_kelamin' => 'L', 'status_aktif' => true]);
        $guruA->user_id = $userGuruA->id;
        $guruA->save();

        $userGuruB = User::factory()->create(['role' => Role::Guru]);
        $guruB = Pegawai::query()->create(['nip' => '99990402', 'nama_lengkap' => 'Guru B', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru', 'jenis_kelamin' => 'P', 'status_aktif' => true]);
        $guruB->user_id = $userGuruB->id;
        $guruB->save();

        $mapel = MataPelajaran::query()->create(['kode' => 'INF', 'nama' => 'Informatika', 'kelompok' => KelompokMapel::Umum, 'is_active' => true]);
        $penugasanB = PenugasanMengajar::query()->create(['pegawai_id' => $guruB->id, 'kelas_id' => $kelasB->id, 'mata_pelajaran_id' => $mapel->id]);

        $materiB = Materi::query()->create([
            'penugasan_mengajar_id' => $penugasanB->id,
            'judul' => 'Materi Kelas B',
            'tipe' => TipeMateri::File,
            'file_path' => 'materi/rahasia.pdf',
            'file_nama_asli' => 'rahasia.pdf',
            'is_published' => true,
        ]);

        $tugasB = Tugas::query()->create([
            'penugasan_mengajar_id' => $penugasanB->id,
            'judul' => 'Tugas Kelas B',
            'instruksi' => 'Instruksi',
            'tipe_pengumpulan' => TipePengumpulan::File,
            'batas_waktu' => now()->addDay(),
            'is_published' => true,
        ]);

        $siswaA = Siswa::factory()->create();
        RiwayatKelasSiswa::query()->create(['siswa_id' => $siswaA->id, 'kelas_id' => $kelasA->id, 'tahun_ajaran_id' => $ta->id, 'tanggal_mulai' => today(), 'is_current' => true]);

        $siswaB = Siswa::factory()->create();
        RiwayatKelasSiswa::query()->create(['siswa_id' => $siswaB->id, 'kelas_id' => $kelasB->id, 'tahun_ajaran_id' => $ta->id, 'tanggal_mulai' => today(), 'is_current' => true]);

        $pengumpulanB = new PengumpulanTugas([
            'tugas_id' => $tugasB->id,
            'file_path' => 'tugas/pengumpulan/kumpul.pdf',
            'file_nama_asli' => 'kumpul.pdf',
        ]);
        $pengumpulanB->siswa_id = $siswaB->id;
        $pengumpulanB->dikumpulkan_pada = now();
        $pengumpulanB->save();

        $sesiB = PresensiSesi::query()->create(['penugasan_mengajar_id' => $penugasanB->id, 'tanggal' => today(), 'pertemuan_ke' => 1]);
        $detailB = PresensiDetail::query()->create([
            'presensi_sesi_id' => $sesiB->id,
            'siswa_id' => $siswaB->id,
            'status' => StatusPresensi::Izin,
            'bukti_path' => 'bukti-presensi/izin.pdf',
            'bukti_nama_asli' => 'izin.pdf',
        ]);

        // Guru A tidak boleh akses penugasan Guru B
        $this->actingAs($userGuruA)->get(route('guru.kelas-saya.show', $penugasanB))->assertNotFound();
        $this->actingAs($userGuruA)->get(route('guru.penilaian.index', $penugasanB))->assertNotFound();
        $this->actingAs($userGuruA)->get(route('guru.materi.index', $penugasanB))->assertNotFound();
        $this->actingAs($userGuruA)->get(route('guru.tugas.index', $penugasanB))->assertNotFound();
        $this->actingAs($userGuruA)->get(route('guru.presensi.index', $penugasanB))->assertNotFound();
        $this->actingAs($userGuruA)->get(route('berkas.materi', $materiB))->assertForbidden();

        // Siswa A tidak boleh akses materi/tugas/pengumpulan/bukti kelas/siswa B
        $this->actingAs($siswaA->user)->get(route('siswa.tugas.show', $tugasB))->assertNotFound();
        $this->actingAs($siswaA->user)->get(route('berkas.materi', $materiB))->assertForbidden();
        $this->actingAs($siswaA->user)->get(route('berkas.pengumpulan', $pengumpulanB))->assertForbidden();
        $this->actingAs($siswaA->user)->get(route('berkas.presensi', $detailB))->assertForbidden();

        // Siswa B (anggota sah kelas B) boleh mengunduh materi dan bukti miliknya sendiri
        $this->actingAs($siswaB->user)->get(route('berkas.materi', $materiB))->assertOk();
        $this->actingAs($siswaB->user)->get(route('berkas.presensi', $detailB))->assertOk();
    }
}

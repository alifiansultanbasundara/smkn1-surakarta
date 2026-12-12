<?php

namespace Tests\Feature;

use App\Enums\KelompokMapel;
use App\Enums\Role;
use App\Enums\Semester;
use App\Enums\StatusBerita;
use App\Enums\TipeMateri;
use App\Enums\TipePegawai;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Pegawai;
use App\Models\PenugasanMengajar;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_php_and_svg_uploads_are_rejected_and_private_files_require_auth(): void
    {
        Storage::fake('public');
        Storage::fake('private');

        $admin = User::factory()->admin()->create();

        // Tolak .php dan .svg di upload gambar publik
        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Berita Upload',
                'ringkasan' => 'Ringkasan',
                'isi' => 'Isi',
                'status' => StatusBerita::Draft->value,
                'cover' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('cover');

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Berita Upload SVG',
                'ringkasan' => 'Ringkasan',
                'isi' => 'Isi',
                'status' => StatusBerita::Draft->value,
                'cover' => UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('cover');

        // Tolak .php dan .svg di upload materi privat
        $ta = TahunAjaran::query()->create(['nama' => '2026/2027', 'semester' => Semester::Ganjil, 'tanggal_mulai' => '2026-07-13', 'tanggal_selesai' => '2026-12-18', 'is_active' => true]);
        $jurusan = Jurusan::query()->create(['kode' => 'TJKT', 'nama' => 'TJKT', 'singkatan' => 'TJKT', 'deskripsi' => '-', 'is_published' => true]);
        $kelas = Kelas::query()->create(['tahun_ajaran_id' => $ta->id, 'jurusan_id' => $jurusan->id, 'tingkat' => 10, 'nama' => 'X TJKT 1']);

        $userGuru = User::factory()->create(['role' => Role::Guru]);
        $guru = Pegawai::query()->create(['nip' => '99990501', 'nama_lengkap' => 'Guru Upload', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru', 'jenis_kelamin' => 'L', 'status_aktif' => true]);
        $guru->user_id = $userGuru->id;
        $guru->save();

        $mapel = MataPelajaran::query()->create(['kode' => 'INF', 'nama' => 'Informatika', 'kelompok' => KelompokMapel::Umum, 'is_active' => true]);
        $penugasan = PenugasanMengajar::query()->create(['pegawai_id' => $guru->id, 'kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mapel->id]);

        $this->actingAs($userGuru)
            ->post(route('guru.materi.store', $penugasan), [
                'judul' => 'Materi Berbahaya',
                'tipe' => TipeMateri::File->value,
                'file_materi' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('file_materi');

        $this->actingAs($userGuru)
            ->post(route('guru.materi.store', $penugasan), [
                'judul' => 'Materi SVG',
                'tipe' => TipeMateri::File->value,
                'file_materi' => UploadedFile::fake()->create('vector.svg', 10, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('file_materi');

        // Upload PDF valid tersimpan di private dan tidak bisa diakses tamu
        $this->actingAs($userGuru)
            ->post(route('guru.materi.store', $penugasan), [
                'judul' => 'Materi Valid',
                'tipe' => TipeMateri::File->value,
                'file_materi' => UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf'),
                'is_published' => 1,
            ])
            ->assertRedirect(route('guru.materi.index', $penugasan));

        $materi = Materi::query()->firstOrFail();
        Storage::disk('private')->assertExists($materi->file_path);

        auth()->logout();

        $this->get(route('berkas.materi', $materi))->assertRedirect('/login');
    }
}

<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Berita;
use App\Models\Ekstrakurikuler;
use App\Models\Galeri;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\LowonganBkk;
use App\Models\MataPelajaran;
use App\Models\MitraIndustri;
use App\Models\Pegawai;
use App\Models\Penilaian;
use App\Models\PenugasanMengajar;
use App\Models\PresensiSesi;
use App\Models\ProfilSekolah;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SmokeRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_seeded_get_routes_respond_without_500_or_404(): void
    {
        $this->seed();

        $admin = User::query()->where('role', Role::Admin)->firstOrFail();
        $guru = User::query()->where('role', Role::Guru)->firstOrFail();
        $siswa = User::query()->where('role', Role::Siswa)->firstOrFail();

        $berita = Berita::query()->terbit()->firstOrFail();
        $penugasanGuru = PenugasanMengajar::query()
            ->where('pegawai_id', $guru->pegawai->id)
            ->firstOrFail();
        $tugasKelasSiswa = Tugas::query()
            ->where('penugasan_mengajar_id', $penugasanGuru->id)
            ->first();

        // 1. Rute publik tanpa parameter + detail berita
        $publikUrls = ['/', '/profil', '/jurusan', '/ekstrakurikuler', '/berita', '/berita/'.$berita->slug, '/galeri', '/bkk', '/login'];
        foreach ($publikUrls as $url) {
            $this->get($url)->assertStatus(200);
        }

        // 2. Seluruh rute GET Admin tanpa parameter + beberapa rute detail
        foreach (Route::getRoutes() as $route) {
            if (! in_array('GET', $route->methods(), true)) {
                continue;
            }
            $uri = $route->uri();
            if (str_starts_with($uri, 'admin') && ! str_contains($uri, '{')) {
                $this->actingAs($admin)->get('/'.$uri)->assertStatus(200);
            }
        }

        $adminParamUrls = [
            route('admin.siswa.show', Siswa::query()->firstOrFail()),
            route('admin.pegawai.show', Pegawai::query()->firstOrFail()),
            route('admin.kelas.show', Kelas::query()->firstOrFail()),
            route('admin.ekstrakurikuler.show', Ekstrakurikuler::query()->firstOrFail()),
            route('admin.penugasan-mengajar.show', $penugasanGuru),
            route('admin.jurusan.edit', Jurusan::query()->firstOrFail()),
            route('admin.mata-pelajaran.edit', MataPelajaran::query()->firstOrFail()),
            route('admin.tahun-ajaran.edit', TahunAjaran::query()->firstOrFail()),
            route('admin.berita.edit', $berita),
            route('admin.galeri.edit', Galeri::query()->firstOrFail()),
            route('admin.profil-sekolah.edit', ProfilSekolah::query()->firstOrFail()),
            route('admin.mitra-industri.edit', MitraIndustri::query()->firstOrFail()),
            route('admin.lowongan-bkk.edit', LowonganBkk::query()->firstOrFail()),
        ];
        foreach ($adminParamUrls as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }

        // 3. Rute GET Guru
        $guruUrls = [
            route('guru.dashboard'),
            route('guru.kelas-saya.index'),
            route('guru.kelas-saya.show', $penugasanGuru),
            route('guru.penilaian.index', $penugasanGuru),
            route('guru.penilaian.create', $penugasanGuru),
            route('guru.materi.index', $penugasanGuru),
            route('guru.materi.create', $penugasanGuru),
            route('guru.tugas.index', $penugasanGuru),
            route('guru.tugas.create', $penugasanGuru),
            route('guru.presensi.index', $penugasanGuru),
            route('guru.presensi.create', $penugasanGuru),
        ];
        if ($penilaian = Penilaian::query()->where('penugasan_mengajar_id', $penugasanGuru->id)->first()) {
            $guruUrls[] = route('guru.penilaian.edit', [$penugasanGuru, $penilaian]);
        }
        if ($tugasKelasSiswa) {
            $guruUrls[] = route('guru.tugas.show', [$penugasanGuru, $tugasKelasSiswa]);
        }
        if ($sesi = PresensiSesi::query()->where('penugasan_mengajar_id', $penugasanGuru->id)->first()) {
            $guruUrls[] = route('guru.presensi.show', [$penugasanGuru, $sesi]);
        }
        foreach ($guruUrls as $url) {
            $this->actingAs($guru)->get($url)->assertStatus(200);
        }

        // 4. Rute GET Siswa
        $siswaUrls = [
            route('siswa.dashboard'),
            route('siswa.biodata'),
            route('siswa.nilai.index'),
            route('siswa.materi.index'),
            route('siswa.tugas.index'),
            route('siswa.presensi.index'),
            route('siswa.ekskul.index'),
        ];
        if ($tugasKelasSiswa && $siswa->siswa->riwayatKelasAktif?->kelas_id === $penugasanGuru->kelas_id) {
            $siswaUrls[] = route('siswa.tugas.show', $tugasKelasSiswa);
        }
        foreach ($siswaUrls as $url) {
            $this->actingAs($siswa)->get($url)->assertStatus(200);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\StatusBerita;
use App\Models\Berita;
use App\Models\Jurusan;
use App\Models\ProfilSekolah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublikDinamisTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_seven_public_pages_return_200(): void
    {
        $this->seed();

        $this->get('/')->assertOk();
        $this->get('/profil')->assertOk();
        $this->get('/jurusan')->assertOk();
        $this->get('/ekstrakurikuler')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/galeri')->assertOk();
        $this->get('/bkk')->assertOk();
    }

    public function test_profil_table_shows_only_published_rows_and_reflects_admin_edit(): void
    {
        ProfilSekolah::query()->create([
            'label' => 'Nama Sekolah',
            'nilai' => 'SMK N 1 Surakarta',
            'urutan' => 1,
            'is_published' => true,
        ]);
        ProfilSekolah::query()->create([
            'label' => 'NPSN',
            'nilai' => '[VERIFIKASI]',
            'urutan' => 2,
            'is_published' => false,
        ]);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('SMK N 1 Surakarta')
            ->assertDontSee('[VERIFIKASI]');

        $admin = User::factory()->admin()->create();
        $npsnRow = ProfilSekolah::query()->where('label', 'NPSN')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.profil-sekolah.update', $npsnRow), [
                'label' => 'NPSN',
                'nilai' => '20328100',
                'urutan' => 2,
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.profil-sekolah.index'));

        $this->get('/profil')
            ->assertOk()
            ->assertSee('20328100');
    }

    public function test_unpublishing_berita_and_jurusan_hides_them_from_public(): void
    {
        $admin = User::factory()->admin()->create();

        $berita = new Berita([
            'judul' => 'Berita Uji Publik',
            'slug' => 'berita-uji-publik',
            'ringkasan' => 'Ringkasan uji.',
            'isi' => 'Isi berita uji.',
            'status' => StatusBerita::Terbit,
            'terbit_pada' => now()->subHour(),
        ]);
        $berita->penulis_id = $admin->id;
        $berita->save();

        $this->get('/berita')->assertSee('Berita Uji Publik');
        $this->get('/berita/berita-uji-publik')->assertOk()->assertSee('Isi berita uji.');

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'judul' => 'Berita Uji Publik',
                'ringkasan' => 'Ringkasan uji.',
                'isi' => 'Isi berita uji.',
                'status' => StatusBerita::Draft->value,
            ])
            ->assertRedirect(route('admin.berita.index'));

        $this->get('/berita')->assertDontSee('Berita Uji Publik');
        $this->get('/berita/berita-uji-publik')->assertNotFound();

        $jurusan = Jurusan::query()->create([
            'kode' => 'UJI',
            'nama' => 'Jurusan Uji',
            'singkatan' => 'UJI',
            'deskripsi' => 'Deskripsi uji.',
            'is_published' => true,
        ]);
        $this->get('/jurusan')->assertSee('Jurusan Uji');

        $jurusan->update(['is_published' => false]);
        $this->get('/jurusan')->assertDontSee('Jurusan Uji');
    }

    public function test_pengaturan_bobot_must_equal_100(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);

        $this->actingAs($admin)
            ->from(route('admin.pengaturan.edit'))
            ->put(route('admin.pengaturan.update'), [
                'hero_judul' => 'Judul',
                'hero_subjudul' => 'Sub',
                'sejarah' => 'Sejarah',
                'visi' => 'Visi',
                'misi' => 'Misi',
                'alamat' => 'Alamat',
                'telepon' => '123',
                'email' => 'a@b.c',
                'bobot_tugas' => 50,
                'bobot_ulangan_harian' => 50,
                'bobot_uts' => 30,
                'bobot_uas' => 30,
                'kkm' => 75,
                'maks_ekskul_per_siswa' => 2,
            ])
            ->assertSessionHasErrors('bobot_tugas');
    }
}

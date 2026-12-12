<?php

namespace Tests\Feature;

use App\Enums\Semester;
use App\Enums\StatusPendaftaranEkskul;
use App\Models\Ekstrakurikuler;
use App\Models\PendaftaranEkskul;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EkskulFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ekskul_registration_approval_quota_and_limit_rules(): void
    {
        TahunAjaran::query()->create([
            'nama' => '2026/2027',
            'semester' => Semester::Ganjil,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
            'is_active' => true,
        ]);

        $admin = User::factory()->admin()->create();
        $ekskul1 = Ekstrakurikuler::query()->create([
            'nama' => 'Robotik',
            'slug' => 'robotik',
            'deskripsi' => 'Robotik',
            'kuota' => 1,
            'is_active' => true,
        ]);
        $ekskul2 = Ekstrakurikuler::query()->create([
            'nama' => 'Pramuka',
            'slug' => 'pramuka',
            'deskripsi' => 'Pramuka',
            'kuota' => 10,
            'is_active' => true,
        ]);
        $ekskul3 = Ekstrakurikuler::query()->create([
            'nama' => 'Basket',
            'slug' => 'basket',
            'deskripsi' => 'Basket',
            'kuota' => 10,
            'is_active' => true,
        ]);

        $siswa1 = Siswa::factory()->create();
        $siswa2 = Siswa::factory()->create();

        // Siswa 1 & 2 mendaftar Robotik (kuota 1)
        $this->actingAs($siswa1->user)->post(route('siswa.ekskul.daftar', $ekskul1), ['alasan' => 'Minat'])->assertRedirect();
        $this->actingAs($siswa2->user)->post(route('siswa.ekskul.daftar', $ekskul1), ['alasan' => 'Minat'])->assertRedirect();

        $p1 = PendaftaranEkskul::query()->where('siswa_id', $siswa1->id)->firstOrFail();
        $p2 = PendaftaranEkskul::query()->where('siswa_id', $siswa2->id)->firstOrFail();

        // Admin menyetujui siswa 1 -> sukses
        $this->actingAs($admin)->post(route('admin.pendaftaran-ekskul.setujui', $p1))->assertSessionHas('success');
        $this->assertSame(StatusPendaftaranEkskul::Disetujui, $p1->fresh()->status);

        // Admin menyetujui siswa 2 -> ditolak karena kuota penuh (1)
        $this->actingAs($admin)->post(route('admin.pendaftaran-ekskul.setujui', $p2))->assertSessionHas('error');
        $this->assertSame(StatusPendaftaranEkskul::Menunggu, $p2->fresh()->status);

        // Siswa 2 membatalkan pendaftaran saat menunggu -> sukses
        $this->actingAs($siswa2->user)->delete(route('siswa.ekskul.batalkan', $p2))->assertSessionHas('success');
        $this->assertSame(StatusPendaftaranEkskul::Dibatalkan, $p2->fresh()->status);

        // Siswa 1 tidak bisa membatalkan setelah disetujui (403)
        $this->actingAs($siswa1->user)->delete(route('siswa.ekskul.batalkan', $p1))->assertForbidden();

        // Siswa 1 daftar ekskul ke-2 (Pramuka) -> sukses, lalu daftar ekskul ke-3 (Basket) -> ditolak batas 2
        $this->actingAs($siswa1->user)->post(route('siswa.ekskul.daftar', $ekskul2))->assertSessionHas('success');
        $this->actingAs($siswa1->user)->post(route('siswa.ekskul.daftar', $ekskul3))->assertSessionHas('error');
    }

    public function test_student_without_active_class_sees_friendly_pages_without_errors(): void
    {
        $siswa = Siswa::factory()->create();

        $this->actingAs($siswa->user)->get('/siswa')->assertOk()->assertSee('belum ditempatkan di kelas');
        $this->actingAs($siswa->user)->get('/siswa/biodata')->assertOk();
        $this->actingAs($siswa->user)->get('/siswa/nilai')->assertOk()->assertSee('belum ditempatkan di kelas');
        $this->actingAs($siswa->user)->get('/siswa/materi')->assertOk()->assertSee('belum ditempatkan di kelas');
        $this->actingAs($siswa->user)->get('/siswa/tugas')->assertOk()->assertSee('belum ditempatkan di kelas');
        $this->actingAs($siswa->user)->get('/siswa/presensi')->assertOk();
        $this->actingAs($siswa->user)->get('/siswa/ekskul')->assertOk();
    }
}

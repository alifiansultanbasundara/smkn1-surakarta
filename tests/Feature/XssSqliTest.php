<?php

namespace Tests\Feature;

use App\Enums\StatusBerita;
use App\Enums\StatusLowongan;
use App\Enums\TipeLowongan;
use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class XssSqliTest extends TestCase
{
    use RefreshDatabase;

    public function test_xss_payload_in_berita_is_escaped_and_sql_payload_in_search_is_safe(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => '<script>alert(1)</script> Kegiatan Sekolah',
                'ringkasan' => 'Ringkasan aman',
                'isi' => 'Isi berita aman',
                'status' => StatusBerita::Terbit->value,
                'terbit_pada' => now()->subMinute()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $berita = Berita::query()->firstOrFail();

        $this->get(route('public.berita.show', $berita->slug))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);

        // Payload SQL injection pada kolom pencarian tidak error dan tidak mengembalikan semua data
        $this->get('/berita?q='.urlencode("' OR 1=1 --"))
            ->assertOk()
            ->assertDontSee('Kegiatan Sekolah');
    }

    public function test_javascript_scheme_is_rejected_on_link_inputs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.mitra-industri.store'), [
                'nama' => 'Mitra Uji',
                'website' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('website');

        $this->actingAs($admin)
            ->post(route('admin.lowongan-bkk.store'), [
                'judul' => 'Lowongan Uji',
                'tipe' => TipeLowongan::Kerja->value,
                'deskripsi' => 'Deskripsi',
                'kontak_atau_link' => 'javascript:alert(1)',
                'status' => StatusLowongan::Buka->value,
            ])
            ->assertSessionHasErrors('kontak_atau_link');
    }
}

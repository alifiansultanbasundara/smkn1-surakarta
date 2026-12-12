<?php

namespace Database\Seeders;

use App\Enums\StatusBerita;
use App\Enums\StatusLowongan;
use App\Enums\StatusPendaftaranEkskul;
use App\Enums\TipeGaleri;
use App\Enums\TipeLowongan;
use App\Enums\TipePegawai;
use App\Models\Berita;
use App\Models\Ekstrakurikuler;
use App\Models\Galeri;
use App\Models\Jurusan;
use App\Models\LowonganBkk;
use App\Models\MitraIndustri;
use App\Models\Pegawai;
use App\Models\PendaftaranEkskul;
use App\Models\ProfilSekolah;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KontenPublikSeeder extends Seeder
{
    public function run(): void
    {
        $this->salinPlaceholderSeed();

        $admin = User::query()->where('username', 'admin')->first();
        $this->seedProfilSekolah();
        $this->seedBerita($admin?->id);
        $this->seedGaleri($admin?->id);
        $this->seedEkskul();
        $this->seedBkk();
    }

    private function salinPlaceholderSeed(): void
    {
        $mapping = [
            'public/images/placeholder/berita.svg' => 'seed/berita.svg',
            'public/images/placeholder/galeri.svg' => 'seed/galeri.svg',
            'public/images/placeholder/ekskul.svg' => 'seed/ekskul.svg',
            'public/images/placeholder/mitra.svg' => 'seed/mitra.svg',
        ];

        foreach ($mapping as $sumber => $tujuan) {
            $pathPenuh = base_path($sumber);
            if (file_exists($pathPenuh) && ! Storage::disk('public')->exists($tujuan)) {
                Storage::disk('public')->put($tujuan, (string) file_get_contents($pathPenuh));
            }
        }
    }

    private function seedProfilSekolah(): void
    {
        // Sesuai kebijakan verifikasi: hanya baris pasti yang dipublikasikan langsung
        $baris = [
            ['label' => 'Nama Sekolah', 'nilai' => 'SMK N 1 Surakarta', 'urutan' => 1, 'is_published' => true],
            ['label' => 'Status', 'nilai' => 'Negeri', 'urutan' => 2, 'is_published' => true],
            ['label' => 'NPSN', 'nilai' => '[VERIFIKASI]', 'urutan' => 3, 'is_published' => false],
            ['label' => 'Akreditasi', 'nilai' => '[VERIFIKASI]', 'urutan' => 4, 'is_published' => false],
            ['label' => 'Kurikulum', 'nilai' => '[VERIFIKASI]', 'urutan' => 5, 'is_published' => false],
            ['label' => 'Tahun Berdiri', 'nilai' => '[VERIFIKASI]', 'urutan' => 6, 'is_published' => false],
            ['label' => 'Alamat', 'nilai' => '[VERIFIKASI]', 'urutan' => 7, 'is_published' => false],
            ['label' => 'Telepon', 'nilai' => '[VERIFIKASI]', 'urutan' => 8, 'is_published' => false],
            ['label' => 'Email', 'nilai' => '[VERIFIKASI]', 'urutan' => 9, 'is_published' => false],
            ['label' => 'Kepala Sekolah', 'nilai' => '[VERIFIKASI]', 'urutan' => 10, 'is_published' => false],
        ];

        foreach ($baris as $item) {
            ProfilSekolah::query()->updateOrCreate(
                ['label' => $item['label']],
                $item
            );
        }
    }

    private function seedBerita(?int $penulisId): void
    {
        $daftar = [
            ['judul' => 'Pembukaan Tahun Ajaran Baru 2026/2027 (Contoh)', 'status' => StatusBerita::Terbit, 'hari' => 1],
            ['judul' => 'Workshop Sinkronisasi Kurikulum Bersama Mitra Industri (Contoh)', 'status' => StatusBerita::Terbit, 'hari' => 3],
            ['judul' => 'Pembekalan Praktik Kerja Lapangan Kelas XI (Contoh)', 'status' => StatusBerita::Terbit, 'hari' => 5],
            ['judul' => 'Pelatihan Keterampilan Digital dan Literasi Keamanan Siber (Contoh)', 'status' => StatusBerita::Terbit, 'hari' => 8],
            ['judul' => 'Pameran Karya Siswa dan Job Fair BKK Sekolah (Contoh)', 'status' => StatusBerita::Terbit, 'hari' => 12],
            ['judul' => 'Draf Persiapan Uji Kompetensi Keahlian Semester Genap (Contoh)', 'status' => StatusBerita::Draft, 'hari' => 15],
        ];

        foreach ($daftar as $item) {
            $slug = Str::slug($item['judul']);
            $berita = Berita::query()->firstOrNew(['slug' => $slug]);
            $berita->judul = $item['judul'];
            $berita->ringkasan = 'Ringkasan berita contoh untuk '.$item['judul'].'. Konten ini dapat diubah melalui dashboard Admin.';
            $berita->isi = "Ini adalah paragraf pertama berita contoh untuk keperluan demonstrasi sistem informasi SMK N 1 Surakarta.\n\nParagraf kedua menjelaskan bahwa seluruh berita dikelola secara dinamis melalui menu Admin Berita menggunakan teks biasa yang aman.";
            $berita->cover = 'seed/berita.svg';
            $berita->status = $item['status'];
            $berita->terbit_pada = $item['status'] === StatusBerita::Terbit ? now()->subDays($item['hari']) : null;
            $berita->penulis_id = $penulisId;
            $berita->save();
        }
    }

    private function seedGaleri(?int $pengunggahId): void
    {
        $kategori = ['Kegiatan', 'Praktikum', 'Ekstrakurikuler', 'Prestasi'];

        for ($i = 1; $i <= 11; $i++) {
            $judul = sprintf('Dokumentasi Kegiatan Contoh %02d', $i);
            $galeri = Galeri::query()->firstOrNew(['judul' => $judul, 'tipe' => TipeGaleri::Foto]);
            $galeri->deskripsi = 'Foto dokumentasi contoh kegiatan siswa di lingkungan sekolah.';
            $galeri->kategori = $kategori[($i - 1) % count($kategori)];
            $galeri->file_path = 'seed/galeri.svg';
            $galeri->youtube_id = null;
            $galeri->urutan = $i;
            $galeri->is_published = true;
            $galeri->diunggah_oleh = $pengunggahId;
            $galeri->save();
        }

        // 1 item video YouTube contoh untuk memenuhi unsur multimedia
        $video = Galeri::query()->firstOrNew(['judul' => 'Video Profil Pembelajaran Vokasi (Contoh)', 'tipe' => TipeGaleri::Video]);
        $video->deskripsi = 'Contoh penyematan video melalui domain youtube-nocookie.com.';
        $video->kategori = 'Kegiatan';
        $video->file_path = null;
        $video->youtube_id = 'dQw4w9WgXcQ';
        $video->urutan = 12;
        $video->is_published = true;
        $video->diunggah_oleh = $pengunggahId;
        $video->save();
    }

    private function seedEkskul(): void
    {
        $guruIds = Pegawai::query()->where('tipe', TipePegawai::Guru)->orderBy('id')->pluck('id')->values();
        $ta = TahunAjaran::aktifSekarang();

        $daftar = [
            ['nama' => 'Pramuka', 'jadwal' => 'Jumat, 15.00 - 17.00', 'tempat' => 'Lapangan Utama', 'kuota' => 60, 'pembina_idx' => 0],
            ['nama' => 'PMR (Palang Merah Remaja)', 'jadwal' => 'Rabu, 15.30 - 17.00', 'tempat' => 'Ruang UKS', 'kuota' => 30, 'pembina_idx' => 1],
            ['nama' => 'Futsal', 'jadwal' => 'Selasa & Kamis, 15.30 - 17.30', 'tempat' => 'Lapangan Olahraga', 'kuota' => 25, 'pembina_idx' => 2],
            ['nama' => 'Klub Bahasa Inggris', 'jadwal' => 'Kamis, 15.00 - 16.30', 'tempat' => 'Ruang Bahasa', 'kuota' => 30, 'pembina_idx' => 2],
            ['nama' => 'Desain Grafis & Web', 'jadwal' => 'Sabtu, 09.00 - 11.30', 'tempat' => 'Lab Komputer', 'kuota' => 20, 'pembina_idx' => 7],
        ];

        $ekskulModels = [];
        foreach ($daftar as $item) {
            $ekskulModels[] = Ekstrakurikuler::query()->updateOrCreate(
                ['slug' => Str::slug($item['nama'])],
                [
                    'nama' => $item['nama'],
                    'deskripsi' => 'Kegiatan ekstrakurikuler contoh '.$item['nama'].' untuk pengembangan bakat dan minat siswa.',
                    'pembina_id' => $guruIds[$item['pembina_idx']] ?? null,
                    'jadwal' => $item['jadwal'],
                    'tempat' => $item['tempat'],
                    'kuota' => $item['kuota'],
                    'gambar' => 'seed/ekskul.svg',
                    'is_active' => true,
                ]
            );
        }

        // Beberapa contoh pendaftaran ekskul agar antrean Admin terlihat hidup
        $siswaList = Siswa::query()->orderBy('id')->limit(4)->get();
        if ($ta && $siswaList->isNotEmpty() && count($ekskulModels) >= 2) {
            foreach ($siswaList as $idx => $siswa) {
                $status = $idx < 2 ? StatusPendaftaranEkskul::Disetujui : StatusPendaftaranEkskul::Menunggu;
                $pendaftaran = PendaftaranEkskul::query()->firstOrNew([
                    'siswa_id' => $siswa->id,
                    'ekstrakurikuler_id' => $ekskulModels[$idx % count($ekskulModels)]->id,
                    'tahun_ajaran_id' => $ta->id,
                ]);
                $pendaftaran->alasan = 'Ingin mengembangkan keterampilan dan kerja sama tim.';
                $pendaftaran->status = $status;
                $pendaftaran->diproses_pada = $status === StatusPendaftaranEkskul::Disetujui ? now() : null;
                $pendaftaran->save();
            }
        }
    }

    private function seedBkk(): void
    {
        $jurusan = Jurusan::query()->pluck('id', 'kode');

        $mitraDaftar = [
            ['nama' => 'PT Solusi Digital Nusantara (Contoh)', 'bidang' => 'Teknologi Informasi', 'kota' => 'Surakarta'],
            ['nama' => 'PT Mitra Niaga Sejahtera (Contoh)', 'bidang' => 'Ritel & Pemasaran', 'kota' => 'Surakarta'],
            ['nama' => 'Kantor Akuntan Publik Pratama (Contoh)', 'bidang' => 'Jasa Akuntansi', 'kota' => 'Surakarta'],
            ['nama' => 'PT Karya Perkantoran Mandiri (Contoh)', 'bidang' => 'Layanan Bisnis', 'kota' => 'Sukoharjo'],
            ['nama' => 'CV Jaringan Cepat Indonesia (Contoh)', 'bidang' => 'Telekomunikasi', 'kota' => 'Karanganyar'],
            ['nama' => 'PT Sentosa Logistik Jawa (Contoh)', 'bidang' => 'Logistik & Administrasi', 'kota' => 'Boyolali'],
        ];

        $mitraModels = [];
        foreach ($mitraDaftar as $m) {
            $mitraModels[] = MitraIndustri::query()->updateOrCreate(
                ['nama' => $m['nama']],
                [
                    'bidang' => $m['bidang'],
                    'deskripsi' => 'Mitra industri contoh yang bekerja sama dalam program PKL dan rekrutmen lulusan.',
                    'website' => 'https://contoh-mitra.invalid',
                    'logo' => 'seed/mitra.svg',
                    'alamat' => 'Kawasan Industri '.$m['kota'],
                    'is_active' => true,
                ]
            );
        }

        $lowonganDaftar = [
            ['judul' => 'Magang / PKL Junior Web & Jaringan (Contoh)', 'mitra_idx' => 0, 'jurusan' => 'TJKT', 'tipe' => TipeLowongan::MagangPkl, 'status' => StatusLowongan::Buka, 'hari' => 30],
            ['judul' => 'Staf Administrasi Pemasaran Digital (Contoh)', 'mitra_idx' => 1, 'jurusan' => 'PM', 'tipe' => TipeLowongan::Kerja, 'status' => StatusLowongan::Buka, 'hari' => 25],
            ['judul' => 'Magang / PKL Asisten Pembukuan (Contoh)', 'mitra_idx' => 2, 'jurusan' => 'AKL', 'tipe' => TipeLowongan::MagangPkl, 'status' => StatusLowongan::Buka, 'hari' => 20],
            ['judul' => 'Junior Office Administrator (Contoh)', 'mitra_idx' => 3, 'jurusan' => 'MPLB', 'tipe' => TipeLowongan::Kerja, 'status' => StatusLowongan::Buka, 'hari' => 15],
            ['judul' => 'Teknisi Instalasi Jaringan Fiber (Contoh)', 'mitra_idx' => 4, 'jurusan' => 'TJKT', 'tipe' => TipeLowongan::Kerja, 'status' => StatusLowongan::Buka, 'hari' => 10],
            ['judul' => 'Magang Operasional Arsip (Contoh Tutup)', 'mitra_idx' => 5, 'jurusan' => 'MPLB', 'tipe' => TipeLowongan::MagangPkl, 'status' => StatusLowongan::Buka, 'hari' => -5],
        ];

        foreach ($lowonganDaftar as $l) {
            LowonganBkk::query()->updateOrCreate(
                ['judul' => $l['judul']],
                [
                    'mitra_industri_id' => $mitraModels[$l['mitra_idx']]->id ?? null,
                    'jurusan_id' => $jurusan[$l['jurusan']] ?? null,
                    'tipe' => $l['tipe'],
                    'deskripsi' => 'Lowongan contoh untuk lulusan dan peserta didik SMK N 1 Surakarta.',
                    'kualifikasi' => "Lulusan / siswa aktif sesuai kompetensi keahlian.\nDisiplin, komunikatif, dan siap belajar.",
                    'lokasi' => 'Surakarta & Sekitarnya',
                    'batas_pendaftaran' => now()->addDays($l['hari'])->toDateString(),
                    'kontak_atau_link' => 'bkk@contoh.invalid',
                    'status' => $l['status'],
                ]
            );
        }
    }
}

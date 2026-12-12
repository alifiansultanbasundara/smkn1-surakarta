<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['kunci' => 'hero_judul', 'nilai' => 'SMK Negeri 1 Surakarta', 'deskripsi' => 'Judul utama hero beranda'],
            ['kunci' => 'hero_subjudul', 'nilai' => 'Pendidikan Vokasi Unggul, Berkarakter, dan Siap Bersaing di Dunia Kerja.', 'deskripsi' => 'Subjudul hero beranda'],
            ['kunci' => 'sejarah', 'nilai' => 'SMK N 1 Surakarta merupakan sekolah menengah kejuruan negeri di Kota Surakarta yang berkomitmen menyiapkan lulusan kompeten, berintegritas, dan siap kerja maupun berwirausaha. [VERIFIKASI sejarah resmi sekolah sebelum publikasi]', 'deskripsi' => 'Ringkasan sejarah sekolah'],
            ['kunci' => 'visi', 'nilai' => 'Terwujudnya lulusan SMK yang berakhlak mulia, terampil, adaptif terhadap perkembangan teknologi, dan berdaya saing global.', 'deskripsi' => 'Visi sekolah (contoh, verifikasi sebelum rilis)'],
            ['kunci' => 'misi', 'nilai' => "Menyelenggarakan pembelajaran vokasi berbasis industri dan teknologi.\nMenguatkan pendidikan karakter serta budaya kerja profesional.\nMemperluas kemitraan strategis dengan dunia usaha dan dunia industri (DUDI).\nMengembangkan potensi peserta didik melalui kegiatan akademik dan ekstrakurikuler.", 'deskripsi' => 'Misi sekolah (pisahkan tiap poin dengan baris baru)'],
            ['kunci' => 'alamat', 'nilai' => '[VERIFIKASI] Alamat resmi SMK N 1 Surakarta (cek situs resmi / Dapodik)', 'deskripsi' => 'Alamat sekolah pada footer dan profil'],
            ['kunci' => 'telepon', 'nilai' => '[VERIFIKASI]', 'deskripsi' => 'Nomor telepon sekolah'],
            ['kunci' => 'email', 'nilai' => '[VERIFIKASI]', 'deskripsi' => 'Email resmi sekolah'],
            ['kunci' => 'video_profil_youtube_id', 'nilai' => null, 'deskripsi' => 'ID video YouTube profil sekolah (11 karakter)'],
            ['kunci' => 'bobot_tugas', 'nilai' => (string) config('sekolah.bobot_nilai.tugas', 20), 'deskripsi' => 'Bobot nilai tugas (%)'],
            ['kunci' => 'bobot_ulangan_harian', 'nilai' => (string) config('sekolah.bobot_nilai.ulangan_harian', 20), 'deskripsi' => 'Bobot ulangan harian (%)'],
            ['kunci' => 'bobot_uts', 'nilai' => (string) config('sekolah.bobot_nilai.uts', 30), 'deskripsi' => 'Bobot UTS (%)'],
            ['kunci' => 'bobot_uas', 'nilai' => (string) config('sekolah.bobot_nilai.uas', 30), 'deskripsi' => 'Bobot UAS (%)'],
            ['kunci' => 'kkm', 'nilai' => (string) config('sekolah.kkm', 75), 'deskripsi' => 'Kriteria Ketuntasan Minimal'],
            ['kunci' => 'maks_ekskul_per_siswa', 'nilai' => (string) config('sekolah.maks_ekskul_per_siswa', 2), 'deskripsi' => 'Batas maksimal pendaftaran ekskul aktif per siswa'],
        ];

        foreach ($items as $item) {
            Pengaturan::query()->updateOrCreate(
                ['kunci' => $item['kunci']],
                ['nilai' => $item['nilai'], 'deskripsi' => $item['deskripsi']]
            );
        }
    }
}

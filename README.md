# Portal Website & Sistem Akademik SMK N 1 Surakarta

Aplikasi web sekolah **SMK N 1 Surakarta** berbasis **Laravel 13**, **MySQL 8**, dan **Bootstrap 5.3** yang mengintegrasikan halaman profil publik dengan dashboard terpadu untuk 3 peran (**Admin**, **Guru**, dan **Siswa**).

## Fitur Utama

- **Halaman Publik (7 Menu Terpisah + Login):** Beranda (hero carousel, statistik real-time DB, sambutan/video profil, berita terbaru, galeri, jurusan, info BKK), Profil Sekolah (visi, misi, sejarah, Tabel Informasi Profil Sekolah), Kompetensi Keahlian, Ekstrakurikuler, Berita (index + detail `/berita/{slug}`), Galeri Foto & Video (filter kategori + GLightbox + embed `youtube-nocookie`), serta BKK & Mitra Industri.
- **Dashboard Admin (`/admin`):** Ringkasan & grafik Chart.js, CRUDS Siswa (+ akun otomatis & riwayat kelas), Pegawai/Guru (+ akun otomatis & mapel terderivasi), Tahun Ajaran, Jurusan, Kelas, Mata Pelajaran, Penugasan Mengajar & Jadwal (dengan deteksi bentrok guru/kelas), Persetujuan Ekskul (`lockForUpdate`), serta CRUDS Konten Publik & Pengaturan Situs.
- **Dashboard Guru (`/guru`):** Jadwal mengajar hari ini, pintasan isi presensi, grafik rata-rata nilai, serta pusat kerja per penugasan (Daftar Siswa, Rekap & Input Penilaian, Materi Pembelajaran, Tugas Praktik & Penilaian Pengumpulan, Presensi Digital & Bukti Surat).
- **Dashboard Siswa (`/siswa`):** Ringkasan akademik, jadwal hari ini, grafik nilai & kehadiran, Biodata & Riwayat Kelas, Transkrip Nilai real-time (dengan rincian per penilaian), Materi, Pengumpulan Tugas (file/link + kirim ulang/tarik sebelum dinilai), Rekap Presensi, dan Pendaftaran Ekstrakurikuler.
- **Perintah Artisan Teks:** `php artisan sekolah:statistik` dan `php artisan sekolah:cek-integritas`.

## Prasyarat Sistem

- PHP 8.4 (melalui Laravel Herd: `C:\Users\Acer\.config\herd\bin\php84\php.exe`) dengan ekstensi `pdo_mysql`, `mbstring`, `gd`, `fileinfo`, `openssl`, `intl`, `zip`.
- MySQL 8.0+ / MariaDB (`utf8mb4`).
- Node.js & pnpm / npm untuk build aset Vite.
- Composer 2.x.

## Langkah Instalasi

```bash
composer install
pnpm install          # atau npm install pada lingkungan dengan npm normal
cp .env.example .env
php artisan key:generate
# Buat database kosong `smkn1_surakarta` (utf8mb4_unicode_ci) di MySQL, lalu sesuaikan .env
php artisan migrate:fresh --seed
php artisan storage:link
pnpm run build        # atau npm run build
```

## Menjalankan di Laravel Herd

1. Pastikan folder proyek berada di direktori parkir Herd (`C:\Users\Acer\Herd\smkn1-surakarta`) dan layanan MySQL aktif pada port `3306`.
2. Akses melalui peramban pada `http://smkn1-surakarta.test` (atau jalankan `php artisan serve`).
3. Daftar akun demo tersedia di [docs/DEMO_ACCOUNTS.md](docs/DEMO_ACCOUNTS.md).

## Batas Unggahan PHP (`php.ini`)

Aplikasi mendukung unggahan berkas materi & tugas hingga **10 MB** (dikonfigurasi di `config/sekolah.php`). Pastikan konfigurasi PHP Herd (`C:\Users\Acer\.config\herd\bin\php84\php.ini`) memiliki nilai minimal:

```ini
upload_max_filesize = 12M
post_max_size = 16M
```

Jika lebih kecil (bawaan Herd: `upload_max_filesize = 2M`, `post_max_size = 8M`), unggahan >2 MB akan ditolak oleh PHP sebelum mencapai Laravel dan aplikasi akan menampilkan pesan ramah melalui penanganan `PostTooLargeException`.

## Komponen Pre-existing (Library)

| Library | Sumber | Fungsi |
| --- | --- | --- |
| `bootstrap` & `@popperjs/core` | npm | Grid responsif, navbar, modal, carousel, offcanvas, tabel, form |
| `bootstrap-icons` | npm | Ikon antarmuka |
| `aos` | npm | Animasi gulir halaman publik |
| `chart.js` | npm | Grafik batang dan donat di dashboard |
| `sweetalert2` | npm | Dialog konfirmasi hapus dan toast notifikasi |
| `glightbox` | npm | Lightbox galeri foto dan video |
| `@fontsource/inter` | npm | Font lokal tanpa ketergantungan CDN |
| `laravel-lang/common` | composer | Terjemahan pesan validasi Bahasa Indonesia |
| `laravel/pint` | composer (dev) | Pemformatan standar PSR-12 |

## Struktur Folder Ringkas

- `app/Enums/` — PHP Backed Enums (role, status, jenis nilai, hari, tipe).
- `app/Http/Controllers/{Public,Admin,Guru,Siswa,Auth,Shared}/` — Controller tipis per area peran.
- `app/Http/Requests/` — FormRequest validasi input dan otorisasi.
- `app/Http/Middleware/` — `EnsureRole` (`role`) dan `SecurityHeaders`.
- `app/Models/` — Model Eloquent dengan `$table` dan `$fillable` eksplisit.
- `app/Policies/` — Policy kepemilikan data untuk mencegah IDOR.
- `app/Services/` — Logika bisnis (`AkunService`, `NilaiService`, `JadwalService`, `PresensiService`, `TugasService`, `EkskulService`, `RiwayatKelasService`, `BerkasService`, `StatistikService`).
- `app/Console/Commands/` — `sekolah:statistik` dan `sekolah:cek-integritas`.
- `routes/{web,admin,guru,siswa}.php` — Rute terpisah per peran.
- `docs/` — Dokumentasi demo, skills, keputusan teknis, ERD, verifikasi data seed, dan log error.

## Verifikasi & Pengujian

```bash
php artisan migrate:fresh --seed
php artisan test
./vendor/bin/pint --test
php artisan sekolah:statistik
php artisan sekolah:cek-integritas
```

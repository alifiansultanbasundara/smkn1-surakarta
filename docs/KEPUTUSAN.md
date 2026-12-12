# Catatan Keputusan Teknis (`docs/KEPUTUSAN.md`)

Keputusan implementasi di luar atau melengkapi spesifikasi:

1. **PHP & Database Runtime**: Menggunakan PHP 8.4.13 milik Herd (`C:\Users\Acer\.config\herd\bin\php84\php.exe`) dan MySQL 8.0.30 karena PHP 8.5 di PATH sistem tidak memuat ekstensi `pdo_mysql`/`mbstring`.
2. **Laravel 13 Skeleton**: `composer create-project laravel/laravel` memasang Laravel v13 (kompatibel PHP 8.4). Konfigurasi middleware dan exception tetap mengikuti `bootstrap/app.php` bergaya Laravel 11+.
3. **Kebijakan Keterlambatan Tugas**: Pengumpulan tugas yang melewati `batas_waktu` tetap diterima dengan penanda `terlambat = true`, dan status keterlambatan dihitung dari `dikumpulkan_pada > batas_waktu` sesuai `09_DASHBOARD_SISWA.md`.
4. **Lokalisasi Bahasa Indonesia**: Memakai `laravel-lang/common` (`lang/id`) jika berhasil dipasang; jika ada string khusus domain sekolah yang belum tercakup, dilengkapi manual di `lang/id/validation.php`.
5. **Pengaturan Nilai & Ekskul**: Nilai default bobot (20/20/30/30), KKM (75), predikat (A≥90, B≥80, C≥70, D<70), dan batas ekskul (2) disimpan di `config/sekolah.php` dan dapat ditimpa oleh tabel `pengaturan` yang dikelola Admin.
6. **Pendaftaran Ekskul Ulang**: Siswa yang pendaftarannya pernah `ditolak` atau `dibatalkan` boleh mendaftar ulang pada ekskul yang sama dengan memperbarui baris pendaftaran yang sudah ada (`updateOrCreate` pada kombinasi unik `siswa_id`, `ekstrakurikuler_id`, `tahun_ajaran_id`).

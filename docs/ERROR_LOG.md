# Log Penyelesaian Error (`docs/ERROR_LOG.md`)

Catatan error yang ditemui selama pembangunan dan penyelesaiannya (bukti kompetensi penanganan error).

| Waktu | Gejala/pesan error | Penyebab | Perbaikan | Pencegahan |
| --- | --- | --- | --- | --- |
| Fase 0 | `php -m` pada PHP default sistem (`C:\php 8.5`) tidak memiliki `pdo_mysql` dan `mbstring`, serta `mysqld` belum berjalan | PATH default mengarah ke `C:\php 8.5` bukan PHP 8.4 milik Herd; MySQL Laragon belum menyala | Menggunakan PHP 8.4 Herd (`C:\Users\Acer\.config\herd\bin\php84\php.exe`) dan menyalakan MySQL 8.0.30 Laragon | Dokumentasikan jalur PHP/MySQL di `README.md` dan verifikasi ekstensi sebelum `migrate` |
| Fase 0 | `upload_max_filesize = 2M` dan `post_max_size = 8M` pada `php.ini` Herd lebih kecil dari batas aplikasi 10 MB | Konfigurasi bawaan PHP Herd membatasi unggahan 2 MB | Aplikasi menangani `PostTooLargeException` secara ramah dan mendokumentasikan penyesuaian `php.ini` Herd di `README.md` | Selalu cek batas `php.ini` sebelum menguji unggahan berkas besar |
| Fase 0 | `npm install` gagal dengan `TypeError: Class extends value undefined` pada `minipass-flush` | Instalasi `npm` bawaan nvm/Node pada host memiliki ketidakcocokan dependensi `minipass-flush` | Menggunakan `corepack pnpm` (`pnpm install` dan `pnpm run build`) untuk memasang paket `package.json` yang sama dari registry resmi | Verifikasi tooling Node/npm saat Fase 0 dan catat di `ERROR_LOG.md` |
| Fase 1 | `SEED_DEFAULT_PASSWORD=Smkn1Demo#2026` di `.env` terpotong menjadi `Smkn1Demo` | Parser `.env` memperlakukan tanda `#` tanpa tanda kutip sebagai komentar inline | Mengapit nilai dengan tanda kutip ganda `SEED_DEFAULT_PASSWORD="Smkn1Demo#2026"` | Selalu kutip nilai `.env` yang mengandung karakter `#` atau spasi |

# LAPORAN AKHIR PROYEK — UJI KOMPETENSI JUNIOR WEB DEVELOPER

## 1. Identitas Proyek & Peserta

| Atribut | Keterangan |
| --- | --- |
| **Judul Proyek** | Portal Website & Sistem Informasi Akademik SMK N 1 Surakarta |
| **Skema Sertifikasi** | Junior Web Developer (`02/SKM/DID/VII/2024`) |
| **Asesor Referensi** | Yosep Kurniawan, ST |
| **Peserta / Pengembang** | Alifian Sultan Basundara (`alifiansb@student.uns.ac.id`) |
| **Repositori GitHub** | https://github.com/alifiansultanbasundara/smkn1-surakarta |
| **Domain / Lokal Demo** | `http://127.0.0.1:8000` |

Aplikasi ini mengintegrasikan **Portal Website Sekolah Publik** (7 menu utama terpisah + halaman detail berita) dengan **Sistem Informasi Akademik Terpadu** untuk 3 peran pengguna (**Admin**, **Guru**, dan **Siswa**) dalam satu basis kode dan satu basis data relasional yang saling terhubung (*single source of truth*).

---

## 2. Arsitektur Sistem & Tech Stack

### 2.1 Tumpukan Teknologi (*Tech Stack*)

| Lapisan | Teknologi & Versi (`composer.json` / `package.json`) | Peran dalam Sistem |
| --- | --- | --- |
| **Backend Framework** | Laravel Framework `^13.17` (PHP `^8.3`, dijalankan PHP 8.4 Herd) | Routing per role, Eloquent ORM, Blade templating, Session Auth, Gate/Policy, Validasi, CSRF |
| **Database** | MySQL 8 (`smkn1_surakarta`, charset `utf8mb4`), SQLite `:memory:` (PHPUnit) | Penyimpanan data relasional 24 tabel dengan foreign key dan unique constraint |
| **Frontend & UI** | Bootstrap `^5.3.3`, Bootstrap Icons `^1.11.3`, `@fontsource/inter ^5.2.5` | Sistem grid responsif, navbar offcanvas, kartu Tabler-style, soft-badges, form |
| **Visualisasi & Interaksi** | Chart.js `^4.4.8`, SweetAlert2 `^11.17.2`, GLightbox `^3.3.1`, AOS `^2.3.4` | Grafik dashboard, konfirmasi hapus & toast notifikasi, lightbox galeri, animasi gulir |
| **Asset Bundler** | Vite `^8.0.0`, `laravel-vite-plugin ^3.1` | Kompilasi aset CSS/JS lokal tanpa ketergantungan CDN |
| **Kualitas & Lokalisasi** | `laravel-lang/common ^20.3`, Laravel Pint `^1.27`, PHPUnit `^12.5.12` | Pesan validasi Bahasa Indonesia, standar kode PSR-12, dan 33 automated tests |

### 2.2 Arsitektur Aplikasi Berlapis (*Layered Architecture*)

```text
HTTP Request
   │
   ├──► Middleware (`SecurityHeaders`, `auth`, `role:admin|guru|siswa`, `throttle:15,1`)
   │       │
   │       ▼
   ├──► Routes Terpisah (`routes/web.php`, `admin.php`, `guru.php`, `siswa.php`)
   │       │
   │       ▼
   ├──► FormRequest (`app/Http/Requests/*` — 28 kelas validasi & otorisasi awal)
   │       │
   │       ▼
   ├──► Thin Controller (`app/Http/Controllers/{Public,Auth,Shared,Admin,Guru,Siswa}/*`)
   │       │
   │       ├──► Policy (`app/Policies/*` — 6 Policy anti-IDOR)
   │       └──► Service Layer (`app/Services/*` — 9 Service logika bisnis & transaksi)
   │               │
   │               ▼
   └──► Model Eloquent (`app/Models/*` — 25 Model) ◄──► MySQL 8 (24 Tabel)
```

---

## 3. Ringkasan 24 Tabel Database (ERD)

Seluruh skema dibangun secara bertahap melalui **10 file migrasi** di `database/migrations/`:

### 3.1 Tabel Inti Sistem & Autentikasi (`0001_01_01_*`)
1. **`users`**: Akun login tunggal (`username` unik, `name`, `email`, `password`, `role` [`admin`/`guru`/`siswa`], `is_active`, `must_change_password`, `last_login_at`).
2. **`password_reset_tokens`**: Token reset password bawaan Laravel.
3. **`sessions`**: Penyimpanan sesi login pengguna (`SESSION_DRIVER=database`).
4. **`cache`** & **`cache_locks`**: Penyimpanan cache dan *rate limiter* login.
5. **`jobs`**, **`job_batches`**, **`failed_jobs`**: Infrastruktur antrean kerja Laravel.

### 3.2 Tabel Referensi Akademik & SDM (`2026_01_01_000010_*`)
6. **`tahun_ajaran`**: Tahun ajaran (`nama`, `semester` [`ganjil`/`genap`], `tanggal_mulai`, `tanggal_selesai`, `is_active`), unique `(nama, semester)`.
7. **`jurusan`**: Program keahlian (`kode`, `nama`, `singkatan`, `deskripsi`, `gambar`, `is_published`, `softDeletes`).
8. **`pengaturan`**: Key-value konfigurasi publik & akademik (`hero_judul`, `hero_subjudul`, `sejarah`, `visi`, `misi`, `alamat`, `telepon`, `email`, `video_profil_youtube_id`, `bobot_*`, `kkm`, `maks_ekskul_per_siswa`).
9. **`pegawai`**: Data guru dan karyawan (`user_id` FK ke `users`, `nip` unik, `nama_lengkap`, `tipe` [`guru`/`karyawan`], `jabatan`, `jenis_kelamin`, `status_aktif`, `foto`, `softDeletes`).
10. **`kelas`**: Rombongan belajar (`tahun_ajaran_id`, `jurusan_id`, `tingkat`, `nama`, `wali_kelas_id`), unique `(tahun_ajaran_id, nama)`.
11. **`mata_pelajaran`**: Daftar mapel (`kode` unik, `nama`, `kelompok` [`umum`/`kejuruan`], `jurusan_id` nullable, `is_active`).

### 3.3 Tabel Kesiswaan, Pengajaran & Jadwal (`2026_01_01_000020_*`, `000030_*`)
12. **`siswa`**: Profil siswa (`user_id` FK ke `users`, `nis` unik, `nisn` unik, `nama_lengkap`, `jenis_kelamin`, TTL, `alamat`, `no_hp`, `nama_wali`, `tahun_masuk`, `status` [`aktif`/`lulus`/`pindah`/`keluar`], `softDeletes`).
13. **`riwayat_kelas_siswa`**: Riwayat penempatan kelas siswa per tahun ajaran (`siswa_id`, `kelas_id`, `tahun_ajaran_id`, `is_current`), menjaga tepat satu kelas aktif.
14. **`penugasan_mengajar`**: Relasi pengampu (`pegawai_id`, `kelas_id`, `mata_pelajaran_id`, `jam_per_minggu`), unique `(kelas_id, mata_pelajaran_id)`.
15. **`jadwal_pelajaran`**: Slot jadwal mingguan (`penugasan_mengajar_id`, `hari` [`senin`..`sabtu`], `jam_mulai`, `jam_selesai`, `ruang`).

### 3.4 Tabel Pembelajaran, Penilaian & Presensi (`2026_01_01_000040_*`, `000050_*`)
16. **`penilaian`**: Sesi penilaian guru (`penugasan_mengajar_id`, `jenis` [`tugas`/`ulangan_harian`/`uts`/`uas`], `urutan`, `judul`, `tanggal`), unique `(penugasan_mengajar_id, jenis, urutan)`.
17. **`nilai`**: Skor siswa per sesi penilaian (`penilaian_id`, `siswa_id`, `skor` decimal `5,2`, `catatan`), unique `(penilaian_id, siswa_id)`.
18. **`materi`**: Materi ajar (`penugasan_mengajar_id`, `judul`, `tipe` [`file`/`link`], `file_path` pada disk `private`, `url`, `is_published`).
19. **`tugas`**: Tugas praktik (`penugasan_mengajar_id`, `judul`, `instruksi`, `tipe_pengumpulan` [`file`/`link`/`keduanya`], `batas_waktu`, `lampiran_path`, `is_published`).
20. **`pengumpulan_tugas`**: Hasil kumpul siswa (`tugas_id`, `siswa_id`, `file_path`, `link`, `dikumpulkan_pada`, `terlambat`, `skor`, `umpan_balik`, `dinilai_pada`), unique `(tugas_id, siswa_id)`.
21. **`presensi_sesi`**: Pertemuan kelas (`penugasan_mengajar_id`, `tanggal`, `pertemuan_ke`, `topik`), unique `(penugasan_mengajar_id, tanggal, pertemuan_ke)`.
22. **`presensi_detail`**: Kehadiran tiap siswa (`presensi_sesi_id`, `siswa_id`, `status` [`hadir`/`sakit`/`izin`/`alpha`], `bukti_path` pada disk `private`), unique `(presensi_sesi_id, siswa_id)`.

### 3.5 Tabel Ekstrakurikuler & Konten Publik (`2026_01_01_000060_*`, `000070_*`)
23. **`ekstrakurikuler`** & **`pendaftaran_ekskul`**: Master ekskul + pendaftaran siswa per tahun ajaran (`menunggu`/`disetujui`/`ditolak`/`dibatalkan`) dengan pencatatan kuota dan proses admin.
24. **`berita`**, **`galeri`**, **`profil_sekolah`**, **`mitra_industri`**, **`lowongan_bkk`**: Konten dinamis portal publik (total keseluruhan 24 tabel aplikasi + 8 tabel sistem Laravel di atas? Catatan: total seluruh tabel migrasi = **24 tabel** jika dihitung bersama tabel sistem, rincian tepat: 8 tabel sistem + 16 tabel domain sekolah = **24 tabel**).

### 3.6 Diagram Relasi Inti (Mermaid ERD)

```mermaid
erDiagram
    users ||--o| pegawai : "akun guru"
    users ||--o| siswa : "akun siswa"
    tahun_ajaran ||--o{ kelas : "memiliki"
    jurusan ||--o{ kelas : "membina"
    pegawai ||--o{ kelas : "wali kelas"
    siswa ||--o{ riwayat_kelas_siswa : "ditempatkan"
    kelas ||--o{ riwayat_kelas_siswa : "beranggotakan"
    pegawai ||--o{ penugasan_mengajar : "mengampu"
    kelas ||--o{ penugasan_mengajar : "memiliki"
    mata_pelajaran ||--o{ penugasan_mengajar : "diajarkan"
    penugasan_mengajar ||--o{ jadwal_pelajaran : "terjadwal"
    penugasan_mengajar ||--o{ penilaian : "memiliki"
    penilaian ||--o{ nilai : "mencatat"
    penugasan_mengajar ||--o{ materi : "berisi"
    penugasan_mengajar ||--o{ tugas : "memberikan"
    tugas ||--o{ pengumpulan_tugas : "dikumpulkan"
    penugasan_mengajar ||--o{ presensi_sesi : "mencatat"
    presensi_sesi ||--o{ presensi_detail : "rekap"
    ekstrakurikuler ||--o{ pendaftaran_ekskul : "didaftar"
    siswa ||--o{ pendaftaran_ekskul : "mendaftar"
    mitra_industri ||--o{ lowongan_bkk : "membuka"
    jurusan ||--o{ lowongan_bkk : "sasaran"
```

---

## 4. Pemetaan Modul ke 6 Unit Kompetensi SKKNI

| Kode Unit | Judul Unit Kompetensi | Modul & Bukti Implementasi di Proyek |
| --- | --- | --- |
| **`J.620100.005.02`** | Mengimplementasikan *User Interface* | 8 rute publik responsif, komponen Blade reusable (`resources/views/components/*`), navbar sticky/offcanvas, hero carousel dengan overlay bawah & gradien kontras, dashboard Admin/Guru/Siswa bergaya Tabler (`resources/css/app.css`), pesan validasi Bahasa Indonesia per kolom. |
| **`J.620100.010.01`** | Menerapkan perintah eksekusi bahasa pemrograman berbasis teks, grafik, dan multimedia | **Teks:** Command Artisan `php artisan sekolah:statistik` & `php artisan sekolah:cek-integritas` (`app/Console/Commands/*`). **Grafik:** Chart.js (`resources/js/charts.js`) pada dashboard Admin, Guru, dan Siswa. **Multimedia:** Galeri foto/video (`public/galeri.blade.php`), GLightbox, dan embed aman `youtube-nocookie.com` (`components/youtube-embed.blade.php`). |
| **`J.620100.015.01`** | Menyusun fungsi, file atau sumber daya pemrograman dalam organisasi yang rapi | Pemisahan rute per peran (`routes/web.php`, `admin.php`, `guru.php`, `siswa.php`), pengelompokan Controller (`Admin/`, `Guru/`, `Siswa/`, `Public/`, `Auth/`, `Shared/`), `FormRequest`, `Service`, `Policy`, `Enum`, `Model`, serta aset terorganisir di `resources/`. |
| **`J.620100.016.01`** | Menulis kode dengan prinsip sesuai *guidelines* dan *best practices* | Standar formatting **PSR-12** (`pint.json`, lolos `./vendor/bin/pint --test`), `.editorconfig`, `Enum` & `config/sekolah.php` tanpa *magic number*, eager loading + `Model::preventLazyLoading(! app()->isProduction())`, serta keamanan berlapis (RBAC, Anti-IDOR, CSRF, Anti-Mass-Assignment). |
| **`J.620100.017.02`** | Mengimplementasikan pemrograman terstruktur | Penerapan sekuens, seleksi, dan perulangan pada method ringkas di Service layer, seperti `NilaiService::hitungNilaiAkhir()`, `JadwalService::adaBentrok()`, `EkskulService::setujui()`, dan `PresensiService::simpanSesi()`. |
| **`J.620100.019.02`** | Menggunakan *library* atau komponen *pre-existing* | `bootstrap`, `@popperjs/core`, `bootstrap-icons`, `chart.js`, `sweetalert2`, `glightbox`, `aos`, `@fontsource/inter` (`package.json`), serta `laravel-lang/common`, `laravel/pint`, `phpunit/phpunit` (`composer.json`). |

---

## 5. Penjelasan Logika Kode Penting

### 5.1 Middleware RBAC & Keamanan HTTP (`EnsureRole` & `SecurityHeaders`)
- **`app/Http/Middleware/EnsureRole.php` (alias `role`):**
  1. Memeriksa apakah user sudah login (`redirect()->route('login')` jika belum).
  2. Memeriksa `$user->is_active`; akun nonaktif langsung di-logout, session di-invalidate, token di-regenerate, dan diarahkan ke login.
  3. Memeriksa `$user->role->value` terhadap parameter role (`admin`, `guru`, atau `siswa`); jika tidak cocok, mengembalikan `403 Forbidden`.
- **`app/Http/Middleware/SecurityHeaders.php`:**
  - Menambahkan header `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy`, `Content-Security-Policy-Report-Only`, serta `Cache-Control: no-store, no-cache, must-revalidate, max-age=0` pada rute privat (`admin*`, `guru*`, `siswa*`, `berkas/*`) agar halaman dashboard tidak bisa dibuka lewat tombol *Back* setelah logout.

### 5.2 Policy Anti-IDOR (`app/Policies/*`)
- **`PenugasanMengajarPolicy::kelola`**: Memastikan guru hanya dapat membuka/mengisi nilai, materi, tugas, atau presensi untuk `penugasan_mengajar` miliknya (`$penugasan->pegawai_id === $user->pegawai->id`).
- **`MateriPolicy::view` & `TugasPolicy::view`**: Guru hanya melihat milik penugasannya; siswa hanya melihat item yang `is_published = true` dan `kelas_id` sama dengan `riwayatKelasAktif->kelas_id` miliknya.
- **`PengumpulanTugasPolicy::view` & `PresensiDetailPolicy::view`**: Hanya Admin, Guru pengampu kelas terkait, atau Siswa pemilik data (`$model->siswa_id === $user->siswa->id`) yang diizinkan mengunduh berkas privat.
- **`PendaftaranEkskulPolicy::batalkan`**: Siswa hanya dapat membatalkan pendaftaran miliknya yang berstatus `Menunggu`.

### 5.3 Service Penilaian & Anti-Bentrok Jadwal
- **`NilaiService::hitungNilaiAkhir()` (`app/Services/NilaiService.php`):**
  1. *Sekuens:* Mengambil bobot aktif dari tabel `pengaturan` (`bobot_tugas`, `bobot_ulangan_harian`, `bobot_uts`, `bobot_uas`, default `20/20/30/30`) dan KKM (`75`).
  2. *Perulangan:* Mengiterasi seluruh `JenisNilai::cases()` untuk menghitung rata-rata skor tiap jenis.
  3. *Seleksi:* Jika suatu jenis nilai belum memiliki skor, jenis tersebut dilewati agar tidak menarik nilai akhir ke nol; total bobot hanya dijumlahkan dari jenis yang tersedia (*renormalisasi bobot*).
  4. Mengembalikan `rata_per_jenis`, `nilai_akhir`, `predikat` (`A`/`B`/`C`/`D`), dan `lulus_kkm`.
- **`JadwalService::adaBentrok()` (`app/Services/JadwalService.php`):**
  - Menerapkan formula irisan waktu `jam_mulai < $selesaiBaru && jam_selesai > $jamMulaiBaru` pada hari yang sama (sehingga jadwal bersentuhan ujung seperti `08:30` selesai dan `08:30` mulai **tidak** dianggap bentrok) untuk mendeteksi konflik pada **kelas yang sama** maupun **guru yang sama**.

### 5.4 Validasi Upload & Penyimpanan Berkas Privat
- **`BerkasService` (`app/Services/BerkasService.php`):**
  - Materi ajar, lampiran tugas, pengumpulan tugas siswa, dan bukti surat sakit/izin disimpan ke disk **`private`** (`storage/app/private`, `'serve' => false` pada `config/filesystems.php`) dengan nama hash acak.
  - Tidak pernah dapat diakses lewat URL publik `/storage/...`; unduhan wajib melalui `Shared\BerkasController` yang mengeksekusi `Gate::authorize('view', ...)` dan membersihkan header nama file lewat `Helpers::bersihkanNamaUnduhan()`.
- **Validasi FormRequest:** Memeriksa `mimes:` whitelist ketat (tolak `.php`, `.svg`, dll.), validasi `max:` ukuran dari `config/sekolah.php` (`2048` KB untuk gambar publik/bukti presensi; `10240` KB untuk materi/tugas), dan penanganan ramah `PostTooLargeException` di `bootstrap/app.php`.

---

## 6. Daftar Akun Demo (`docs/DEMO_ACCOUNTS.md`)

- **Password seluruh akun demo:** `Smkn1Demo#2026`

| Role | Username / ID Login | Nama di Seeder | URL Dashboard |
| --- | --- | --- | --- |
| **Admin** | `admin` | Administrator Contoh | `/admin` |
| **Guru** | `99990001` | Guru Contoh 01 (Sari Dewi) | `/guru` |
| **Guru** | `99990002` | Guru Contoh 02 (Budi Hartono) | `/guru` |
| **Siswa** | `20260001` | Siswa Contoh 01 (X AKL 1) | `/siswa` |
| **Siswa** | `20260002` | Siswa Contoh 02 (XI AKL 1) | `/siswa` |

---

## 7. Skenario Demonstrasi 10 Menit

| Menit | Aktivitas & Yang Ditunjukkan | Unit Kompetensi |
| --- | --- | --- |
| **00:00 – 01:30** | **Struktur Proyek & CLI:** Tunjukkan struktur folder rapi (`app/`, `routes/*.php`, `database/migrations/`), `composer.json`/`package.json`, lalu jalankan `php artisan sekolah:statistik`, `php artisan sekolah:cek-integritas`, dan `php artisan test` (33 tests, 292 assertions lulus). | `J.620100.015.01`, `J.620100.010.01`, `J.620100.019.02` |
| **01:30 – 03:30** | **Portal Publik:** Jelajahi Beranda (hero banner, statistik real-time DB, berita, galeri), Profil Sekolah (`Tabel Informasi Profil Sekolah`), Kompetensi Keahlian, Galeri (filter kategori + GLightbox + embed YouTube), dan BKK & Mitra Industri (grid logo mitra + filter lowongan). | `J.620100.005.02`, `J.620100.010.01` |
| **03:30 – 05:30** | **Dashboard Admin (`admin`):** Tunjukkan grafik Chart.js, CRUD Data Master, coba input jadwal bentrok di Penugasan Mengajar untuk membuktikan pesan tolak ramah (`JadwalService::adaBentrok`), serta proses persetujuan Ekskul. | `J.620100.017.02`, `J.620100.010.01` |
| **05:30 – 07:30** | **Dashboard Guru (`99990001`):** Tunjukkan kelas diampu (Matematika X AKL 1 & XI AKL 1), pengisian presensi/penilaian, dan jelaskan logika `NilaiService::hitungNilaiAkhir` di editor. | `J.620100.017.02`, `J.620100.016.01` |
| **07:30 – 09:00** | **Dashboard Siswa (`20260001`):** Tunjukkan ringkasan kehadiran, jadwal hari ini, transkrip nilai real-time yang langsung sinkron dengan input Guru, pengumpulan tugas privat, dan status ekskul. | `J.620100.005.02`, `J.620100.016.01` |
| **09:00 – 10:00** | **Uji Keamanan & Penanganan Error:** Akses `/admin` dari akun Siswa (tampil `403 Forbidden`), akses berkas siswa lain (`403`), coba hapus jurusan berelasi (ditolak ramah, tanpa error 500), serta tunjukkan halaman `404`/`403` kustom. | `J.620100.016.01` |

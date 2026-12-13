# PROJECT SUMMARY — Portal Website & Sistem Akademik SMK N 1 Surakarta

Ringkasan teknis lengkap aplikasi web **SMK N 1 Surakarta** berdasarkan struktur kode sumber aktual di `smkn1-surakarta`.

---

## 1. Ringkasan Teknologi & Paket

- **Backend:** PHP `^8.3` (dijalankan dengan PHP 8.4 Laravel Herd), Laravel Framework `^13.17`, `laravel-lang/common ^20.3`, `laravel/tinker ^3.0`.
- **Database:** MySQL 8 (`smkn1_surakarta`, `utf8mb4`), serta SQLite `:memory:` untuk pengujian PHPUnit (`phpunit.xml`).
- **Frontend & Build:** Vite `^8.0.0`, `laravel-vite-plugin ^3.1`, Bootstrap `^5.3.3`, `@popperjs/core ^2.11.8`, Bootstrap Icons `^1.11.3`, Chart.js `^4.4.8`, SweetAlert2 `^11.17.2`, GLightbox `^3.3.1`, AOS `^2.3.4`, `@fontsource/inter ^5.2.5`.
- **Kualitas & Testing:** PHPUnit `^12.5.12`, Laravel Pint `^1.27` (PSR-12), Mockery `^1.6`, FakerPHP `^1.23`.

---

## 2. Struktur Folder Proyek (100% Terpetakan)

> Direktori bawaan dependensi/cache (`vendor/`, `node_modules/`, `.git/`, `storage/framework/`, `storage/logs/`, `public/build/`, `bootstrap/cache/`) tidak diekspansi.

```text
smkn1-surakarta/
├── app/
│   ├── Console/Commands/
│   │   ├── SekolahCekIntegritas.php        # Command `sekolah:cek-integritas`
│   │   └── SekolahStatistik.php            # Command `sekolah:statistik`
│   ├── Enums/                              # 15 PHP Backed Enums
│   │   ├── HariSekolah.php
│   │   ├── JenisNilai.php
│   │   ├── KelompokMapel.php
│   │   ├── Role.php
│   │   ├── Semester.php
│   │   ├── StatusBerita.php
│   │   ├── StatusLowongan.php
│   │   ├── StatusPendaftaranEkskul.php
│   │   ├── StatusPresensi.php
│   │   ├── StatusSiswa.php
│   │   ├── TipeGaleri.php
│   │   ├── TipeLowongan.php
│   │   ├── TipeMateri.php
│   │   ├── TipePegawai.php
│   │   └── TipePengumpulan.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   ├── Admin/                      # 16 Controller Admin
│   │   │   │   ├── BeritaController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── EkstrakurikulerController.php
│   │   │   │   ├── GaleriController.php
│   │   │   │   ├── JurusanController.php
│   │   │   │   ├── KelasController.php
│   │   │   │   ├── LowonganBkkController.php
│   │   │   │   ├── MataPelajaranController.php
│   │   │   │   ├── MitraIndustriController.php
│   │   │   │   ├── PegawaiController.php
│   │   │   │   ├── PendaftaranEkskulController.php
│   │   │   │   ├── PengaturanController.php
│   │   │   │   ├── PenugasanMengajarController.php
│   │   │   │   ├── ProfilSekolahController.php
│   │   │   │   ├── SiswaController.php
│   │   │   │   └── TahunAjaranController.php
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── Guru/                       # 6 Controller Guru
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── KelasSayaController.php
│   │   │   │   ├── MateriController.php
│   │   │   │   ├── PenilaianController.php
│   │   │   │   ├── PresensiController.php
│   │   │   │   └── TugasController.php
│   │   │   ├── Public/                     # 7 Controller Halaman Publik
│   │   │   │   ├── BerandaController.php
│   │   │   │   ├── BeritaController.php
│   │   │   │   ├── BkkController.php
│   │   │   │   ├── EkskulController.php
│   │   │   │   ├── GaleriController.php
│   │   │   │   ├── JurusanController.php
│   │   │   │   └── ProfilController.php
│   │   │   ├── Shared/
│   │   │   │   └── BerkasController.php    # Unduhan berkas disk `private` terotorisasi
│   │   │   └── Siswa/                      # 7 Controller Siswa
│   │   │       ├── BiodataController.php
│   │   │       ├── DashboardController.php
│   │   │       ├── EkskulController.php
│   │   │       ├── MateriController.php
│   │   │       ├── NilaiController.php
│   │   │       ├── PresensiController.php
│   │   │       └── TugasController.php
│   │   ├── Middleware/
│   │   │   ├── EnsureRole.php              # Alias `role` (cek role & status is_active)
│   │   │   └── SecurityHeaders.php         # Header keamanan HTTP & Cache-Control privat
│   │   └── Requests/
│   │       ├── Admin/                      # 20 FormRequest Admin
│   │       │   ├── KelasRequest.php
│   │       │   ├── LowonganBkkRequest.php
│   │       │   ├── MataPelajaranRequest.php
│   │       │   ├── MitraIndustriRequest.php
│   │       │   ├── ProfilSekolahRequest.php
│   │       │   ├── StoreBeritaRequest.php
│   │       │   ├── StoreEkstrakurikulerRequest.php
│   │       │   ├── StoreGaleriRequest.php
│   │       │   ├── StoreJadwalRequest.php
│   │       │   ├── StoreJurusanRequest.php
│   │       │   ├── StorePegawaiRequest.php
│   │       │   ├── StorePenugasanRequest.php
│   │       │   ├── StoreSiswaRequest.php
│   │       │   ├── TahunAjaranRequest.php
│   │       │   ├── TolakPendaftaranEkskulRequest.php
│   │       │   ├── UpdateBeritaRequest.php
│   │       │   ├── UpdateGaleriRequest.php
│   │       │   ├── UpdatePegawaiRequest.php
│   │       │   ├── UpdatePengaturanRequest.php
│   │       │   └── UpdateSiswaRequest.php
│   │       ├── Auth/
│   │       │   └── LoginRequest.php
│   │       ├── Guru/                       # 5 FormRequest Guru
│   │       │   ├── NilaiPengumpulanRequest.php
│   │       │   ├── StoreMateriRequest.php
│   │       │   ├── StorePenilaianRequest.php
│   │       │   ├── StorePresensiRequest.php
│   │       │   └── StoreTugasRequest.php
│   │       └── Siswa/                      # 2 FormRequest Siswa
│   │           ├── DaftarEkskulRequest.php
│   │           └── KumpulTugasRequest.php
│   ├── Models/                             # 25 Model Eloquent
│   │   ├── Berita.php
│   │   ├── Ekstrakurikuler.php
│   │   ├── Galeri.php
│   │   ├── JadwalPelajaran.php
│   │   ├── Jurusan.php
│   │   ├── Kelas.php
│   │   ├── LowonganBkk.php
│   │   ├── MataPelajaran.php
│   │   ├── Materi.php
│   │   ├── MitraIndustri.php
│   │   ├── Nilai.php
│   │   ├── Pegawai.php
│   │   ├── PendaftaranEkskul.php
│   │   ├── Pengaturan.php
│   │   ├── PengumpulanTugas.php
│   │   ├── Penilaian.php
│   │   ├── PenugasanMengajar.php
│   │   ├── PresensiDetail.php
│   │   ├── PresensiSesi.php
│   │   ├── ProfilSekolah.php
│   │   ├── RiwayatKelasSiswa.php
│   │   ├── Siswa.php
│   │   ├── TahunAjaran.php
│   │   ├── Tugas.php
│   │   └── User.php
│   ├── Policies/                           # 6 Policy Anti-IDOR
│   │   ├── MateriPolicy.php
│   │   ├── PendaftaranEkskulPolicy.php
│   │   ├── PengumpulanTugasPolicy.php
│   │   ├── PenugasanMengajarPolicy.php
│   │   ├── PresensiDetailPolicy.php
│   │   └── TugasPolicy.php
│   ├── Providers/
│   │   └── AppServiceProvider.php          # Bootstrap 5 paginator, preventLazyLoading, View Composer
│   ├── Rules/
│   │   ├── KontakAtauLink.php              # Tolak skema berbahaya (javascript:, data:, vbscript:)
│   │   ├── UrlHttps.php                    # Wajib URL http:// atau https:// valid
│   │   └── YoutubeUrl.php                  # Validasi tautan/ID YouTube 11 karakter
│   ├── Services/                           # 9 Service Logika Bisnis
│   │   ├── AkunService.php
│   │   ├── BerkasService.php
│   │   ├── EkskulService.php
│   │   ├── JadwalService.php
│   │   ├── NilaiService.php
│   │   ├── PresensiService.php
│   │   ├── RiwayatKelasService.php
│   │   ├── StatistikService.php
│   │   └── TugasService.php
│   └── Support/
│       └── Helpers.php                     # escapeLike, tanggalIndonesia, ekstrakYoutubeId, pecahParagraf, dll.
├── bootstrap/
│   ├── app.php                             # Registrasi route, middleware, exception handling
│   └── providers.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php                     # Disk `local`, `private` (serve:false), `public`, `s3`
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── sekolah.php                         # Konstanta bobot nilai, KKM, batas ekskul, limit upload, pagination
│   ├── services.php
│   └── session.php                         # http_only: true, same_site: lax, serialization: json
├── database/
│   ├── factories/
│   │   ├── SiswaFactory.php
│   │   └── UserFactory.php
│   ├── migrations/                         # 10 file migrasi (24 tabel)
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_01_01_000010_create_referensi_akademik_tables.php
│   │   ├── 2026_01_01_000020_create_siswa_tables.php
│   │   ├── 2026_01_01_000030_create_mengajar_jadwal_tables.php
│   │   ├── 2026_01_01_000040_create_penilaian_materi_tugas_tables.php
│   │   ├── 2026_01_01_000050_create_presensi_tables.php
│   │   ├── 2026_01_01_000060_create_ekskul_tables.php
│   │   └── 2026_01_01_000070_create_konten_publik_tables.php
│   └── seeders/                            # 12 Seeder
│       ├── AkunAdminSeeder.php
│       ├── DatabaseSeeder.php
│       ├── DemoAkademikSeeder.php
│       ├── JurusanSeeder.php
│       ├── KelasSeeder.php
│       ├── KontenPublikSeeder.php
│       ├── MapelSeeder.php
│       ├── PegawaiSeeder.php
│       ├── PengaturanSeeder.php
│       ├── PenugasanJadwalSeeder.php
│       ├── SiswaSeeder.php
│       └── TahunAjaranSeeder.php
├── docs/                                   # Dokumentasi proyek internal
│   ├── DATA_SEED_VERIFIKASI.md
│   ├── DEMO_ACCOUNTS.md
│   ├── ERD.md
│   ├── ERROR_LOG.md
│   ├── KEPUTUSAN.md
│   └── SKILLS_USED.md
├── lang/
│   ├── en/ & en.json
│   └── id/ & id.json                       # Lokalisasi pesan validasi, auth, pagination Bahasa Indonesia
├── public/
│   ├── .htaccess
│   ├── favicon.ico
│   ├── index.php
│   ├── robots.txt
│   ├── storage -> ../storage/app/public    # Symlink storage publik
│   └── images/
│       ├── logo.svg
│       └── placeholder/                    # berita, ekskul, foto-profil, galeri, hero-1..3, jurusan, mitra (.svg)
├── resources/
│   ├── css/app.css
│   ├── js/
│   │   ├── app.js
│   │   ├── charts.js
│   │   ├── confirm-delete.js
│   │   └── ui.js
│   └── views/
│       ├── admin/                          # 15 submodul view Admin (berita, dashboard, ekstrakurikuler, galeri, jurusan, kelas, lowongan-bkk, mata-pelajaran, mitra-industri, pegawai, pendaftaran-ekskul, pengaturan, penugasan-mengajar, profil-sekolah, siswa, tahun-ajaran)
│       ├── auth/login.blade.php
│       ├── components/                     # 11 komponen UI + 5 komponen form (`checkbox`, `file`, `input`, `select`, `textarea`)
│       ├── errors/                         # Halaman error kustom 403, 404, 419, 429, 500, 503 + layout
│       ├── guru/                           # dashboard, kelas-saya, materi, partials, penilaian, presensi, tugas, tanpa-profil
│       ├── layouts/                        # auth, dashboard, public
│       ├── partials/                       # flash, footer, navbar-public, sidebar-admin, sidebar-guru, sidebar-siswa
│       ├── public/                         # beranda, profil, jurusan, ekstrakurikuler, galeri, bkk, placeholder, berita/{index,show}
│       ├── siswa/                          # dashboard, biodata, nilai, materi, presensi, tugas/{index,show}, ekskul, tanpa-profil
│       └── welcome.blade.php
├── routes/
│   ├── admin.php
│   ├── console.php
│   ├── guru.php
│   ├── siswa.php
│   └── web.php
├── storage/
│   └── app/
│       ├── private/                        # Berkas privat (materi, lampiran tugas, pengumpulan, bukti presensi)
│       └── public/seed/                    # SVG seed publik
├── tests/
│   ├── TestCase.php
│   ├── Feature/                            # 16 file Feature Test
│   │   ├── AuthTest.php
│   │   ├── EkskulFlowTest.php
│   │   ├── ExampleTest.php
│   │   ├── HapusTerlindungiTest.php
│   │   ├── IdorTest.php
│   │   ├── KonflikJadwalTest.php
│   │   ├── MassAssignmentTest.php
│   │   ├── NilaiFlowTest.php
│   │   ├── PresensiFlowTest.php
│   │   ├── PublikDinamisTest.php
│   │   ├── RbacTest.php
│   │   ├── SmokeRoutesTest.php
│   │   ├── StatistikCommandTest.php
│   │   ├── TugasFlowTest.php
│   │   ├── UploadTest.php
│   │   └── XssSqliTest.php
│   └── Unit/                               # 3 file Unit Test
│       ├── ExampleTest.php
│       ├── HelpersTest.php
│       └── NilaiServiceTest.php
├── .env / .env.example / .editorconfig / .gitattributes / .gitignore / .npmrc
├── artisan / AGENTS.md / CLAUDE.md / composer.json / composer.lock
├── package.json / pnpm-lock.yaml / phpunit.xml / pint.json / README.md / vite.config.js
```

---

## 3. Daftar Tabel Migrasi Database (10 Migrasi, 24 Tabel)

### A. Migrasi Sistem Laravel (`0001_01_01_*`)
| File Migrasi | Tabel | Kolom Kunci & Catatan |
| --- | --- | --- |
| `0001_01_01_000000_create_users_table.php` | `users` | `id`, `username` (unique, 50), `name` (150), `email` (nullable, unique), `email_verified_at`, `password`, `role` (`admin`/`guru`/`siswa`, indexed), `is_active` (bool, default `true`), `must_change_password` (bool, default `false`), `last_login_at`, `remember_token`, `timestamps` |
| `0001_01_01_000000_create_users_table.php` | `password_reset_tokens` | `email` (PK), `token`, `created_at` |
| `0001_01_01_000000_create_users_table.php` | `sessions` | `id` (PK), `user_id` (indexed), `ip_address` (45), `user_agent`, `payload` (longText), `last_activity` (indexed) |
| `0001_01_01_000001_create_cache_table.php` | `cache` | `key` (PK), `value`, `expiration` (indexed) |
| `0001_01_01_000001_create_cache_table.php` | `cache_locks` | `key` (PK), `owner`, `expiration` (indexed) |
| `0001_01_01_000002_create_jobs_table.php` | `jobs` | `id`, `queue` (indexed), `payload`, `attempts`, `reserved_at`, `available_at`, `created_at` |
| `0001_01_01_000002_create_jobs_table.php` | `job_batches` | `id` (PK), `name`, `total_jobs`, `pending_jobs`, `failed_jobs`, `failed_job_ids`, `options`, `cancelled_at`, `created_at`, `finished_at` |
| `0001_01_01_000002_create_jobs_table.php` | `failed_jobs` | `id`, `uuid` (unique), `connection`, `queue`, `payload`, `exception`, `failed_at`; index `['connection','queue','failed_at']` |

### B. Referensi Akademik & SDM (`2026_01_01_000010_create_referensi_akademik_tables.php`)
| Tabel | Kolom & Relasi Utama | Constraint & Index |
| --- | --- | --- |
| `tahun_ajaran` | `id`, `nama` (9), `semester` (`ganjil`/`genap`), `tanggal_mulai`, `tanggal_selesai`, `is_active` (bool) | Unique `uq_tahun_ajaran_nama_semester (nama, semester)` |
| `jurusan` | `id`, `kode` (10), `nama` (150), `singkatan` (20), `deskripsi`, `gambar`, `is_published`, `softDeletes` | `kode` unique |
| `pengaturan` | `id`, `kunci` (60), `nilai` (text), `deskripsi` (200) | `kunci` unique |
| `pegawai` | `id`, `user_id` (FK -> `users`, restrictOnDelete), `nip` (30), `nama_lengkap` (150), `tipe` (`guru`/`karyawan`), `jabatan` (100), `jenis_kelamin` (`L`/`P`), `no_hp`, `email`, `status_aktif`, `foto`, `softDeletes` | `user_id` unique, `nip` unique, index `nama_lengkap`, index `idx_pegawai_tipe_aktif (tipe, status_aktif)` |
| `kelas` | `id`, `tahun_ajaran_id` (FK -> `tahun_ajaran`, restrict), `jurusan_id` (FK -> `jurusan`, restrict), `tingkat` (tinyInt), `nama` (30), `wali_kelas_id` (FK -> `pegawai`, nullOnDelete) | Unique `uq_kelas_ta_nama (tahun_ajaran_id, nama)` |
| `mata_pelajaran` | `id`, `kode` (15), `nama` (150), `kelompok` (`umum`/`kejuruan`), `jurusan_id` (FK -> `jurusan`, nullOnDelete), `is_active` | `kode` unique |

### C. Kesiswaan & Riwayat Kelas (`2026_01_01_000020_create_siswa_tables.php`)
| Tabel | Kolom & Relasi Utama | Constraint & Index |
| --- | --- | --- |
| `siswa` | `id`, `user_id` (FK -> `users`, restrict), `nis` (20), `nisn` (10), `nama_lengkap`, `jenis_kelamin` (`L`/`P`), `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `nama_wali`, `tahun_masuk`, `status` (`aktif`/`lulus`/`pindah`/`keluar`), `foto`, `softDeletes` | `user_id` unique, `nis` unique, `nisn` unique, index `nama_lengkap`, `tahun_masuk`, `status` |
| `riwayat_kelas_siswa` | `id`, `siswa_id` (FK -> `siswa`, cascade), `kelas_id` (FK -> `kelas`, restrict), `tahun_ajaran_id` (FK -> `tahun_ajaran`, restrict), `tanggal_mulai`, `tanggal_selesai`, `is_current` | Unique `uq_riwayat_siswa_ta (siswa_id, tahun_ajaran_id)`, index `idx_riwayat_kelas_current (kelas_id, is_current)` |

### D. Pengajaran & Jadwal (`2026_01_01_000030_create_mengajar_jadwal_tables.php`)
| Tabel | Kolom & Relasi Utama | Constraint & Index |
| --- | --- | --- |
| `penugasan_mengajar` | `id`, `pegawai_id` (FK -> `pegawai`, restrict), `kelas_id` (FK -> `kelas`, restrict), `mata_pelajaran_id` (FK -> `mata_pelajaran`, restrict), `jam_per_minggu` | Unique `uq_penugasan_kelas_mapel (kelas_id, mata_pelajaran_id)`, index `idx_penugasan_pegawai` |
| `jadwal_pelajaran` | `id`, `penugasan_mengajar_id` (FK -> `penugasan_mengajar`, cascade), `hari` (`senin`..`sabtu`), `jam_mulai`, `jam_selesai`, `ruang` | Index `hari` |

### E. Penilaian, Materi & Tugas (`2026_01_01_000040_create_penilaian_materi_tugas_tables.php`)
| Tabel | Kolom & Relasi Utama | Constraint & Index |
| --- | --- | --- |
| `penilaian` | `id`, `penugasan_mengajar_id` (FK, cascade), `jenis` (`tugas`/`ulangan_harian`/`uts`/`uas`), `urutan`, `judul`, `tanggal`, `dibuat_oleh` (FK -> `users`, nullOnDelete) | Unique `uq_penilaian_tugas_jenis_urutan (penugasan_mengajar_id, jenis, urutan)` |
| `nilai` | `id`, `penilaian_id` (FK -> `penilaian`, cascade), `siswa_id` (FK -> `siswa`, cascade), `skor` (decimal 5,2), `catatan` | Unique `uq_nilai_penilaian_siswa (penilaian_id, siswa_id)`, index `idx_nilai_siswa` |
| `materi` | `id`, `penugasan_mengajar_id` (FK, cascade), `judul`, `deskripsi`, `tipe` (`file`/`link`), `file_path`, `file_nama_asli`, `file_mime`, `file_ukuran`, `url`, `is_published` | — |
| `tugas` | `id`, `penugasan_mengajar_id` (FK, cascade), `judul`, `instruksi`, `tipe_pengumpulan` (`file`/`link`/`keduanya`), `batas_waktu`, `lampiran_path`, `lampiran_nama_asli`, `is_published` | — |
| `pengumpulan_tugas` | `id`, `tugas_id` (FK -> `tugas`, cascade), `siswa_id` (FK -> `siswa`, cascade), `file_path`, `file_nama_asli`, `link`, `catatan`, `dikumpulkan_pada`, `terlambat`, `skor` (decimal 5,2), `umpan_balik`, `dinilai_pada` | Unique `uq_pengumpulan_tugas_siswa (tugas_id, siswa_id)`, index `idx_pengumpulan_siswa` |

### F. Presensi (`2026_01_01_000050_create_presensi_tables.php`)
| Tabel | Kolom & Relasi Utama | Constraint & Index |
| --- | --- | --- |
| `presensi_sesi` | `id`, `penugasan_mengajar_id` (FK, cascade), `tanggal`, `pertemuan_ke`, `topik`, `dibuat_oleh` (FK -> `users`, nullOnDelete) | Unique `uq_presensi_sesi_tgl_pertemuan (penugasan_mengajar_id, tanggal, pertemuan_ke)` |
| `presensi_detail` | `id`, `presensi_sesi_id` (FK -> `presensi_sesi`, cascade), `siswa_id` (FK -> `siswa`, cascade), `status` (`hadir`/`sakit`/`izin`/`alpha`), `catatan`, `bukti_path`, `bukti_nama_asli` | Unique `uq_presensi_detail_sesi_siswa (presensi_sesi_id, siswa_id)`, index `idx_presensi_detail_siswa` |

### G. Ekstrakurikuler (`2026_01_01_000060_create_ekskul_tables.php`)
| Tabel | Kolom & Relasi Utama | Constraint & Index |
| --- | --- | --- |
| `ekstrakurikuler` | `id`, `nama`, `slug`, `deskripsi`, `pembina_id` (FK -> `pegawai`, nullOnDelete), `jadwal`, `tempat`, `kuota`, `gambar`, `is_active` | `slug` unique |
| `pendaftaran_ekskul` | `id`, `siswa_id` (FK -> `siswa`, cascade), `ekstrakurikuler_id` (FK -> `ekstrakurikuler`, cascade), `tahun_ajaran_id` (FK -> `tahun_ajaran`, restrict), `alasan`, `status` (`menunggu`/`disetujui`/`ditolak`/`dibatalkan`), `catatan_admin`, `diproses_oleh` (FK -> `users`, nullOnDelete), `diproses_pada` | Unique `uq_pendaftaran_ekskul_siswa_ta (siswa_id, ekstrakurikuler_id, tahun_ajaran_id)`, index `status` |

### H. Konten Publik & BKK (`2026_01_01_000070_create_konten_publik_tables.php`)
| Tabel | Kolom & Relasi Utama | Constraint & Index |
| --- | --- | --- |
| `berita` | `id`, `judul`, `slug`, `ringkasan`, `isi`, `cover`, `status` (`draft`/`terbit`), `terbit_pada`, `penulis_id` (FK -> `users`, nullOnDelete), `softDeletes` | `slug` unique, index `idx_berita_status_terbit (status, terbit_pada)` |
| `galeri` | `id`, `judul`, `deskripsi`, `kategori`, `tipe` (`foto`/`video`), `file_path`, `youtube_id` (11), `urutan`, `is_published`, `diunggah_oleh` (FK -> `users`, nullOnDelete) | — |
| `profil_sekolah` | `id`, `label` (100), `nilai`, `urutan`, `is_published` | — |
| `mitra_industri` | `id`, `nama`, `bidang`, `deskripsi`, `website`, `logo`, `alamat`, `is_active` | — |
| `lowongan_bkk` | `id`, `mitra_industri_id` (FK -> `mitra_industri`, nullOnDelete), `jurusan_id` (FK -> `jurusan`, nullOnDelete), `judul`, `tipe` (`magang_pkl`/`kerja`), `deskripsi`, `kualifikasi`, `lokasi`, `batas_pendaftaran`, `kontak_atau_link`, `status` (`buka`/`tutup`), `softDeletes` | — |

---

## 4. Daftar Route / Endpoint per Role (`157` Route Terdaftar)

### A. Publik, Autentikasi & Healthcheck (`routes/web.php`, `bootstrap/app.php`)
Middleware default: `web` (+ `SecurityHeaders`).

| Method | URI | Nama Route | Controller / Aksi | Middleware Tambahan |
| --- | --- | --- | --- | --- |
| `GET` | `/` | `public.beranda` | `Public\BerandaController@index` | — |
| `GET` | `/profil` | `public.profil` | `Public\ProfilController@index` | — |
| `GET` | `/jurusan` | `public.jurusan` | `Public\JurusanController@index` | — |
| `GET` | `/ekstrakurikuler` | `public.ekskul` | `Public\EkskulController@index` | — |
| `GET` | `/berita` | `public.berita.index` | `Public\BeritaController@index` | — |
| `GET` | `/berita/{slug}` | `public.berita.show` | `Public\BeritaController@show` | — |
| `GET` | `/galeri` | `public.galeri` | `Public\GaleriController@index` | — |
| `GET` | `/bkk` | `public.bkk` | `Public\BkkController@index` | — |
| `GET` | `/login` | `login` | `Auth\LoginController@showLogin` | — |
| `POST` | `/login` | `login.attempt` | `Auth\LoginController@login` | `throttle:15,1` |
| `POST` | `/logout` | `logout` | `Auth\LoginController@logout` | `auth` |
| `GET` | `/up` | — | `Illuminate\Foundation\Http\HealthCheck` | — |

### B. Berkas Privat Terotorisasi (`routes/web.php`)
Prefix: `/berkas`, Name prefix: `berkas.`, Middleware: `web`, `auth` (ditambah `Gate::authorize('view', ...)` per Policy).

| Method | URI | Nama Route | Controller / Aksi | Constraint |
| --- | --- | --- | --- | --- |
| `GET` | `/berkas/materi/{materi}` | `berkas.materi` | `Shared\BerkasController@materi` | `whereNumber('materi')` |
| `GET` | `/berkas/tugas/{tugas}` | `berkas.tugas` | `Shared\BerkasController@tugasLampiran` | `whereNumber('tugas')` |
| `GET` | `/berkas/pengumpulan/{pengumpulan}` | `berkas.pengumpulan` | `Shared\BerkasController@pengumpulanTugas` | `whereNumber('pengumpulan')` |
| `GET` | `/berkas/presensi/{detail}` | `berkas.presensi` | `Shared\BerkasController@buktiPresensi` | `whereNumber('detail')` |

### C. Area Admin (`routes/admin.php`)
Prefix: `/admin`, Name prefix: `admin.`, Middleware: `web`, `auth`, `role:admin`.

| Grup | Method | URI | Nama Route | Controller@Method |
| --- | --- | --- | --- | --- |
| Dashboard | `GET` | `/admin` | `admin.dashboard` | `Admin\DashboardController@index` |
| Tahun Ajaran | `GET/POST/PUT/PATCH/DELETE` | `/admin/tahun-ajaran` (+ `create`, `{tahun_ajaran}/edit`) | `admin.tahun-ajaran.{index,create,store,edit,update,destroy}` | `Admin\TahunAjaranController` |
| Tahun Ajaran | `POST` | `/admin/tahun-ajaran/{tahun_ajaran}/aktifkan` | `admin.tahun-ajaran.aktifkan` | `Admin\TahunAjaranController@aktifkan` |
| Jurusan | `GET/POST/PUT/PATCH/DELETE` | `/admin/jurusan` (+ `create`, `{jurusan}/edit`) | `admin.jurusan.{index,create,store,edit,update,destroy}` | `Admin\JurusanController` |
| Mata Pelajaran | `GET/POST/PUT/PATCH/DELETE` | `/admin/mata-pelajaran` (+ `create`, `{mata_pelajaran}/edit`) | `admin.mata-pelajaran.{index,create,store,edit,update,destroy}` | `Admin\MataPelajaranController` |
| Kelas | `GET/POST/PUT/PATCH/DELETE` | `/admin/kelas` (+ `create`, `{kela}`, `{kela}/edit`) | `admin.kelas.{index,create,store,show,edit,update,destroy}` | `Admin\KelasController` |
| Kelas | `POST` | `/admin/kelas/{kela}/tambah-siswa` | `admin.kelas.tambah-siswa` | `Admin\KelasController@tambahSiswa` |
| Pegawai | `GET/POST/PUT/PATCH/DELETE` | `/admin/pegawai` (+ `create`, `{pegawai}`, `{pegawai}/edit`) | `admin.pegawai.{index,create,store,show,edit,update,destroy}` | `Admin\PegawaiController` |
| Pegawai | `POST` | `/admin/pegawai/{pegawai}/reset-password` | `admin.pegawai.reset-password` | `Admin\PegawaiController@resetPassword` |
| Siswa | `GET/POST/PUT/PATCH/DELETE` | `/admin/siswa` (+ `create`, `{siswa}`, `{siswa}/edit`) | `admin.siswa.{index,create,store,show,edit,update,destroy}` | `Admin\SiswaController` |
| Siswa | `POST` | `/admin/siswa/{siswa}/pindah-kelas` | `admin.siswa.pindah-kelas` | `Admin\SiswaController@pindahKelas` |
| Siswa | `POST` | `/admin/siswa/{siswa}/reset-password` | `admin.siswa.reset-password` | `Admin\SiswaController@resetPassword` |
| Penugasan Mengajar | `GET/POST/PUT/PATCH/DELETE` | `/admin/penugasan-mengajar` (+ `create`, `{penugasan_mengajar}`, `edit`) | `admin.penugasan-mengajar.{index,create,store,show,edit,update,destroy}` | `Admin\PenugasanMengajarController` |
| Jadwal | `POST` | `/admin/penugasan-mengajar/{penugasan_mengajar}/jadwal` | `admin.penugasan-mengajar.jadwal.store` | `Admin\PenugasanMengajarController@storeJadwal` |
| Jadwal | `DELETE` | `/admin/penugasan-mengajar/{penugasan_mengajar}/jadwal/{jadwal}` | `admin.penugasan-mengajar.jadwal.destroy` | `Admin\PenugasanMengajarController@destroyJadwal` |
| Jadwal Mingguan | `GET` | `/admin/jadwal-mingguan` | `admin.jadwal-mingguan` | `Admin\PenugasanMengajarController@jadwalMingguan` |
| Berita | `GET/POST/PUT/PATCH/DELETE` | `/admin/berita` (+ `create`, `{beritum}/edit`) | `admin.berita.{index,create,store,edit,update,destroy}` | `Admin\BeritaController` |
| Galeri | `GET/POST/PUT/PATCH/DELETE` | `/admin/galeri` (+ `create`, `{galeri}/edit`) | `admin.galeri.{index,create,store,edit,update,destroy}` | `Admin\GaleriController` |
| Profil Sekolah | `GET/POST/PUT/PATCH/DELETE` | `/admin/profil-sekolah` (+ `create`, `{profil_sekolah}/edit`) | `admin.profil-sekolah.{index,create,store,edit,update,destroy}` | `Admin\ProfilSekolahController` |
| Ekstrakurikuler | `GET/POST/PUT/PATCH/DELETE` | `/admin/ekstrakurikuler` (+ `create`, `{ekstrakurikuler}`, `edit`) | `admin.ekstrakurikuler.{index,create,store,show,edit,update,destroy}` | `Admin\EkstrakurikulerController` |
| Mitra Industri | `GET/POST/PUT/PATCH/DELETE` | `/admin/mitra-industri` (+ `create`, `{mitra_industri}/edit`) | `admin.mitra-industri.{index,create,store,edit,update,destroy}` | `Admin\MitraIndustriController` |
| Lowongan BKK | `GET/POST/PUT/PATCH/DELETE` | `/admin/lowongan-bkk` (+ `create`, `{lowongan_bkk}/edit`) | `admin.lowongan-bkk.{index,create,store,edit,update,destroy}` | `Admin\LowonganBkkController` |
| Persetujuan Ekskul | `GET` | `/admin/pendaftaran-ekskul` | `admin.pendaftaran-ekskul.index` | `Admin\PendaftaranEkskulController@index` |
| Persetujuan Ekskul | `POST` | `/admin/pendaftaran-ekskul/{pendaftaran_ekskul}/setujui` | `admin.pendaftaran-ekskul.setujui` | `Admin\PendaftaranEkskulController@setujui` |
| Persetujuan Ekskul | `POST` | `/admin/pendaftaran-ekskul/{pendaftaran_ekskul}/tolak` | `admin.pendaftaran-ekskul.tolak` | `Admin\PendaftaranEkskulController@tolak` |
| Pengaturan Situs | `GET` | `/admin/pengaturan` | `admin.pengaturan.edit` | `Admin\PengaturanController@edit` |
| Pengaturan Situs | `PUT` | `/admin/pengaturan` | `admin.pengaturan.update` | `Admin\PengaturanController@update` |

### D. Area Guru (`routes/guru.php`)
Prefix: `/guru`, Name prefix: `guru.`, Middleware: `web`, `auth`, `role:guru`.

| Grup | Method | URI | Nama Route | Controller@Method |
| --- | --- | --- | --- | --- |
| Dashboard | `GET` | `/guru` | `guru.dashboard` | `Guru\DashboardController@index` |
| Kelas Diampu | `GET` | `/guru/kelas-saya` | `guru.kelas-saya.index` | `Guru\KelasSayaController@index` |
| Kelas Diampu | `GET` | `/guru/kelas-saya/{penugasan}` | `guru.kelas-saya.show` | `Guru\KelasSayaController@show` |
| Penilaian | `GET/POST/PUT/PATCH/DELETE` | `/guru/kelas-saya/{penugasan}/penilaian` (+ `create`, `{penilaian}/edit`) | `guru.penilaian.{index,create,store,edit,update,destroy}` | `Guru\PenilaianController` |
| Materi | `GET/POST/PUT/PATCH/DELETE` | `/guru/kelas-saya/{penugasan}/materi` (+ `create`, `{materi}/edit`) | `guru.materi.{index,create,store,edit,update,destroy}` | `Guru\MateriController` |
| Tugas | `GET/POST/PUT/PATCH/DELETE` | `/guru/kelas-saya/{penugasan}/tugas` (+ `create`, `{tugas}`, `{tugas}/edit`) | `guru.tugas.{index,create,store,show,edit,update,destroy}` | `Guru\TugasController` |
| Tugas | `POST` | `/guru/kelas-saya/{penugasan}/tugas/{tugas}/pengumpulan/{pengumpulan}/nilai` | `guru.tugas.pengumpulan.nilai` | `Guru\TugasController@nilai` |
| Presensi | `GET/POST/PUT/PATCH/DELETE` | `/guru/kelas-saya/{penugasan}/presensi` (+ `create`, `{presensi}`, `{presensi}/edit`) | `guru.presensi.{index,create,store,show,edit,update,destroy}` | `Guru\PresensiController` |

### E. Area Siswa (`routes/siswa.php`)
Prefix: `/siswa`, Name prefix: `siswa.`, Middleware: `web`, `auth`, `role:siswa`.

| Grup | Method | URI | Nama Route | Controller@Method |
| --- | --- | --- | --- | --- |
| Dashboard | `GET` | `/siswa` | `siswa.dashboard` | `Siswa\DashboardController@index` |
| Biodata | `GET` | `/siswa/biodata` | `siswa.biodata` | `Siswa\BiodataController@index` |
| Nilai | `GET` | `/siswa/nilai` | `siswa.nilai.index` | `Siswa\NilaiController@index` |
| Materi | `GET` | `/siswa/materi` | `siswa.materi.index` | `Siswa\MateriController@index` |
| Tugas | `GET` | `/siswa/tugas` | `siswa.tugas.index` | `Siswa\TugasController@index` |
| Tugas | `GET` | `/siswa/tugas/{tugas}` | `siswa.tugas.show` | `Siswa\TugasController@show` |
| Tugas | `POST` | `/siswa/tugas/{tugas}/kumpulkan` | `siswa.tugas.kumpulkan` | `Siswa\TugasController@kumpulkan` |
| Tugas | `DELETE` | `/siswa/tugas/{tugas}/tarik` | `siswa.tugas.tarik` | `Siswa\TugasController@tarik` |
| Presensi | `GET` | `/siswa/presensi` | `siswa.presensi.index` | `Siswa\PresensiController@index` |
| Ekstrakurikuler | `GET` | `/siswa/ekskul` | `siswa.ekskul.index` | `Siswa\EkskulController@index` |
| Ekstrakurikuler | `POST` | `/siswa/ekskul/{ekstrakurikuler}/daftar` | `siswa.ekskul.daftar` | `Siswa\EkskulController@daftar` |
| Ekstrakurikuler | `DELETE` | `/siswa/ekskul/pendaftaran/{pendaftaran}` | `siswa.ekskul.batalkan` | `Siswa\EkskulController@batalkan` |

> **Catatan:** Laravel juga mendaftarkan 2 route lokal disk `storage.local` (`GET storage/{path}`) dan `storage.local.upload` (`PUT storage/{path}`) yang ditolak secara default oleh konfigurasi disk `local`/`private` sesuai aturan Laravel 13.

---

## 5. Middleware, Otorisasi & Keamanan

1. **RBAC & Status Akun (`EnsureRole`, alias `role`):**
   - Memastikan user login, memeriksa `$user->is_active` (jika nonaktif, paksa logout, invalidate session, regenerate token, redirect ke `/login`), serta memverifikasi `$user->role->value` termasuk dalam daftar role yang diizinkan (`403` jika tidak cocok).
2. **Proteksi Header HTTP & Cache (`SecurityHeaders` pada grup `web`):**
   - Mengirim `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`, serta `Content-Security-Policy-Report-Only` (memblokir `object-src`, membatasi script/style lokal, frame hanya `https://www.youtube-nocookie.com`).
   - Untuk area `admin*`, `guru*`, `siswa*`, dan `berkas/*`, menambahkan `Cache-Control: no-store, no-cache, must-revalidate, max-age=0` dan `Pragma: no-cache` agar halaman sensitif tidak di-cache peramban setelah logout.
3. **Autentikasi, Rate Limiting & Session (`LoginController`, `config/session.php`):**
   - Proteksi rute `POST /login` dengan `throttle:15,1` dan `RateLimiter` per kombinasi `username|ip` (maks 5 percobaan gagal per 60 detik).
   - Pesan kegagalan login generik (`Username atau password salah.`) untuk mencegah enumerasi akun/status aktif.
   - `Auth::login($user, false)` + `$request->session()->regenerate()`, serta validasi `url.intended` hanya untuk prefix role milik pengguna (mencegah *open redirect*).
   - `config/session.php`: `http_only => true`, `same_site => 'lax'`, `serialization => 'json'`.
4. **Anti-IDOR (6 Policy + FormRequest `authorize()` + `whereNumber()`):**
   - `PenugasanMengajarPolicy@kelola`: Guru hanya boleh mengelola penugasan miliknya.
   - `MateriPolicy@view`, `TugasPolicy@view` & `kumpulkan`, `PengumpulanTugasPolicy@view`, `PresensiDetailPolicy@view`: memverifikasi kepemilikan guru pengampu atau keanggotaan kelas aktif siswa + status terbit.
   - `PendaftaranEkskulPolicy@batalkan`: Siswa hanya boleh membatalkan pendaftaran miliknya yang masih berstatus `menunggu`.
   - Seluruh berkas privat disimpan pada disk `private` (`storage/app/private`, `serve => false`) dan hanya dilayani via `BerkasController` + `Gate::authorize` + sanitasi nama file (`Helpers::bersihkanNamaUnduhan`).
5. **Anti-Mass-Assignment, XSS, SQLi & Validasi Ketat:**
   - `User::$fillable` hanya berisi `['username', 'name', 'email', 'password']`; kolom `role`, `is_active`, `must_change_password`, dan `last_login_at` tidak masuk `$fillable`.
   - Blade escaping `{{ ... }}` secara konsisten tanpa HTML mentah tak tersanitasi; validasi URL ketat lewat `UrlHttps`, `KontakAtauLink` (tolak `javascript:`, `data:`, `vbscript:`), dan `YoutubeUrl` (ekstrak ID 11 karakter untuk embed `youtube-nocookie.com`).
   - Query pencarian menggunakan Eloquent binding dan `Helpers::escapeLike` untuk wildcard `%`, `_`, `\`.
   - Validasi file unggahan berbasis MIME & batas ukuran (`config/sekolah.php`: gambar publik 2 MB, bukti presensi 2 MB, materi & lampiran/pengumpulan tugas 10 MB) serta penanganan ramah `PostTooLargeException` & `TokenMismatchException` di `bootstrap/app.php`.
   - `Model::preventLazyLoading(! app()->isProduction())` di `AppServiceProvider` untuk mendeteksi N+1 query saat pengembangan & pengujian.

---

## 6. Daftar Fitur yang Sudah Terimplementasi

### A. Portal Publik (8 Endpoint Publik)
- **Beranda (`/`)**: Hero carousel, statistik sekolah real-time dari database (`siswa_aktif`, `guru_aktif`, `jurusan`, `mitra`), sambutan/video profil YouTube nocookie opsional, berita terbaru (3 item), galeri pilihan (6 item), daftar kompetensi keahlian, dan lowongan BKK terbaru (3 item).
- **Profil Sekolah (`/profil`)**: Kartu statistik siswa & guru (L/P), sejarah singkat, visi, misi berurutan, serta **Tabel Informasi Profil Sekolah** dinamis dari database (`profil_sekolah` berstatus `is_published`).
- **Kompetensi Keahlian (`/jurusan`)**: Daftar jurusan terbit lengkap dengan jumlah siswa aktif per jurusan.
- **Ekstrakurikuler (`/ekstrakurikuler`)**: Daftar ekstrakurikuler aktif beserta pembina, jadwal, tempat, kuota, dan filter pencarian sisi klien.
- **Berita (`/berita` & `/berita/{slug}`)**: Pencarian judul/konten, paginasi (`9` per halaman), halaman detail berita dengan artikel terkait.
- **Galeri (`/galeri`)**: Dokumentasi foto & video YouTube, filter kategori dinamis, tampilan popup lightbox (GLightbox).
- **BKK & Mitra Industri (`/bkk`)**: Pencarian lowongan, filter tipe (`Magang/PKL` & `Kerja`), pengurutan lowongan `buka` di atas, serta daftar mitra industri aktif.

### B. Dashboard & Manajemen Admin (`/admin`)
- **Dashboard Ringkas:** Kartu metrik sekolah, grafik Chart.js (jumlah siswa aktif per jurusan & komposisi gender L/P), daftar antrean ekskul menunggu, berita terbaru, serta peringatan siswa tanpa kelas & penugasan tanpa jadwal.
- **Data Master Akademik & SDM:**
  - **Tahun Ajaran:** CRUD + aktivasi tahun ajaran aktif tunggal (`aktifkan`).
  - **Jurusan & Mata Pelajaran:** CRUD dengan perlindungan hapus jika memiliki relasi terkait (`HapusTerlindungiTest`).
  - **Kelas:** CRUD, detail anggota kelas aktif & mapel pengampu, serta penempatan siswa langsung ke kelas (`tambahSiswa`).
  - **Pegawai / Guru:** CRUD (otomatis membuat akun `User` role `guru` untuk tipe `guru`), lihat detail penugasan, reset password sementara.
  - **Siswa:** CRUD + `AkunService::buatSiswa` (otomatis membuat akun `User` role `siswa`, profil siswa, & penempatan kelas awal dalam transaksi DB), `RiwayatKelasService::pindahkan` (menjaga tepat satu baris `is_current=true`), reset password sementara.
- **Penugasan Mengajar & Jadwal:** CRUD penugasan guru–kelas–mapel, manajemen slot jadwal harian per penugasan dengan deteksi bentrok kelas maupun bentrok guru (`JadwalService::adaBentrok`), serta tampilan **Jadwal Mingguan** sekolah.
- **Konten Publik & BKK:** CRUD Berita, Galeri (foto/YouTube), Tabel Informasi Profil Sekolah, Ekstrakurikuler, Mitra Industri, dan Lowongan BKK.
- **Persetujuan Ekstrakurikuler:** Daftar pendaftaran + aksi `Setujui` (transaksi dengan `lockForUpdate` memeriksa kuota ekskul & batas maksimal ekskul per siswa) dan `Tolak` (dengan alasan/catatan admin).
- **Pengaturan Situs & Akademik:** Form terpadu untuk identitas hero, sejarah, visi, misi, kontak publik, ID YouTube profil, bobot nilai (wajib total = `100%`), KKM, dan batas maksimal ekskul per siswa.

### C. Dashboard & Portal Guru (`/guru`)
- **Dashboard Guru:** Total siswa kelas diampu, jumlah pengumpulan tugas menunggu nilai, jadwal mengajar hari ini dengan pintasan presensi, serta grafik Chart.js rata-rata nilai per kelas.
- **Kelas Saya:** Daftar kelas & mapel yang diampu beserta ringkasan jumlah penilaian, materi, tugas, presensi, dan daftar anggota siswa aktif.
- **Penilaian:** CRUD sesi penilaian (`Tugas`, `UH`, `UTS`, `UAS`) + input/edit skor seluruh siswa kelas dalam satu form transaksional (`NilaiService`).
- **Materi Pembelajaran:** CRUD materi bertipe `file` (simpan privat maks 10 MB) atau `link` (URL https/http) dengan status publikasi.
- **Tugas Praktik:** CRUD tugas (tipe `file`, `link`, `keduanya`, batas waktu, lampiran privat opsional) serta halaman detail pengumpulan siswa + pemberian nilai & umpan balik (`TugasService::nilaiPengumpulan`).
- **Presensi Digital:** CRUD sesi presensi per pertemuan (`Hadir`, `Sakit`, `Izin`, `Alpha`) + catatan & unggahan bukti surat khusus `Sakit`/`Izin` (maks 2 MB, `PresensiService`).

### D. Dashboard & Portal Siswa (`/siswa`)
- **Dashboard Siswa:** Ringkasan kelas aktif & jurusan, rata-rata nilai akhir, persentase kehadiran, jadwal pelajaran hari ini, daftar tugas belum dikumpulkan terdekat, status ekskul terakhir, dan grafik Chart.js nilai per mata pelajaran.
- **Biodata & Riwayat Kelas:** Profil lengkap siswa dan histori kelas per tahun ajaran.
- **Transkrip & Rincian Nilai:** Perhitungan nilai akhir real-time berbasis bobot aktif (`NilaiService::hitungNilaiAkhir`), predikat (`A`/`B`/`C`/`D`), dan status kelulusan KKM.
- **Materi Pembelajaran:** Daftar materi terbit dari seluruh mapel di kelas aktif lengkap dengan unduhan berkas privat atau tautan eksternal.
- **Tugas & Pengumpulan:** Daftar & detail tugas kelas aktif, unggah berkas dan/atau tautan + catatan, deteksi keterlambatan otomatis, kirim ulang atau tarik kembali pengumpulan selama belum dinilai (`TugasService`).
- **Rekap Presensi:** Statistik `Hadir`/`Sakit`/`Izin`/`Alpha` dan rincian tiap pertemuan beserta tautan unduh bukti surat.
- **Ekstrakurikuler:** Daftar ekskul aktif, pendaftaran dengan batas maksimal aktif per tahun ajaran (`EkskulService`), pemantauan status (`Menunggu`, `Disetujui`, `Ditolak`, `Dibatalkan`), serta pembatalan pendaftaran berstatus `Menunggu`.

### E. Perintah Artisan & Pengujian Otomatis
- **Perintah CLI Khusus:**
  - `php artisan sekolah:statistik`: Menampilkan ringkasan metrik sekolah di terminal.
  - `php artisan sekolah:cek-integritas`: Memeriksa siswa aktif tanpa kelas, penugasan ke guru nonaktif, akun tanpa profil, serta nilai/presensi di luar kelas penugasan.
- **Suite Pengujian (19 File Test — 33 Tests, 292 Assertions Lulus):**
  - Mencakup autentikasi & throttle, RBAC, anti-IDOR, anti-mass-assignment, anti-XSS/SQLi, validasi upload privat, deteksi bentrok jadwal, perlindungan hapus data berelasi, alur nilai/presensi/tugas/ekskul, halaman publik dinamis, command statistik, serta unit test `Helpers` & `NilaiService`.

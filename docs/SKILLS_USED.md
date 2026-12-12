# Skills yang Digunakan (`docs/SKILLS_USED.md`)

Mengikuti protokol pada `02_SKILLS_PROTOCOL.md`, daftar skill di bawah ini dipilih dari `C:\Users\Acer\Herd\.agents\plugins\ECC\skills` setelah membaca ringkasan (frontmatter) dan menyaring berdasarkan kebutuhan proyek.

## 1. Skill Terpilih (Maksimal 10)

| Skill (nama folder) | Alasan relevan | Dipakai di fase | Ringkas 1 kalimat apa yang diterapkan |
| --- | --- | --- | --- |
| `laravel-patterns` | Pola arsitektur Laravel (controller tipis, service, Eloquent scope, cast enum, transaksi) | Fase 0, 1, 2, 3, 4, 5 | Struktur controller-service-model, scoped route binding, query scope, eager loading `with()`, dan `DB::transaction`. |
| `laravel-security` | Keamanan khusus Laravel (session auth, RBAC, Policy IDOR, CSRF, XSS, upload aman) | Fase 1, 2, 3, 4, 5, 6 | Proteksi middleware `role`, Policy kepemilikan data, escaping `{{ }}`, validasi URL dan upload `private` disk. |
| `laravel-tdd` | Strategi pengujian Feature & Unit Laravel dengan PHPUnit dan factory | Fase 2, 3, 4, 5, 6 | Penulisan test otomatis (`SmokeRoutesTest`, `AuthTest`, `RbacTest`, `IdorTest`, `NilaiFlowTest`, dll.) memakai `RefreshDatabase`. |
| `laravel-verification` | Siklus verifikasi Laravel (cek env, lint Pint, test, scan keamanan) | Fase 6 | Menjalankan checklist verifikasi akhir: Pint, test suite, audit rute, dan kesiapan demo. |
| `mysql-patterns` | Pola skema MySQL 8, indeks komposit, transaksi dan `FOR UPDATE` | Fase 1, 3, 5 | Penentuan tipe kolom `utf8mb4` InnoDB, indeks relasi FK, dan `lockForUpdate` pada persetujuan kuota ekskul. |
| `database-migrations` | Praktik aman migrasi berurutan dan rollback `down()` | Fase 1 | Urutan migrasi sesuai dependensi FK, indeks eksplisit, `ON DELETE` eksplisit, dan `down()` yang lengkap. |
| `coding-standards` | Konvensi penamaan, keterbacaan, KISS, DRY, YAGNI, early return | Fase 0 sampai 6 | Fungsi kecil single-purpose, early return untuk mengurangi nesting, tanpa magic number (pakai Enum dan `config/sekolah.php`). |
| `security-review` | Checklist keamanan OWASP untuk input, upload, header, dan rahasia | Fase 1, 6 | Audit `SecurityHeaders`, pencegahan SQLi/XSS/CSRF, larangan rahasia di kode dan `.env` di luar git. |
| `verification-loop` | Disiplin verifikasi bukti nyata sebelum mengklaim selesai | Fase 0 sampai 6 | Menjalankan gerbang tiap fase dan mencatat hasil aktual perintah verifikasi. |
| `git-workflow` | Konvensi commit kecil per fase dan `.gitignore` | Fase 0 sampai 6 | Commit terstruktur (`feat:`, `fix:`, `docs:`, `test:`) di akhir setiap fase kerja. |

## 2. Skill yang Dipertimbangkan Tapi Tidak Dipakai

| Skill | Alasan tidak dipakai |
| --- | --- |
| `frontend-patterns` | Spesifik React/Next.js (`useState`, `useReducer`, JSX), sedangkan proyek memakai Laravel Blade + Bootstrap 5. |
| `frontend-a11y` | Contoh dan fokusnya pada komponen React/Next.js; prinsip a11y dasar HTML/Bootstrap diterapkan langsung dari `10_UI_UX_LIBRARIES.md`. |
| `backend-patterns` | Fokus pada Node.js, Express, dan Next.js API routes, bukan Laravel PHP. |
| `vite-patterns` | Fokus pada konfigurasi lanjutan Vite 8 / SSR / library mode; proyek memakai `laravel-vite-plugin` standar. |
| `e2e-testing` | Fokus pada Playwright JS; proyek menggunakan PHPUnit HTTP feature test sesuai stack Laravel 3 jam. |
| `error-handling` | Fokus pada TypeScript/Python/Go; penanganan error Laravel mengikuti pola `bootstrap/app.php` dan `03_ARCHITECTURE_AND_STRUCTURE.md`. |

## 3. Catatan Penerapan per Gerbang Fase

| Fase | Skill yang diterapkan | Hasil gerbang |
| --- | --- | --- |
| Fase 0 | `laravel-patterns`, `coding-standards`, `git-workflow` | Lulus: `php artisan about`, `php artisan migrate` (MySQL 8.0.30), `pnpm run build` (372ms) sukses. |
| Fase 1 | `laravel-patterns`, `laravel-security`, `database-migrations`, `mysql-patterns`, `security-review` | Lulus: `migrate:fresh --seed` sukses, 9 test (`AuthTest`, `RbacTest`, `ExampleTest`) hijau, Pint bersih. |
| Fase 2 | `laravel-patterns`, `laravel-security`, `laravel-tdd`, `coding-standards` | Lulus: 7 halaman publik HTTP 200, CRUDS konten publik Admin & `PublikDinamisTest` hijau. |
| Fase 3 | `laravel-patterns`, `mysql-patterns`, `laravel-tdd`, `coding-standards` | Lulus: Master akademik Admin, deteksi bentrok jadwal (`KonflikJadwalTest`), proteksi hapus relasi (`HapusTerlindungiTest`) hijau. |
| Fase 4 | `laravel-patterns`, `laravel-security`, `laravel-tdd`, `coding-standards` | Lulus: Dashboard Guru (nilai, materi, tugas, presensi), `BerkasController` privat, `NilaiServiceTest`, `NilaiFlowTest`, `PresensiFlowTest` hijau. |
| Fase 5 | `laravel-patterns`, `laravel-security`, `mysql-patterns`, `laravel-tdd` | Lulus: Dashboard Siswa (biodata, transkrip, materi, tugas, presensi, ekskul), `TugasFlowTest`, `EkskulFlowTest` hijau. |
| Fase 6 | `laravel-verification`, `verification-loop`, `security-review`, `laravel-tdd` | Lulus: Perintah Artisan, audit keamanan, seluruh suite test, Pint, dan build produksi Vite. |

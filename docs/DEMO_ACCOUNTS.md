# Akun Demo Aplikasi (`docs/DEMO_ACCOUNTS.md`)

> **PERINGATAN:** Seluruh akun di bawah ini hanyalah **data contoh fiktif untuk demonstrasi dan pengujian lokal**. Jangan gunakan akun atau password ini di lingkungan produksi.

Password default seeder dibaca dari `.env` (`SEED_DEFAULT_PASSWORD`). Pada setup lokal saat ini:

- **Password demo:** `Smkn1Demo#2026` (atau sesuai yang tercetak saat `php artisan db:seed`).

| Role | Username / ID Login | Nama di Seeder | Dashboard |
| --- | --- | --- | --- |
| **Admin** | `admin` | Administrator Contoh | `/admin` |
| **Guru** | `99990001` | Guru Contoh 01 (Sari Dewi) | `/guru` |
| **Guru** | `99990002` | Guru Contoh 02 (Budi Hartono) | `/guru` |
| **Guru** | `99990004` | Guru Contoh 04 (Agus Prasetyo) | `/guru` |
| **Siswa** | `20260001` | Siswa Contoh 01 (X AKL 1) | `/siswa` |
| **Siswa** | `20260002` | Siswa Contoh 02 (XI AKL 1) | `/siswa` |
| **Siswa** | `20260005` | Siswa Contoh 05 (X TJKT 1) | `/siswa` |

Catatan: Guru dengan NIP `99990001` mengampu `Matematika` di `X AKL 1` (tempat `Siswa Contoh 01` berada) dan `XI AKL 1`, sehingga alur Admin -> Guru -> Siswa dapat langsung didemonstrasikan dari akun tersebut.

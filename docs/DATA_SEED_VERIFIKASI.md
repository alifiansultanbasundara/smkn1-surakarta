# Daftar Data Seed yang Wajib Diverifikasi (`docs/DATA_SEED_VERIFIKASI.md`)

Seluruh data pada seeder adalah **data contoh** untuk keperluan demonstrasi dan pengujian. Pemilik proyek wajib mengganti atau memverifikasi butir berikut sebelum publikasi resmi:

## 1. Identitas Sekolah (`profil_sekolah` & `pengaturan`)

| Kunci / Label | Nilai Saat Ini di Seeder | Status | Tindakan Pemilik Proyek |
| --- | --- | --- | --- |
| Nama Sekolah | SMK N 1 Surakarta | Terkonfirmasi | Sudah dipublikasikan (`is_published = true`) |
| Status | Negeri | Terkonfirmasi | Sudah dipublikasikan (`is_published = true`) |
| Alamat | `[VERIFIKASI]` (catatan awal agregator: Jl. Sungai Kapuas No. 28 Surakarta) | `[VERIFIKASI]` | Cek situs resmi sekolah / Dapodik lalu isi & publikasikan lewat Admin |
| Akreditasi | `[VERIFIKASI]` | `[VERIFIKASI]` | Verifikasi sertifikat BAN-SM lalu isi & publikasikan lewat Admin |
| Kurikulum | `[VERIFIKASI]` | `[VERIFIKASI]` | Isi kurikulum aktif (mis. Kurikulum Merdeka) lalu publikasikan |
| Tahun Berdiri | `[VERIFIKASI]` | `[VERIFIKASI]` | Isi tahun berdiri resmi lalu publikasikan |
| Telepon | `[VERIFIKASI]` | `[VERIFIKASI]` | Isi nomor telepon resmi sekolah lalu publikasikan |
| Email | `[VERIFIKASI]` | `[VERIFIKASI]` | Isi email resmi sekolah lalu publikasikan |
| Kepala Sekolah | `[VERIFIKASI]` | `[VERIFIKASI]` | Isi nama kepala sekolah saat ini lalu publikasikan |
| NPSN | `[VERIFIKASI]` | `[VERIFIKASI]` | Cek Referensi Kemendikdasmen lalu isi & publikasikan |
| `video_profil_youtube_id` | kosong (`null`) | `[VERIFIKASI]` | Isi ID video YouTube resmi profil sekolah jika ada |

## 2. Kompetensi Keahlian (`jurusan`)

Seluruh jurusan di seeder (`AKL`, `MPLB`, `PM`, `TJKT`) adalah **contoh program keahlian SMK yang umum** dan **bukan klaim resmi** jurusan di SMK N 1 Surakarta. Ganti atau sesuaikan melalui menu **Admin -> Jurusan** sebelum demo/publikasi.

## 3. Data Orang, Konten, dan Mitra

- Seluruh nama guru, karyawan, siswa, NIS, NISN, dan NIP (`9999...`) di seeder adalah **fiktif**.
- Seluruh berita, galeri (placeholder SVG & 1 video contoh), ekstrakurikuler, mitra DUDI, dan lowongan BKK adalah **data contoh**.
- Gambar menggunakan placeholder lokal SVG di `public/images/placeholder/`.

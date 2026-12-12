<?php

return [
    // Password demo untuk seeder (dibaca dari .env, tidak ditulis keras di kode)
    'seed_default_password' => env('SEED_DEFAULT_PASSWORD'),

    // Bobot default perhitungan nilai akhir (total harus 100)
    'bobot_nilai' => [
        'tugas' => 20,
        'ulangan_harian' => 20,
        'uts' => 30,
        'uas' => 30,
    ],

    // Kriteria Ketuntasan Minimal & skala predikat (asumsi default, bukan aturan resmi)
    'kkm' => 75,
    'predikat' => [
        'A' => 90,
        'B' => 80,
        'C' => 70,
        'D' => 0,
    ],

    // Batas maksimal pendaftaran ekstrakurikuler aktif (menunggu + disetujui) per siswa
    'maks_ekskul_per_siswa' => 2,

    // Batas ukuran unggahan berkas dalam kilobyte (1 MB = 1024 KB)
    'upload' => [
        'gambar_publik_kb' => 2048,
        'materi_kb' => 10240,
        'tugas_kb' => 10240,
        'bukti_presensi_kb' => 2048,
    ],

    // Jumlah item pada halaman beranda & pagination default
    'beranda' => [
        'berita_terbaru' => 3,
        'galeri_pilihan' => 6,
        'lowongan_terbaru' => 3,
    ],
    'pagination' => [
        'admin' => 15,
        'berita_publik' => 9,
        'galeri_publik' => 12,
    ],
];

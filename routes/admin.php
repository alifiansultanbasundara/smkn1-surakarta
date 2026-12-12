<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EkstrakurikulerController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\LowonganBkkController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\MitraIndustriController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PendaftaranEkskulController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenugasanMengajarController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Data Master Akademik
Route::resource('tahun-ajaran', TahunAjaranController::class)->except(['show'])->whereNumber('tahun_ajaran');
Route::post('tahun-ajaran/{tahun_ajaran}/aktifkan', [TahunAjaranController::class, 'aktifkan'])
    ->whereNumber('tahun_ajaran')
    ->name('tahun-ajaran.aktifkan');

Route::resource('jurusan', JurusanController::class)->except(['show'])->whereNumber('jurusan');
Route::resource('mata-pelajaran', MataPelajaranController::class)->except(['show'])->whereNumber('mata_pelajaran');

Route::resource('kelas', KelasController::class)->whereNumber('kela');
Route::post('kelas/{kela}/tambah-siswa', [KelasController::class, 'tambahSiswa'])
    ->whereNumber('kela')
    ->name('kelas.tambah-siswa');

Route::resource('pegawai', PegawaiController::class)->whereNumber('pegawai');
Route::post('pegawai/{pegawai}/reset-password', [PegawaiController::class, 'resetPassword'])
    ->whereNumber('pegawai')
    ->name('pegawai.reset-password');

Route::resource('siswa', SiswaController::class)->whereNumber('siswa');
Route::post('siswa/{siswa}/pindah-kelas', [SiswaController::class, 'pindahKelas'])
    ->whereNumber('siswa')
    ->name('siswa.pindah-kelas');
Route::post('siswa/{siswa}/reset-password', [SiswaController::class, 'resetPassword'])
    ->whereNumber('siswa')
    ->name('siswa.reset-password');

// Penugasan Mengajar & Jadwal
Route::resource('penugasan-mengajar', PenugasanMengajarController::class)->whereNumber('penugasan_mengajar');
Route::post('penugasan-mengajar/{penugasan_mengajar}/jadwal', [PenugasanMengajarController::class, 'storeJadwal'])
    ->whereNumber('penugasan_mengajar')
    ->name('penugasan-mengajar.jadwal.store');
Route::delete('penugasan-mengajar/{penugasan_mengajar}/jadwal/{jadwal}', [PenugasanMengajarController::class, 'destroyJadwal'])
    ->whereNumber(['penugasan_mengajar', 'jadwal'])
    ->name('penugasan-mengajar.jadwal.destroy');
Route::get('jadwal-mingguan', [PenugasanMengajarController::class, 'jadwalMingguan'])->name('jadwal-mingguan');

// Konten Publik & Kegiatan
Route::resource('berita', BeritaController::class)->except(['show'])->whereNumber('beritum');
Route::resource('galeri', GaleriController::class)->except(['show'])->whereNumber('galeri');
Route::resource('profil-sekolah', ProfilSekolahController::class)->except(['show'])->whereNumber('profil_sekolah');
Route::resource('ekstrakurikuler', EkstrakurikulerController::class)->whereNumber('ekstrakurikuler');
Route::resource('mitra-industri', MitraIndustriController::class)->except(['show'])->whereNumber('mitra_industri');
Route::resource('lowongan-bkk', LowonganBkkController::class)->except(['show'])->whereNumber('lowongan_bkk');

// Persetujuan Ekskul
Route::get('pendaftaran-ekskul', [PendaftaranEkskulController::class, 'index'])->name('pendaftaran-ekskul.index');
Route::post('pendaftaran-ekskul/{pendaftaran_ekskul}/setujui', [PendaftaranEkskulController::class, 'setujui'])
    ->whereNumber('pendaftaran_ekskul')
    ->name('pendaftaran-ekskul.setujui');
Route::post('pendaftaran-ekskul/{pendaftaran_ekskul}/tolak', [PendaftaranEkskulController::class, 'tolak'])
    ->whereNumber('pendaftaran_ekskul')
    ->name('pendaftaran-ekskul.tolak');

// Pengaturan Situs
Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

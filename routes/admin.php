<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EkstrakurikulerController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\LowonganBkkController;
use App\Http\Controllers\Admin\MitraIndustriController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('berita', BeritaController::class)->except(['show'])->whereNumber('beritum');
Route::resource('galeri', GaleriController::class)->except(['show'])->whereNumber('galeri');
Route::resource('profil-sekolah', ProfilSekolahController::class)->except(['show'])->whereNumber('profil_sekolah');
Route::resource('jurusan', JurusanController::class)->except(['show'])->whereNumber('jurusan');
Route::resource('ekstrakurikuler', EkstrakurikulerController::class)->whereNumber('ekstrakurikuler');
Route::resource('mitra-industri', MitraIndustriController::class)->except(['show'])->whereNumber('mitra_industri');
Route::resource('lowongan-bkk', LowonganBkkController::class)->except(['show'])->whereNumber('lowongan_bkk');

Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

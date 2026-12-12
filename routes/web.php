<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\BerandaController;
use App\Http\Controllers\Public\BeritaController;
use App\Http\Controllers\Public\BkkController;
use App\Http\Controllers\Public\EkskulController;
use App\Http\Controllers\Public\GaleriController;
use App\Http\Controllers\Public\JurusanController;
use App\Http\Controllers\Public\ProfilController;
use App\Http\Controllers\Shared\BerkasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('public.beranda');
Route::get('/profil', [ProfilController::class, 'index'])->name('public.profil');
Route::get('/jurusan', [JurusanController::class, 'index'])->name('public.jurusan');
Route::get('/ekstrakurikuler', [EkskulController::class, 'index'])->name('public.ekskul');
Route::get('/berita', [BeritaController::class, 'index'])->name('public.berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('public.berita.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('public.galeri');
Route::get('/bkk', [BkkController::class, 'index'])->name('public.bkk');

Route::middleware('auth')->prefix('berkas')->name('berkas.')->group(function (): void {
    Route::get('materi/{materi}', [BerkasController::class, 'materi'])->whereNumber('materi')->name('materi');
    Route::get('tugas/{tugas}', [BerkasController::class, 'tugasLampiran'])->whereNumber('tugas')->name('tugas');
    Route::get('pengumpulan/{pengumpulan}', [BerkasController::class, 'pengumpulanTugas'])->whereNumber('pengumpulan')->name('pengumpulan');
    Route::get('presensi/{detail}', [BerkasController::class, 'buktiPresensi'])->whereNumber('detail')->name('presensi');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:15,1')
    ->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

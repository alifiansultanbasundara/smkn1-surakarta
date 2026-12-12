<?php

use App\Http\Controllers\Siswa\BiodataController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\EkskulController;
use App\Http\Controllers\Siswa\MateriController;
use App\Http\Controllers\Siswa\NilaiController;
use App\Http\Controllers\Siswa\PresensiController;
use App\Http\Controllers\Siswa\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/biodata', [BiodataController::class, 'index'])->name('biodata');
Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');

Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
Route::get('/tugas/{tugas}', [TugasController::class, 'show'])->whereNumber('tugas')->name('tugas.show');
Route::post('/tugas/{tugas}/kumpulkan', [TugasController::class, 'kumpulkan'])->whereNumber('tugas')->name('tugas.kumpulkan');
Route::delete('/tugas/{tugas}/tarik', [TugasController::class, 'tarik'])->whereNumber('tugas')->name('tugas.tarik');

Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');

Route::get('/ekskul', [EkskulController::class, 'index'])->name('ekskul.index');
Route::post('/ekskul/{ekstrakurikuler}/daftar', [EkskulController::class, 'daftar'])->whereNumber('ekstrakurikuler')->name('ekskul.daftar');
Route::delete('/ekskul/pendaftaran/{pendaftaran}', [EkskulController::class, 'batalkan'])->whereNumber('pendaftaran')->name('ekskul.batalkan');

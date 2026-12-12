<?php

use App\Http\Controllers\Guru\DashboardController;
use App\Http\Controllers\Guru\KelasSayaController;
use App\Http\Controllers\Guru\MateriController;
use App\Http\Controllers\Guru\PenilaianController;
use App\Http\Controllers\Guru\PresensiController;
use App\Http\Controllers\Guru\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/kelas-saya', [KelasSayaController::class, 'index'])->name('kelas-saya.index');
Route::get('/kelas-saya/{penugasan}', [KelasSayaController::class, 'show'])
    ->whereNumber('penugasan')
    ->name('kelas-saya.show');

Route::prefix('kelas-saya/{penugasan}')->whereNumber('penugasan')->group(function (): void {
    Route::resource('penilaian', PenilaianController::class)->except(['show'])->whereNumber('penilaian');
    Route::resource('materi', MateriController::class)->except(['show'])->whereNumber('materi');

    Route::resource('tugas', TugasController::class)->parameters(['tugas' => 'tugas'])->whereNumber('tugas');
    Route::post('tugas/{tugas}/pengumpulan/{pengumpulan}/nilai', [TugasController::class, 'nilai'])
        ->whereNumber(['tugas', 'pengumpulan'])
        ->name('tugas.pengumpulan.nilai');

    Route::resource('presensi', PresensiController::class)->whereNumber('presensi');
});

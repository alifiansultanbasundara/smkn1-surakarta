<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_sesi', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('penugasan_mengajar_id')->constrained('penugasan_mengajar')->cascadeOnDelete();
            $table->date('tanggal');
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->string('topik', 200)->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['penugasan_mengajar_id', 'tanggal', 'pertemuan_ke'], 'uq_presensi_sesi_tgl_pertemuan');
        });

        Schema::create('presensi_detail', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('presensi_sesi_id')->constrained('presensi_sesi')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpha']);
            $table->string('catatan', 255)->nullable();
            $table->string('bukti_path', 255)->nullable();
            $table->string('bukti_nama_asli', 255)->nullable();
            $table->timestamps();

            $table->unique(['presensi_sesi_id', 'siswa_id'], 'uq_presensi_detail_sesi_siswa');
            $table->index('siswa_id', 'idx_presensi_detail_siswa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_detail');
        Schema::dropIfExists('presensi_sesi');
    }
};

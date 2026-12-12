<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_mengajar', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai')->restrictOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->restrictOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->restrictOnDelete();
            $table->unsignedTinyInteger('jam_per_minggu')->nullable();
            $table->timestamps();

            $table->unique(['kelas_id', 'mata_pelajaran_id'], 'uq_penugasan_kelas_mapel');
            $table->index('pegawai_id', 'idx_penugasan_pegawai');
        });

        Schema::create('jadwal_pelajaran', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('penugasan_mengajar_id')->constrained('penugasan_mengajar')->cascadeOnDelete();
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'])->index();
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruang', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelajaran');
        Schema::dropIfExists('penugasan_mengajar');
    }
};

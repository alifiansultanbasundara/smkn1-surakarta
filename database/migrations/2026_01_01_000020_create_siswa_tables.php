<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('nisn', 10)->nullable()->unique();
            $table->string('nama_lengkap', 150)->index();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('nama_wali', 150)->nullable();
            $table->unsignedSmallInteger('tahun_masuk')->index();
            $table->enum('status', ['aktif', 'lulus', 'pindah', 'keluar'])->default('aktif')->index();
            $table->string('foto', 255)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('riwayat_kelas_siswa', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->restrictOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('is_current')->default(true);
            $table->timestamps();

            $table->unique(['siswa_id', 'tahun_ajaran_id'], 'uq_riwayat_siswa_ta');
            $table->index(['kelas_id', 'is_current'], 'idx_riwayat_kelas_current');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kelas_siswa');
        Schema::dropIfExists('siswa');
    }
};

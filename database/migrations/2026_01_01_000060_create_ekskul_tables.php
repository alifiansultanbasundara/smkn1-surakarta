<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekstrakurikuler', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 120);
            $table->string('slug', 140)->unique();
            $table->text('deskripsi');
            $table->foreignId('pembina_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $table->string('jadwal', 150)->nullable();
            $table->string('tempat', 100)->nullable();
            $table->unsignedSmallInteger('kuota')->nullable();
            $table->string('gambar', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pendaftaran_ekskul', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('ekstrakurikuler_id')->constrained('ekstrakurikuler')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->string('alasan', 500)->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dibatalkan'])->default('menunggu')->index();
            $table->string('catatan_admin', 500)->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('diproses_pada')->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'ekstrakurikuler_id', 'tahun_ajaran_id'], 'uq_pendaftaran_ekskul_siswa_ta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_ekskul');
        Schema::dropIfExists('ekstrakurikuler');
    }
};

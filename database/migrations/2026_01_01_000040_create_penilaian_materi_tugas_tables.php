<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('penugasan_mengajar_id')->constrained('penugasan_mengajar')->cascadeOnDelete();
            $table->enum('jenis', ['tugas', 'ulangan_harian', 'uts', 'uas']);
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->string('judul', 150);
            $table->date('tanggal');
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['penugasan_mengajar_id', 'jenis', 'urutan'], 'uq_penilaian_tugas_jenis_urutan');
        });

        Schema::create('nilai', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('penilaian_id')->constrained('penilaian')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->decimal('skor', 5, 2);
            $table->string('catatan', 255)->nullable();
            $table->timestamps();

            $table->unique(['penilaian_id', 'siswa_id'], 'uq_nilai_penilaian_siswa');
            $table->index('siswa_id', 'idx_nilai_siswa');
        });

        Schema::create('materi', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('penugasan_mengajar_id')->constrained('penugasan_mengajar')->cascadeOnDelete();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->enum('tipe', ['file', 'link']);
            $table->string('file_path', 255)->nullable();
            $table->string('file_nama_asli', 255)->nullable();
            $table->string('file_mime', 100)->nullable();
            $table->unsignedInteger('file_ukuran')->nullable();
            $table->string('url', 500)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('tugas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('penugasan_mengajar_id')->constrained('penugasan_mengajar')->cascadeOnDelete();
            $table->string('judul', 200);
            $table->text('instruksi');
            $table->enum('tipe_pengumpulan', ['file', 'link', 'keduanya']);
            $table->dateTime('batas_waktu');
            $table->string('lampiran_path', 255)->nullable();
            $table->string('lampiran_nama_asli', 255)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('pengumpulan_tugas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->string('file_path', 255)->nullable();
            $table->string('file_nama_asli', 255)->nullable();
            $table->string('link', 500)->nullable();
            $table->string('catatan', 500)->nullable();
            $table->dateTime('dikumpulkan_pada');
            $table->boolean('terlambat')->default(false);
            $table->decimal('skor', 5, 2)->nullable();
            $table->text('umpan_balik')->nullable();
            $table->dateTime('dinilai_pada')->nullable();
            $table->timestamps();

            $table->unique(['tugas_id', 'siswa_id'], 'uq_pengumpulan_tugas_siswa');
            $table->index('siswa_id', 'idx_pengumpulan_siswa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('materi');
        Schema::dropIfExists('nilai');
        Schema::dropIfExists('penilaian');
    }
};

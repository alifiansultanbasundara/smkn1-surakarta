<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->string('ringkasan', 300);
            $table->text('isi');
            $table->string('cover', 255)->nullable();
            $table->enum('status', ['draft', 'terbit'])->default('draft');
            $table->dateTime('terbit_pada')->nullable();
            $table->foreignId('penulis_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'terbit_pada'], 'idx_berita_status_terbit');
        });

        Schema::create('galeri', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 150);
            $table->string('deskripsi', 300)->nullable();
            $table->string('kategori', 50)->nullable();
            $table->enum('tipe', ['foto', 'video']);
            $table->string('file_path', 255)->nullable();
            $table->string('youtube_id', 11)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->foreignId('diunggah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('profil_sekolah', function (Blueprint $table): void {
            $table->id();
            $table->string('label', 100);
            $table->text('nilai');
            $table->integer('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('mitra_industri', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 150);
            $table->string('bidang', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('website', 255)->nullable();
            $table->string('logo', 255)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('lowongan_bkk', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('mitra_industri_id')->nullable()->constrained('mitra_industri')->nullOnDelete();
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusan')->nullOnDelete();
            $table->string('judul', 200);
            $table->enum('tipe', ['magang_pkl', 'kerja']);
            $table->text('deskripsi');
            $table->text('kualifikasi')->nullable();
            $table->string('lokasi', 150)->nullable();
            $table->date('batas_pendaftaran')->nullable();
            $table->string('kontak_atau_link', 255)->nullable();
            $table->enum('status', ['buka', 'tutup'])->default('buka');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan_bkk');
        Schema::dropIfExists('mitra_industri');
        Schema::dropIfExists('profil_sekolah');
        Schema::dropIfExists('galeri');
        Schema::dropIfExists('berita');
    }
};

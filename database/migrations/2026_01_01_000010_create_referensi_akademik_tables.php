<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun_ajaran', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 9);
            $table->enum('semester', ['ganjil', 'genap']);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique(['nama', 'semester'], 'uq_tahun_ajaran_nama_semester');
        });

        Schema::create('jurusan', function (Blueprint $table): void {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama', 150);
            $table->string('singkatan', 20);
            $table->text('deskripsi');
            $table->string('gambar', 255)->nullable();
            $table->boolean('is_published')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('pengaturan', function (Blueprint $table): void {
            $table->id();
            $table->string('kunci', 60)->unique();
            $table->text('nilai')->nullable();
            $table->string('deskripsi', 200)->nullable();
            $table->timestamps();
        });

        Schema::create('pegawai', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->restrictOnDelete();
            $table->string('nip', 30)->unique();
            $table->string('nama_lengkap', 150)->index();
            $table->enum('tipe', ['guru', 'karyawan']);
            $table->string('jabatan', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('no_hp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->string('foto', 255)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['tipe', 'status_aktif'], 'idx_pegawai_tipe_aktif');
        });

        Schema::create('kelas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->foreignId('jurusan_id')->constrained('jurusan')->restrictOnDelete();
            $table->unsignedTinyInteger('tingkat');
            $table->string('nama', 30);
            $table->foreignId('wali_kelas_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tahun_ajaran_id', 'nama'], 'uq_kelas_ta_nama');
        });

        Schema::create('mata_pelajaran', function (Blueprint $table): void {
            $table->id();
            $table->string('kode', 15)->unique();
            $table->string('nama', 150);
            $table->enum('kelompok', ['umum', 'kejuruan']);
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusan')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajaran');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('pegawai');
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('jurusan');
        Schema::dropIfExists('tahun_ajaran');
    }
};

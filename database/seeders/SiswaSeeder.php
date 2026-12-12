<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\StatusSiswa;
use App\Models\Kelas;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $ta = TahunAjaran::aktifSekarang();
        $kelasList = Kelas::query()->orderBy('id')->get();
        if (! $ta || $kelasList->isEmpty()) {
            return;
        }

        $passwordHash = Hash::make(DatabaseSeeder::resolveSeedPassword());

        // 40 siswa fiktif tersebar ke 6 kelas (siswa pertama: NIS 20260001)
        for ($i = 1; $i <= 40; $i++) {
            $nis = sprintf('2026%04d', $i);
            $nisn = sprintf('009900%04d', $i);
            $nama = sprintf('Siswa Contoh %02d', $i);
            $jk = $i % 2 === 0 ? 'P' : 'L';

            $user = User::query()->firstOrNew(['username' => $nis]);
            $user->name = $nama;
            $user->email = null;
            $user->password = $passwordHash;
            $user->role = Role::Siswa;
            $user->is_active = true;
            $user->save();

            $siswa = Siswa::query()->firstOrNew(['nis' => $nis]);
            $siswa->user_id = $user->id;
            $siswa->nisn = $nisn;
            $siswa->nama_lengkap = $nama;
            $siswa->jenis_kelamin = $jk;
            $siswa->tempat_lahir = 'Surakarta';
            $siswa->tanggal_lahir = sprintf('2010-%02d-%02d', (($i - 1) % 12) + 1, (($i - 1) % 27) + 1);
            $siswa->alamat = 'Jl. Pendidikan Contoh No. '.$i.', Surakarta';
            $siswa->no_hp = '08560000'.sprintf('%04d', $i);
            $siswa->nama_wali = 'Wali Siswa Contoh '.$i;
            $siswa->tahun_masuk = 2026;
            $siswa->status = StatusSiswa::Aktif;
            $siswa->save();

            $kelas = $kelasList[($i - 1) % $kelasList->count()];

            RiwayatKelasSiswa::query()->updateOrCreate(
                ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $ta->id],
                [
                    'kelas_id' => $kelas->id,
                    'tanggal_mulai' => $ta->tanggal_mulai,
                    'tanggal_selesai' => null,
                    'is_current' => true,
                ]
            );
        }
    }
}

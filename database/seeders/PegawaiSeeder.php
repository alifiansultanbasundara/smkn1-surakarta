<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\TipePegawai;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $passwordHash = Hash::make(DatabaseSeeder::resolveSeedPassword());

        // 8 Guru fiktif (NIP diawali 9999) + 2 Karyawan fiktif
        $daftar = [
            ['nip' => '99990001', 'nama' => 'Guru Contoh 01 (Sari Dewi)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Matematika', 'jk' => 'P'],
            ['nip' => '99990002', 'nama' => 'Guru Contoh 02 (Budi Hartono)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Bahasa Indonesia', 'jk' => 'L'],
            ['nip' => '99990003', 'nama' => 'Guru Contoh 03 (Rina Kusuma)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Bahasa Inggris', 'jk' => 'P'],
            ['nip' => '99990004', 'nama' => 'Guru Contoh 04 (Agus Prasetyo)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Produktif AKL', 'jk' => 'L'],
            ['nip' => '99990005', 'nama' => 'Guru Contoh 05 (Dewi Lestari)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Produktif MPLB', 'jk' => 'P'],
            ['nip' => '99990006', 'nama' => 'Guru Contoh 06 (Hendra Wijaya)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Produktif PM', 'jk' => 'L'],
            ['nip' => '99990007', 'nama' => 'Guru Contoh 07 (Fajar Nugroho)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Produktif TJKT', 'jk' => 'L'],
            ['nip' => '99990008', 'nama' => 'Guru Contoh 08 (Nadia Putri)', 'tipe' => TipePegawai::Guru, 'jabatan' => 'Guru Informatika', 'jk' => 'P'],
            ['nip' => '99991001', 'nama' => 'Karyawan Contoh 01 (Slamet Riyadi)', 'tipe' => TipePegawai::Karyawan, 'jabatan' => 'Staf Tata Usaha', 'jk' => 'L'],
            ['nip' => '99991002', 'nama' => 'Karyawan Contoh 02 (Siti Aminah)', 'tipe' => TipePegawai::Karyawan, 'jabatan' => 'Pustakawan', 'jk' => 'P'],
        ];

        foreach ($daftar as $row) {
            $userId = null;

            if ($row['tipe'] === TipePegawai::Guru) {
                $user = User::query()->firstOrNew(['username' => $row['nip']]);
                $user->name = $row['nama'];
                $user->email = null;
                $user->password = $passwordHash;
                $user->role = Role::Guru;
                $user->is_active = true;
                $user->save();
                $userId = $user->id;
            }

            $pegawai = Pegawai::query()->firstOrNew(['nip' => $row['nip']]);
            $pegawai->user_id = $userId;
            $pegawai->nama_lengkap = $row['nama'];
            $pegawai->tipe = $row['tipe'];
            $pegawai->jabatan = $row['jabatan'];
            $pegawai->jenis_kelamin = $row['jk'];
            $pegawai->no_hp = '08139999'.substr($row['nip'], -4);
            $pegawai->email = null;
            $pegawai->status_aktif = true;
            $pegawai->save();
        }
    }
}

<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\TipePegawai;
use App\Models\Kelas;
use App\Models\Pegawai;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AkunService
{
    public function __construct(private BerkasService $berkasService) {}

    /**
     * Membuat akun user siswa, profil siswa, dan penempatan kelas awal dalam satu transaksi.
     *
     * @return array{siswa: Siswa, password_sementara: string}
     */
    public function buatSiswa(array $data, ?UploadedFile $foto = null): array
    {
        $passwordSementara = Str::password(10, symbols: false);
        $fotoPath = $foto ? $this->berkasService->simpan($foto, 'siswa', 'public')['path'] : null;

        try {
            $siswa = DB::transaction(function () use ($data, $passwordSementara, $fotoPath): Siswa {
                $user = new User([
                    'username' => $data['nis'],
                    'name' => $data['nama_lengkap'],
                    'email' => null,
                    'password' => Hash::make($passwordSementara),
                ]);
                $user->role = Role::Siswa;
                $user->is_active = true;
                $user->must_change_password = true;
                $user->save();

                $siswa = new Siswa([
                    'nis' => $data['nis'],
                    'nisn' => $data['nisn'] ?? null,
                    'nama_lengkap' => $data['nama_lengkap'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'tempat_lahir' => $data['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                    'alamat' => $data['alamat'] ?? null,
                    'no_hp' => $data['no_hp'] ?? null,
                    'nama_wali' => $data['nama_wali'] ?? null,
                    'tahun_masuk' => (int) $data['tahun_masuk'],
                    'status' => $data['status'],
                    'foto' => $fotoPath,
                ]);
                $siswa->user_id = $user->id;
                $siswa->save();

                if (! empty($data['kelas_id'])) {
                    $kelas = Kelas::query()->findOrFail((int) $data['kelas_id']);
                    RiwayatKelasSiswa::query()->create([
                        'siswa_id' => $siswa->id,
                        'kelas_id' => $kelas->id,
                        'tahun_ajaran_id' => $kelas->tahun_ajaran_id,
                        'tanggal_mulai' => today(),
                        'tanggal_selesai' => null,
                        'is_current' => true,
                    ]);
                }

                return $siswa;
            });
        } catch (\Throwable $e) {
            $this->berkasService->hapus($fotoPath, 'public');
            throw $e;
        }

        return [
            'siswa' => $siswa,
            'password_sementara' => $passwordSementara,
        ];
    }

    /**
     * Membuat profil pegawai dan akun user jika bertipe guru dalam satu transaksi.
     *
     * @return array{pegawai: Pegawai, password_sementara: ?string}
     */
    public function buatPegawai(array $data, ?UploadedFile $foto = null): array
    {
        $isGuru = $data['tipe'] === TipePegawai::Guru->value;
        $passwordSementara = $isGuru ? Str::password(10, symbols: false) : null;
        $fotoPath = $foto ? $this->berkasService->simpan($foto, 'pegawai', 'public')['path'] : null;

        try {
            $pegawai = DB::transaction(function () use ($data, $isGuru, $passwordSementara, $fotoPath): Pegawai {
                $userId = null;

                if ($isGuru && $passwordSementara !== null) {
                    $user = new User([
                        'username' => $data['nip'],
                        'name' => $data['nama_lengkap'],
                        'email' => $data['email'] ?? null,
                        'password' => Hash::make($passwordSementara),
                    ]);
                    $user->role = Role::Guru;
                    $user->is_active = (bool) ($data['status_aktif'] ?? true);
                    $user->must_change_password = true;
                    $user->save();
                    $userId = $user->id;
                }

                $pegawai = new Pegawai([
                    'nip' => $data['nip'],
                    'nama_lengkap' => $data['nama_lengkap'],
                    'tipe' => $data['tipe'],
                    'jabatan' => $data['jabatan'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'no_hp' => $data['no_hp'] ?? null,
                    'email' => $data['email'] ?? null,
                    'status_aktif' => (bool) ($data['status_aktif'] ?? true),
                    'foto' => $fotoPath,
                ]);
                $pegawai->user_id = $userId;
                $pegawai->save();

                return $pegawai;
            });
        } catch (\Throwable $e) {
            $this->berkasService->hapus($fotoPath, 'public');
            throw $e;
        }

        return [
            'pegawai' => $pegawai,
            'password_sementara' => $passwordSementara,
        ];
    }

    /**
     * Membuat akun guru ketika pegawai karyawan diubah tipenya menjadi guru.
     */
    public function buatAkunUntukGuru(Pegawai $pegawai): string
    {
        $passwordSementara = Str::password(10, symbols: false);

        DB::transaction(function () use ($pegawai, $passwordSementara): void {
            $user = new User([
                'username' => $pegawai->nip,
                'name' => $pegawai->nama_lengkap,
                'email' => $pegawai->email,
                'password' => Hash::make($passwordSementara),
            ]);
            $user->role = Role::Guru;
            $user->is_active = (bool) $pegawai->status_aktif;
            $user->must_change_password = true;
            $user->save();

            $pegawai->user_id = $user->id;
            $pegawai->save();
        });

        return $passwordSementara;
    }

    /**
     * Menyetel ulang password akun menjadi acak 10 karakter (ditampilkan sekali ke Admin).
     */
    public function resetPassword(User $user): string
    {
        $passwordBaru = Str::password(10, symbols: false);

        $user->forceFill([
            'password' => Hash::make($passwordBaru),
            'must_change_password' => true,
        ])->save();

        return $passwordBaru;
    }
}

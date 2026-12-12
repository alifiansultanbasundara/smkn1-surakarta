<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private static ?string $generatedPassword = null;

    /**
     * Mengambil password default seeder dari .env atau membuat acak sekali jalan.
     */
    public static function resolveSeedPassword(): string
    {
        if (self::$generatedPassword !== null) {
            return self::$generatedPassword;
        }

        $fromConfig = config('sekolah.seed_default_password');
        self::$generatedPassword = is_string($fromConfig) && $fromConfig !== ''
            ? $fromConfig
            : Str::password(12);

        return self::$generatedPassword;
    }

    public function run(): void
    {
        $password = self::resolveSeedPassword();

        $this->call([
            PengaturanSeeder::class,
            AkunAdminSeeder::class,
            TahunAjaranSeeder::class,
            JurusanSeeder::class,
            PegawaiSeeder::class,
            KelasSeeder::class,
            MapelSeeder::class,
            SiswaSeeder::class,
            PenugasanJadwalSeeder::class,
            KontenPublikSeeder::class,
            DemoAkademikSeeder::class,
        ]);

        if ($this->command) {
            $this->command->info('Seed selesai. Akun demo (admin | guru 99990001 | siswa 20260001) memakai password: '.$password);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Services\StatistikService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatistikCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_commands_run_and_match_statistik_service(): void
    {
        $this->seed();

        $statistik = app(StatistikService::class)->ringkasanSekolah();

        $this->artisan('sekolah:statistik')
            ->expectsOutputToContain((string) $statistik['siswa_aktif'])
            ->expectsOutputToContain((string) $statistik['guru_aktif'])
            ->assertExitCode(0);

        $this->artisan('sekolah:cek-integritas')
            ->expectsOutputToContain('OK:')
            ->assertExitCode(0);
    }
}

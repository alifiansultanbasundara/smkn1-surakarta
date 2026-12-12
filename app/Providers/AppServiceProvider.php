<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Deteksi N+1 lazy loading selama pengembangan dan pengujian
        Model::preventLazyLoading(! app()->isProduction());

        View::composer(['layouts.public', 'partials.footer', 'partials.navbar-public'], function ($view): void {
            $pengaturan = [];
            if (Schema::hasTable('pengaturan')) {
                $pengaturan = Pengaturan::semuaPeta();
            }
            $view->with('pengaturanGlobal', $pengaturan);
        });
    }
}

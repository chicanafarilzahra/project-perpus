<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Atur default string length (biar gak error di MySQL lama)
        Schema::defaultStringLength(191);

        // Kalau pakai pagination, default ke bootstrap
        Paginator::useBootstrapFive();

        // Bisa juga buat share data ke semua view
        // view()->share('appName', config('app.name'));
    }
}

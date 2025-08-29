<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // if (Config::get('app.app_https')) {
        //     $this->app['request']->server->set('HTTPS', true);
        //     URL::forceScheme('https');
        // }

        Carbon::setLocale('id');

        /**
         * Daftarkan komponen blade custom dari folder layoutsProfile
         * Sekarang semua file dalam resources/views/layoutsProfile/
         * bisa dipanggil dengan prefix <x-profile-...>
         */
        Blade::anonymousComponentPath(
            resource_path('views/layoutsProfile'),
            'profile'
        );
    }
}

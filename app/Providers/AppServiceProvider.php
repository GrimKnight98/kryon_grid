<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        //directivas custom para roles admin y csutomer

        Blade::if('admin', function () {
            return auth()->check() && auth()->user()->user_type === 'admin';
        });

        Blade::if('customer', function () {
            return auth()->check() && auth()->user()->user_type === 'customer';
        });

    }
}

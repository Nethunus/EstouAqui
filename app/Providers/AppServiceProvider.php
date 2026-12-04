<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('login-administrador', function (Request $request) {
            return [
                Limit::perMinute(30)->by($request->ip()),
                Limit::perMinute(5)->by($request->ip().'|'.mb_strtolower($request->string('email')->toString())),
            ];
        });

        RateLimiter::for('recuperacao-administrador', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('troca-senha-administrador', fn (Request $request) => Limit::perMinute(5)->by($request->user()->getAuthIdentifier()));
    }
}

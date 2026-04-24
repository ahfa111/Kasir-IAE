<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
    }

    public function boot()
    {
        if (str_contains(config('app.url'), 'ngrok') || request()->headers->has('x-forwarded-proto') || env('APP_ENV') === 'local') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}

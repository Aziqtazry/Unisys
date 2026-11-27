<?php

namespace App\Providers;

use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // Force HTTPS only when accessed through a non-local host
        // (so cookies, redirects, and Inertia responses all use the right scheme).
        if (str_starts_with((string) config('app.url'), 'https://')) {
            $host = request()->getHost();
            if (!in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
                URL::forceScheme('https');
            }
        }
    }
}

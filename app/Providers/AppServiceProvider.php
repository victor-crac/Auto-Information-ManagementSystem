<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(CertificateGeneratorService::class, function ($app) {
        return new CertificateGeneratorService(
            Storage::disk('public') // or whatever disk you're using
        );
    });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
         if (app()->environment('local')) {
        URL::forceScheme('http');
        URL::forceRootUrl(config('app.url'));
    }
    }
}

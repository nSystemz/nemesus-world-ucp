<?php

namespace App\Providers;

use App\Support\Sprache;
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
        // Fehlerseiten (z. B. 404) laufen ohne Session und Middleware - dort gilt die zuletzt gewaehlte Sprache aus dem Cookie.
        if (! $this->app->runningInConsole()) {
            $sprache = $this->app['request']->cookies->get(Sprache::COOKIE);
            if (Sprache::gueltig($sprache)) {
                $this->app->setLocale($sprache);
            }
        }
    }
}

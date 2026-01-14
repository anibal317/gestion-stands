<?php

namespace Vendor\GestionStands;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class GestionStandsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/Migrations');

        // Load routes
        $this->loadRoutesFrom(__DIR__.'/Routes/web.php');

        // Load views
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'gestion-stands');

        // Handle CORS for API
        if ($this->app->runningInConsole() === false) {
            $this->app['router']->middlewareGroup('api', [
                \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
                \Illuminate\Routing\Middleware\SubstituteBindings::class,
            ]);
        }

        // Publish config
        $this->publishes([
            __DIR__.'/Config/gestion-stands.php' => config_path('gestion-stands.php'),
        ], 'config');

    public function register()
    {
        //
    }
}
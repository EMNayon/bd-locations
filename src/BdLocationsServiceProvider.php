<?php

namespace Sanvalabs\BdLocations;

use Illuminate\Support\ServiceProvider;
use Sanvalabs\BdLocations\Commands\InstallCommand;
use Sanvalabs\BdLocations\Commands\SeedCommand;

class BdLocationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/bd-locations.php', 'bd-locations');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/bd-locations.php' => config_path('bd-locations.php'),
        ], 'bd-locations-config');

        // Laravel replaces the placeholder date in the name with the publish time.
        $this->publishesMigrations([
            __DIR__.'/../database/migrations/create_bd_locations_tables.php.stub' => database_path('migrations/2024_01_01_000000_create_bd_locations_tables.php'),
        ], 'bd-locations-migrations');

        if (config('bd-locations.routes.enabled')) {
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        }

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class, SeedCommand::class]);
        }
    }
}

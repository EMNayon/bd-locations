<?php

namespace Sanvalabs\BdLocations\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Sanvalabs\BdLocations\BdLocationsServiceProvider;
use Sanvalabs\BdLocations\LocationSeeder;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [BdLocationsServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
    }

    /**
     * Run the package's own migration stub and load the data before every test.
     */
    protected function defineDatabaseMigrations(): void
    {
        (include __DIR__.'/../database/migrations/create_bd_locations_tables.php.stub')->up();

        $this->app->make(LocationSeeder::class)->run();
    }
}

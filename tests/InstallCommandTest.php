<?php

namespace Sanvalabs\BdLocations\Tests;

use Illuminate\Support\Facades\File;
use Orchestra\Testbench\TestCase as Orchestra;
use PHPUnit\Framework\Attributes\Test;
use Sanvalabs\BdLocations\BdLocationsServiceProvider;
use Sanvalabs\BdLocations\Models\Upazila;

/**
 * Starts with an empty database, like a fresh app.
 */
class InstallCommandTest extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [BdLocationsServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']);
    }

    protected function tearDown(): void
    {
        File::delete($this->publishedMigrations());

        parent::tearDown();
    }

    protected function publishedMigrations(): array
    {
        return File::glob(database_path('migrations/*create_bd_locations_tables.php'));
    }

    #[Test]
    public function it_publishes_migrates_and_seeds(): void
    {
        $this->artisan('bd-locations:install')->assertSuccessful();

        $this->assertCount(1, $this->publishedMigrations());
        $this->assertSame(495, Upazila::count());
    }

    #[Test]
    public function running_it_twice_does_not_publish_the_migration_again(): void
    {
        $this->artisan('bd-locations:install')->assertSuccessful();
        $this->artisan('bd-locations:install')
            ->expectsOutputToContain('already published')
            ->assertSuccessful();

        $this->assertCount(1, $this->publishedMigrations());
    }
}

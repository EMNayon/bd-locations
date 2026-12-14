<?php

namespace Sanvalabs\BdLocations\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected $signature = 'bd-locations:install';

    protected $description = 'Publish the migration, create the tables and load all locations';

    public function handle(): int
    {
        if ($this->migrationPublished()) {
            $this->components->info('Migration already published, skipping.');
        } else {
            $this->call('vendor:publish', ['--tag' => 'bd-locations-migrations']);
        }

        $this->call('migrate');
        $this->call('bd-locations:seed');

        return self::SUCCESS;
    }

    protected function migrationPublished(): bool
    {
        return collect(File::glob(database_path('migrations/*create_bd_locations_tables.php')))->isNotEmpty();
    }
}

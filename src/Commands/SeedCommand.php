<?php

namespace Sanvalabs\BdLocations\Commands;

use Illuminate\Console\Command;
use Sanvalabs\BdLocations\LocationSeeder;

class SeedCommand extends Command
{
    protected $signature = 'bd-locations:seed';

    protected $description = 'Load or refresh all divisions, districts and upazilas';

    public function handle(LocationSeeder $seeder): int
    {
        $counts = $seeder->run();

        foreach ($counts as $table => $count) {
            $this->components->twoColumnDetail(ucfirst($table), (string) $count);
        }

        $this->components->info('Bangladesh locations loaded.');

        return self::SUCCESS;
    }
}

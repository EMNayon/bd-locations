<?php

namespace Sanvalabs\BdLocations;

use Sanvalabs\BdLocations\Models\District;
use Sanvalabs\BdLocations\Models\Division;
use Sanvalabs\BdLocations\Models\Upazila;

class LocationSeeder
{
    /**
     * Load the bundled data. Safe to run again: existing rows are updated, not duplicated.
     *
     * @return array<string, int> rows per table
     */
    public function run(): array
    {
        $counts = [];

        // Parents first, so the foreign keys exist.
        foreach (['divisions' => Division::class, 'districts' => District::class, 'upazilas' => Upazila::class] as $file => $model) {
            $rows = json_decode(file_get_contents(__DIR__."/../database/data/{$file}.json"), true);

            foreach (array_chunk($rows, 200) as $chunk) {
                $model::upsert($chunk, ['id'], array_diff(array_keys($chunk[0]), ['id']));
            }

            $counts[$file] = count($rows);
        }

        return $counts;
    }
}

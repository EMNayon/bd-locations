<?php

namespace Sanvalabs\BdLocations\Tests;

use PHPUnit\Framework\Attributes\Test;

class RoutesDisabledTest extends TestCase
{
    #[Test]
    public function routes_are_off_by_default(): void
    {
        $this->getJson('/bd-locations/divisions')->assertNotFound();
    }
}

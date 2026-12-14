<?php

namespace Sanvalabs\BdLocations\Tests;

use PHPUnit\Framework\Attributes\Test;
use Sanvalabs\BdLocations\Models\District;
use Sanvalabs\BdLocations\Models\Division;

class RouteTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('bd-locations.routes.enabled', true);
    }

    #[Test]
    public function it_lists_divisions(): void
    {
        $this->getJson('/bd-locations/divisions')
            ->assertOk()
            ->assertJsonCount(8)
            ->assertJsonFragment(['name' => 'Dhaka', 'name_bn' => 'ঢাকা']);
    }

    #[Test]
    public function it_lists_districts_of_a_division(): void
    {
        $sylhet = Division::where('name', 'Sylhet')->first();

        $this->getJson("/bd-locations/divisions/{$sylhet->id}/districts")
            ->assertOk()
            ->assertJsonCount(4)
            ->assertJsonPath('0', ['id' => District::where('name', 'Habiganj')->value('id'), 'name' => 'Habiganj', 'name_bn' => 'হবিগঞ্জ']);
    }

    #[Test]
    public function it_lists_upazilas_of_a_district(): void
    {
        $dhaka = District::where('name', 'Dhaka')->first();

        $this->getJson("/bd-locations/districts/{$dhaka->id}/upazilas")
            ->assertOk()
            ->assertJsonCount(5);
    }

    #[Test]
    public function an_unknown_id_returns_404(): void
    {
        $this->getJson('/bd-locations/divisions/999/districts')->assertNotFound();
    }
}

<?php

namespace Sanvalabs\BdLocations\Tests;

use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Sanvalabs\BdLocations\LocationSeeder;
use Sanvalabs\BdLocations\Models\District;
use Sanvalabs\BdLocations\Models\Division;
use Sanvalabs\BdLocations\Models\Upazila;

class LocationTest extends TestCase
{
    #[Test]
    public function it_loads_every_location(): void
    {
        $this->assertSame(8, Division::count());
        $this->assertSame(64, District::count());
        $this->assertSame(495, Upazila::count());
    }

    #[Test]
    public function tables_have_the_bd_prefix(): void
    {
        $this->assertTrue(Schema::hasTable('bd_divisions'));
        $this->assertTrue(Schema::hasTable('bd_districts'));
        $this->assertTrue(Schema::hasTable('bd_upazilas'));
    }

    #[Test]
    public function every_division_has_the_right_number_of_districts(): void
    {
        $counts = Division::withCount('districts')->pluck('districts_count', 'name')->all();

        $this->assertSame([
            'Chattogram' => 11, 'Rajshahi' => 8, 'Khulna' => 10, 'Barishal' => 6,
            'Sylhet' => 4, 'Dhaka' => 13, 'Rangpur' => 8, 'Mymensingh' => 4,
        ], $counts);
    }

    #[Test]
    public function a_district_has_its_upazilas(): void
    {
        $dhaka = District::where('name', 'Dhaka')->first();

        $this->assertEqualsCanonicalizing(
            ['Savar', 'Dhamrai', 'Keraniganj', 'Nawabganj', 'Dohar'],
            $dhaka->upazilas->pluck('name')->all(),
        );
    }

    #[Test]
    public function an_upazila_knows_its_district_and_division(): void
    {
        $savar = Upazila::where('name', 'Savar')->first();

        $this->assertSame('Dhaka', $savar->district->name);
        $this->assertSame('Dhaka', $savar->district->division->name);
    }

    #[Test]
    public function a_division_has_its_upazilas_through_districts(): void
    {
        $this->assertSame(495, Division::all()->sum(fn ($division) => $division->upazilas()->count()));
    }

    #[Test]
    public function names_are_stored_in_bangla_too(): void
    {
        $this->assertSame('ঢাকা', Division::where('name', 'Dhaka')->value('name_bn'));
        $this->assertSame('সাভার', Upazila::where('name', 'Savar')->value('name_bn'));
    }

    #[Test]
    public function local_name_follows_the_app_locale(): void
    {
        $division = Division::where('name', 'Sylhet')->first();

        $this->assertSame('Sylhet', $division->local_name);

        app()->setLocale('bn');

        $this->assertSame('সিলেট', $division->local_name);
    }

    #[Test]
    public function seeding_again_does_not_duplicate_rows(): void
    {
        $this->app->make(LocationSeeder::class)->run();

        $this->assertSame(64, District::count());
    }

    #[Test]
    public function the_seed_command_reports_the_counts(): void
    {
        $this->artisan('bd-locations:seed')
            ->expectsOutputToContain('495')
            ->assertSuccessful();
    }
}

# BD Locations for Laravel

All 8 divisions, 64 districts and 495 upazilas of Bangladesh, with English and Bangla names, Eloquent models and optional JSON routes for dependent dropdowns.

```php
use Sanvalabs\BdLocations\Models\District;

$dhaka = District::where('name', 'Dhaka')->first();

$dhaka->name_bn;                   // ঢাকা
$dhaka->division->name;            // Dhaka
$dhaka->upazilas->pluck('name');   // Savar, Dhamrai, Keraniganj, Nawabganj, Dohar
```

## Installation

```bash
composer require sanvalabs/bd-locations
```

```bash
php artisan bd-locations:install
```

The install command publishes the migration, runs `migrate` and loads every location. It is safe to run again.

## Tables

| Table | Rows | Columns |
|---|---|---|
| `bd_divisions` | 8 | `id`, `name`, `name_bn`, `bbs_code`, `lat`, `lon` |
| `bd_districts` | 64 | `id`, `division_id`, `name`, `name_bn`, `bbs_code`, `lat`, `lon` |
| `bd_upazilas` | 495 | `id`, `district_id`, `name`, `name_bn`, `bbs_code`, `lat`, `lon` |

`bbs_code` is the official Bangladesh Bureau of Statistics geocode, for example `BD3026` for Dhaka district.

## Usage

### Models and relationships

```php
use Sanvalabs\BdLocations\Models\Division;
use Sanvalabs\BdLocations\Models\District;
use Sanvalabs\BdLocations\Models\Upazila;

Division::all();                                     // 8 divisions
Division::where('name', 'Sylhet')->first()->districts;
District::find(1)->upazilas;
Upazila::where('name', 'Savar')->first()->district->division;

// Every upazila of a division, through its districts
Division::where('name', 'Khulna')->first()->upazilas;
```

### Bangla names

Each record has `name` and `name_bn`. `local_name` picks one by the app locale:

```php
$division->local_name;   // "Sylhet", or "সিলেট" when app()->getLocale() is "bn"
```

### Saving an address

Point your own tables at the location tables:

```php
Schema::create('addresses', function (Blueprint $table) {
    $table->id();
    $table->foreignId('division_id')->constrained('bd_divisions');
    $table->foreignId('district_id')->constrained('bd_districts');
    $table->foreignId('upazila_id')->constrained('bd_upazilas');
    $table->string('street');
});
```

```php
class Address extends Model
{
    public function upazila(): BelongsTo
    {
        return $this->belongsTo(\Sanvalabs\BdLocations\Models\Upazila::class);
    }
}
```

### Dropdown API routes

Turn them on in the config (`routes.enabled => true`) to get JSON endpoints for dependent dropdowns:

| Route | Returns |
|---|---|
| `GET /bd-locations/divisions` | All divisions |
| `GET /bd-locations/divisions/{id}/districts` | Districts of a division |
| `GET /bd-locations/districts/{id}/upazilas` | Upazilas of a district |

```json
[
    { "id": 38, "name": "Habiganj", "name_bn": "হবিগঞ্জ" },
    { "id": 37, "name": "Moulvibazar", "name_bn": "মৌলভীবাজার" }
]
```

Lists are sorted by English name. An unknown ID returns 404.

## Configuration

```bash
php artisan vendor:publish --tag=bd-locations-config
```

`config/bd-locations.php`:

```php
return [
    // Change before running the migration if these names clash with your tables
    'tables' => [
        'divisions' => 'bd_divisions',
        'districts' => 'bd_districts',
        'upazilas' => 'bd_upazilas',
    ],

    'routes' => [
        'enabled' => false,
        'prefix' => 'bd-locations',
        'middleware' => ['api'],
    ],
];
```

## Commands

| Command | What it does |
|---|---|
| `php artisan bd-locations:install` | Publish the migration, migrate, and load the data |
| `php artisan bd-locations:seed` | Load or refresh the data only. Existing rows are updated, not duplicated |

## Data source

The data comes from [nuhil/bangladesh-geocode](https://github.com/nuhil/bangladesh-geocode) (MIT License, © Nuhil Mehdy), which combines:

- Official names, BBS geocodes and coordinates from the **Bangladesh Bureau of Statistics**, published as the *Bangladesh Subnational Administrative Boundaries (COD-AB)* dataset by UN OCHA on the [Humanitarian Data Exchange](https://data.humdata.org/dataset/cod-ab-bgd) ([CC BY-IGO](https://creativecommons.org/licenses/by/3.0/igo/)).
- Bangla names collected from [bangladesh.gov.bd](https://bangladesh.gov.bd).

English names follow the official BBS spelling, for example *Chattogram*, *Barishal* and *Cumilla*.

## Testing

```bash
composer test
```

## License

MIT. See [LICENSE](LICENSE).

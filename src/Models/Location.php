<?php

namespace Sanvalabs\BdLocations\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared code for Division, District and Upazila.
 *
 * @property int $id
 * @property string $name
 * @property string $name_bn
 * @property string|null $bbs_code
 */
abstract class Location extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'lat' => 'float',
        'lon' => 'float',
    ];

    /**
     * Key in config('bd-locations.tables'), e.g. "divisions".
     */
    abstract protected function tableKey(): string;

    public function getTable(): string
    {
        return config('bd-locations.tables.'.$this->tableKey());
    }

    /**
     * Bangla name when the app locale is "bn", English otherwise.
     */
    protected function localName(): Attribute
    {
        return Attribute::get(fn () => app()->getLocale() === 'bn' ? $this->name_bn : $this->name);
    }
}

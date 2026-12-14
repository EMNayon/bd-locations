<?php

namespace Sanvalabs\BdLocations\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Upazila extends Location
{
    protected function tableKey(): string
    {
        return 'upazilas';
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}

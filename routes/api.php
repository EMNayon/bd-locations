<?php

use Illuminate\Support\Facades\Route;
use Sanvalabs\BdLocations\Http\LocationController;

Route::prefix(config('bd-locations.routes.prefix'))
    ->middleware(config('bd-locations.routes.middleware'))
    ->name('bd-locations.')
    ->group(function () {
        Route::get('divisions', [LocationController::class, 'divisions'])->name('divisions');
        Route::get('divisions/{division}/districts', [LocationController::class, 'districts'])->whereNumber('division')->name('districts');
        Route::get('districts/{district}/upazilas', [LocationController::class, 'upazilas'])->whereNumber('district')->name('upazilas');
    });

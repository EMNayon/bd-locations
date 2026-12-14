<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Table names
    |--------------------------------------------------------------------------
    |
    | Prefixed with "bd_" so they do not clash with tables in your app.
    | Change them before running the migration.
    |
    */

    'tables' => [
        'divisions' => 'bd_divisions',
        'districts' => 'bd_districts',
        'upazilas' => 'bd_upazilas',
    ],

    /*
    |--------------------------------------------------------------------------
    | Dropdown API routes
    |--------------------------------------------------------------------------
    |
    | JSON endpoints for dependent dropdowns:
    |   GET /bd-locations/divisions
    |   GET /bd-locations/divisions/{division}/districts
    |   GET /bd-locations/districts/{district}/upazilas
    |
    */

    'routes' => [
        'enabled' => false,
        'prefix' => 'bd-locations',
        'middleware' => ['api'],
    ],

];

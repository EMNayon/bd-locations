<?php

namespace Sanvalabs\BdLocations\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Sanvalabs\BdLocations\Models\District;
use Sanvalabs\BdLocations\Models\Division;

class LocationController extends Controller
{
    protected const COLUMNS = ['id', 'name', 'name_bn'];

    public function divisions(): JsonResponse
    {
        return response()->json(Division::orderBy('name')->get(self::COLUMNS));
    }

    public function districts(int $division): JsonResponse
    {
        return response()->json(Division::findOrFail($division)->districts()->orderBy('name')->get(self::COLUMNS));
    }

    public function upazilas(int $district): JsonResponse
    {
        return response()->json(District::findOrFail($district)->upazilas()->orderBy('name')->get(self::COLUMNS));
    }
}

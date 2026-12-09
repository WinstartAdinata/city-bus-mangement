<?php

namespace App\Services\Route;

use App\Models\Route;

class GetRouteListService
{
    public function execute()
    {
        return Route::query()
            ->select('routes.*')
            ->join('cities as origin_city', 'origin_city.id', '=', 'routes.origin_city_id')
            ->with(['origin', 'destination'])
            ->orderBy('routes.id')
            ->orderBy('origin_city.name')
            ->paginate(5);
    }
}

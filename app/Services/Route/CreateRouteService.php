<?php

namespace App\Services\Route;

use App\Models\Route;

class CreateRouteService
{
    public function execute(array $data): Route
    {
        return Route::create($data);
    }
}

<?php

namespace App\Services\Route;

use App\Models\Route;

class UpdateRouteService
{
    public function execute(Route $route, array $data): bool
    {
        return $route->update($data);
    }
}

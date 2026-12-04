<?php

namespace App\Services\Route;

use App\Models\Route;

class DeleteRouteService
{
    public function execute(Route $route): ?bool
    {
        return $route->delete();
    }
}

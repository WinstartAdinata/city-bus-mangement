<?php

namespace App\Services\Route;

use App\Models\Route;

class DeleteRouteService
{
    public function execute(Route $route): bool
    {
        if ($route->trips()->exists()) {
            return false;
        }

        return $route->delete();
    }
}

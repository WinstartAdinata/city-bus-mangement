<?php

namespace App\Services\Route;

use App\Models\Route;

class GetRouteListService
{
    public function execute()
    {
        return Route::with(['origin', 'destination'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }
}

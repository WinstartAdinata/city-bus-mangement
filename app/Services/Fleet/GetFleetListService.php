<?php

namespace App\Services\Fleet;

use App\Models\Bus;

class GetFleetListService
{
    public function execute()
    {
        return Bus::with('busType')
            ->orderByDesc('updated_at')
            ->paginate(5);
    }
}

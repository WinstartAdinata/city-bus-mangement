<?php

namespace App\Services\Fleet;

use App\Models\Bus;

class DeleteFleetService
{
    public function execute(Bus $bus): bool
    {
        if ($bus->trips()->exists()) {
            return false;
        }

        $bus->delete();

        return true;
    }
}

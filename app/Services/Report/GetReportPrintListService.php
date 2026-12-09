<?php

namespace App\Services\Report;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Collection;

class GetReportPrintListService
{
    public function execute(array $filters = []): Collection
    {
        return Trip::query()
            ->forReport()
            ->filterReport($filters)
            ->orderBy('trip_code', 'asc')
            ->get();
    }
}

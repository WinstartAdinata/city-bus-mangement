<?php

namespace App\Services\Report;

use App\Models\Trip;
use Illuminate\Pagination\LengthAwarePaginator;

class GetReportListService
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return Trip::query()
            ->forReport()
            ->filterReport($filters)
            ->orderByDesc('departure_at')
            ->paginate(5);
    }
}

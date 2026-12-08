<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\FilterReportRequest;
use App\Models\Bus;
use App\Models\Trip;
use App\Services\Report\GetReportDetailService;
use App\Services\Report\GetReportListService;
use App\Services\Report\GetReportPrintListService;
use App\Services\Report\GetReportSummaryService;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(
        FilterReportRequest $request,
        GetReportListService $listService,
        GetReportSummaryService $summaryService
    ) {
        $filters = $request->filters();

        return view('reports.index', [
            'trips' => $listService->execute($filters)->withQueryString(),
            'summary' => $summaryService->execute($filters),
            'buses' => Bus::orderBy('name')->get(['id', 'name', 'bus_code']),
        ]);
    }

    public function show(Trip $trip, GetReportDetailService $service)
    {
        $detail = $service->execute($trip);

        return view('reports.show', compact('trip', 'detail'));
    }

    public function print(
        FilterReportRequest $request,
        GetReportPrintListService $printService,
        GetReportSummaryService $summaryService
    ) {
        $filters = $request->filters();

        $pdf = Pdf::loadView('reports.pdf', [
            'trips' => $printService->execute($filters),
            'summary' => $summaryService->execute($filters),
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('transaction-report-' . now()->format('Ymd-His') . '.pdf');
    }
}

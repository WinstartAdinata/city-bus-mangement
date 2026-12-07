<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\FilterReportRequest;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Trip;
use App\Services\Report\GetReportListService;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(FilterReportRequest $request, GetReportListService $listService)
    {
        $filters = $request->filters();

        return view('reports.index', [
            'trips' => $listService->execute($filters)->withQueryString(),
            'totals' => $this->service->totals($filters),
            'title' => $this->service->title($filters),
            'subtitle' => $this->service->subtitle($filters),
            'buses' => Bus::orderBy('name')->get(['id', 'name', 'bus_code']),
        ]);
    }

    public function show(Trip $trip)
    {
        $bookings = Booking::where('trip_id', $trip->id)
            ->where('status', 'paid')
            ->with('passengers')
            ->orderBy('book_code')
            ->get();

        return view('reports.show', compact('trip', 'bookings'));
    }

    public function print(FilterReportRequest $request)
    {
        $filters = $request->filters();

        $trips = $this->service->query($filters)
            ->orderBy('trips.departure_at')
            ->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'trips' => $trips,
            'bookCodes' => $this->service->bookCodes($trips->pluck('id')),
            'totals' => $this->service->totals($filters),
            'title' => $this->service->title($filters),
            'subtitle' => $this->service->subtitle($filters),
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('transaction-report-' . now()->format('Ymd-His') . '.pdf');
    }
}

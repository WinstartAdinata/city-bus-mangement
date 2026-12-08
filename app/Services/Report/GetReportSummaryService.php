<?php

namespace App\Services\Report;

use App\Enums\PassengerType;
use App\Models\BookingPassenger;
use App\Models\Bus;
use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class GetReportSummaryService
{
    public function execute(array $filters = []): array
    {
        $passengers = BookingPassenger::query()
            ->paid()
            ->whereHas('trip', fn(Builder $trip) => $trip->filterReport($filters));

        return [
            'title' => $this->getTitle($filters),
            'subtitle' => $this->getSubtitle($filters),
            'totals' => [
                'trips' => Trip::query()
                    ->whereHas('bookingPassengers', fn(Builder $q) => $q->paid())
                    ->filterReport($filters)
                    ->count(),
                'tickets' => (clone $passengers)->count(),
                'adults' => (clone $passengers)->where('passenger_type', PassengerType::Adult->value)->count(),
                'children' => (clone $passengers)->where('passenger_type', PassengerType::Child->value)->count(),
                'revenue' => (int) (clone $passengers)->sum('passenger_price'),
            ],
        ];
    }

    private function getTitle(array $filters): string
    {
        $from = $filters['departure_from'] ?? null;
        $to = $filters['departure_to'] ?? null;

        return match (true) {
            $from && $to => __('messages.report.title_range', [
                'from' => $this->formatDate($from),
                'to' => $this->formatDate($to),
            ]),
            (bool) $from => __('messages.report.title_from', ['from' => $this->formatDate($from)]),
            (bool) $to => __('messages.report.title_until', ['to' => $this->formatDate($to)]),
            default => __('messages.report.title'),
        };
    }

    /** Keterangan untuk filter selain tanggal keberangkatan. */
    private function getSubtitle(array $filters): array
    {
        $lines = [];

        if (!empty($filters['bus_id'])) {
            $lines[] = __('messages.transaction_report.bus') . ': ' . (Bus::find($filters['bus_id'])?->name ?? '-');
        }

        if (!empty($filters['arrival_from']) || !empty($filters['arrival_to'])) {
            $lines[] = __('messages.transaction_report.arrival') . ': '
                . (!empty($filters['arrival_from']) ? $this->formatDate($filters['arrival_from']) : '…')
                . ' – '
                . (!empty($filters['arrival_to']) ? $this->formatDate($filters['arrival_to']) : '…');
        }

        return $lines;
    }

    private function formatDate(string $date): string
    {
        return Carbon::parse($date)->translatedFormat('d F Y');
    }
}

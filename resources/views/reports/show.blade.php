@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.report.detail_title', ['code' => $trip->trip_code])" :description="$trip->bus_name .
        ' (' .
        $trip->bus_type_name .
        ') · ' .
        $trip->origin_city_name .
        ' → ' .
        $trip->destination_city_name .
        ' · ' .
        $trip->departure_at->format('d M Y H:i')" :empty-message="__('messages.report.empty')" :is-empty="$detail['bookings']->isEmpty()" :colspan="5">

        <x-slot:actions>
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-secondary">
                ← {{ __('messages.report.back') }}
            </a>
        </x-slot:actions>

        <x-slot:head>
            <th class="w-[16%]">{{ __('messages.report.book_code') }}</th>
            <th class="w-[32%]">{{ __('messages.report.passenger') }}</th>
            <th class="w-[14%]">{{ __('messages.report.type') }}</th>
            <th class="w-[10%]">{{ __('messages.report.seat') }}</th>
            <th class="w-[28%] text-right">{{ __('messages.report.price') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($detail['bookings'] as $booking)
                @php $hasSubtotal = $booking->passengers->count() > 1; @endphp

                @foreach ($booking->passengers as $passenger)
                    <tr class="row-hover">
                        @if ($loop->first)
                            <td class="align-top font-semibold text-ink"
                                rowspan="{{ $booking->passengers->count() + ($hasSubtotal ? 1 : 0) }}">
                                {{ $booking->book_code }}
                            </td>
                        @endif
                        <td class="truncate" title="{{ $passenger->display_name }}">
                            {{ $passenger->display_name }}
                        </td>
                        <td>
                            <span
                                class="badge {{ $passenger->passenger_type->value === 'adult' ? 'badge-info' : 'badge-warning' }}">
                                {{ __('messages.report.' . $passenger->passenger_type->value) }}
                            </span>
                        </td>
                        <td>{{ $passenger->seat_code }}</td>
                        <td class="text-right">
                            Rp {{ number_format($passenger->passenger_price, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach

                @if ($hasSubtotal)
                    <tr class="bg-surface-muted text-xs text-muted">
                        <td colspan="3" class="px-6 py-2 text-right">
                            {{-- {{ __('messages.report.subtotal') }} {{ $booking->book_code }} --}}
                        </td>
                        <td class="px-6 py-2 text-right font-semibold text-body">
                            Rp {{ number_format($booking->passengers->sum('passenger_price'), 0, ',', '.') }}
                        </td>
                    </tr>
                @endif
            @endforeach

            <tr class="bg-primary-soft font-semibold text-primary">
                <td colspan="2" class="px-6 py-3">{{ __('messages.report.total') }}</td>
                <td colspan="2" class="px-6 py-3">
                    {{ $detail['adults'] }} {{ __('messages.report.adult') }},
                    {{ $detail['children'] }} {{ __('messages.report.child') }}
                </td>
                <td class="px-6 py-3 text-right">Rp {{ number_format($detail['revenue'], 0, ',', '.') }}</td>
            </tr>
        </x-slot:body>
    </x-table>
@endsection

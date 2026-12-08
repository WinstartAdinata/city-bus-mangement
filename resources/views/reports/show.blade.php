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
            <a href="{{ route('reports.index') }}"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                ← {{ __('messages.report.back') }}
            </a>
        </x-slot:actions>

        <x-slot:head>
            <th class="w-[16%] px-6 py-4 font-semibold">{{ __('messages.report.book_code') }}</th>
            <th class="w-[32%] px-6 py-4 font-semibold">{{ __('messages.report.passenger') }}</th>
            <th class="w-[14%] px-6 py-4 font-semibold">{{ __('messages.report.type') }}</th>
            <th class="w-[10%] px-6 py-4 font-semibold">{{ __('messages.report.seat') }}</th>
            <th class="w-[28%] px-6 py-4 text-right font-semibold">{{ __('messages.report.price') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($detail['bookings'] as $booking)
                @php $hasSubtotal = $booking->passengers->count() > 1; @endphp

                @foreach ($booking->passengers as $passenger)
                    <tr class="transition hover:bg-gray-50">
                        @if ($loop->first)
                            <td class="px-6 py-4 align-top font-semibold text-gray-800"
                                rowspan="{{ $booking->passengers->count() + ($hasSubtotal ? 1 : 0) }}">
                                {{ $booking->book_code }}
                            </td>
                        @endif
                        <td class="truncate px-6 py-4" title="{{ $passenger->display_name }}">
                            {{ $passenger->display_name }}
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="rounded-full px-3 py-1 text-xs font-medium {{ $passenger->passenger_type->value === 'adult' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ __('messages.report.' . $passenger->passenger_type->value) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $passenger->seat_code }}</td>
                        <td class="px-6 py-4 text-right">
                            Rp {{ number_format($passenger->passenger_price, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach

                @if ($hasSubtotal)
                    <tr class="bg-gray-50 text-xs text-gray-500">
                        <td colspan="3" class="px-6 py-2 text-right">
                            {{-- {{ __('messages.report.subtotal') }} {{ $booking->book_code }} --}}
                        </td>
                        <td class="px-6 py-2 text-right font-semibold text-gray-700">
                            Rp {{ number_format($booking->passengers->sum('passenger_price'), 0, ',', '.') }}
                        </td>
                    </tr>
                @endif
            @endforeach

            <tr class="bg-blue-50 font-semibold text-blue-950">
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

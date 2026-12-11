@extends('layouts.template')

@section('content')
    <x-table :title="$summary['title']" :description="__('messages.report.description')" :empty-message="__('messages.report.empty')" :is-empty="$trips->isEmpty()" :colspan="8">

        <x-slot:actions>
            <a href="{{ route('reports.print', request()->query()) }}" target="_blank" class="btn btn-sm btn-primary">
                ⎙ {{ __('messages.report.print_pdf') }}
            </a>
        </x-slot:actions>

        <x-slot:filters>
            <form method="GET" action="{{ route('reports.index') }}" x-data="{ errors: {} }"
                class="grid grid-cols-1 gap-4 md:grid-cols-3 xl:grid-cols-5">

                <div class="space-y-1.5">
                    <x-form.label for="bus_id">{{ __('messages.report.bus') }}</x-form.label>
                    <select id="bus_id" name="bus_id" class="input">
                        <option value="">{{ __('messages.report.all_buses') }}</option>
                        @foreach ($buses as $bus)
                            <option value="{{ $bus->id }}" @selected(request('bus_id') == $bus->id)>
                                {{ $bus->name }} ({{ $bus->bus_code }})
                            </option>
                        @endforeach
                    </select>
                    <x-form.error name="bus_id" />
                </div>

                <x-form.input name="departure_from" type="date" :label="__('messages.report.departure_from')" :value="request('departure_from')" />
                <x-form.input name="departure_to" type="date" :label="__('messages.report.departure_to')" :value="request('departure_to')" />
                <x-form.input name="arrival_from" type="date" :label="__('messages.report.arrival_from')" :value="request('arrival_from')" />
                <x-form.input name="arrival_to" type="date" :label="__('messages.report.arrival_to')" :value="request('arrival_to')" />

                <div class="flex flex-wrap items-center gap-2 md:col-span-3 xl:col-span-5">
                    <button type="submit" class="btn btn-primary px-5">
                        {{ __('messages.report.filter_button') }}
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary px-5">
                        {{ __('messages.report.reset_button') }}
                    </a>
                    <p class="ml-auto text-sm text-muted">
                        {{ __('messages.report.summary', [
                            'trips' => $summary['totals']['trips'],
                            'tickets' => $summary['totals']['tickets'],
                            'revenue' => number_format($summary['totals']['revenue'], 0, ',', '.'),
                        ]) }}
                    </p>
                </div>

                @foreach ($summary['subtitle'] as $line)
                    <p class="text-help md:col-span-3 xl:col-span-5">{{ $line }}</p>
                @endforeach
            </form>
        </x-slot:filters>

        <x-slot:head>
            <th class="w-[5%]">{{ __('messages.report.number') }}</th>
            <th class="w-[10%]">{{ __('messages.report.trip_code') }}</th>
            <th class="w-[14%]">{{ __('messages.report.book_code') }}</th>
            <th class="w-[17%]">{{ __('messages.report.bus') }}</th>
            <th class="w-[17%]">{{ __('messages.report.route') }}</th>
            <th class="w-[13%]">{{ __('messages.report.passengers') }}</th>
            <th class="w-[8%] text-right">{{ __('messages.report.tickets') }}</th>
            <th class="w-[16%] text-right">{{ __('messages.report.revenue') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($trips as $trip)
                @php $codes = $trip->bookings->pluck('book_code')->implode(', '); @endphp
                <tr class="row-hover">
                    <td class="truncate">{{ $trips->firstItem() + $loop->index }}</td>
                    <td class="truncate">
                        <a href="{{ route('reports.show', $trip->id) }}"
                            class="font-semibold text-primary-ink hover:underline">{{ $trip->trip_code }}</a>
                    </td>
                    <td class="truncate" title="{{ $codes }}">{{ $codes }}</td>
                    <td class="truncate" title="{{ $trip->bus_name }} ({{ $trip->bus_type_name }})">
                        {{ $trip->bus_name }} <span class="text-subtle">({{ $trip->bus_type_name }})</span>
                    </td>
                    <td class="truncate" title="{{ $trip->origin_city_name }} → {{ $trip->destination_city_name }}">
                        {{ $trip->origin_city_name }} → {{ $trip->destination_city_name }}
                    </td>
                    <td class="truncate">
                        {{ $trip->adults_count + $trip->children_count }}
                        <span class="text-xs text-subtle">
                            ({{ $trip->adults_count }} {{ __('messages.report.adult') }},
                            {{ $trip->children_count }} {{ __('messages.report.child') }})
                        </span>
                    </td>
                    <td class="text-right">{{ $trip->tickets_count }}</td>
                    <td class="truncate text-right font-medium text-ink">
                        Rp {{ number_format((int) $trip->revenue, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </x-slot:body>

        <x-slot:pagination>
            {{ $trips->links() }}
        </x-slot:pagination>
    </x-table>
@endsection

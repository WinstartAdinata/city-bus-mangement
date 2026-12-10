@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.trip.title')" :description="__('messages.trip.description')" add-route="trips.create" :add-label="__('messages.trip.add')" :empty-message="__('messages.trip.empty')"
        :is-empty="$trips->isEmpty()" :colspan="8">
        <x-slot:head>
            <th class="w-[5%]">{{ __('messages.trip.number') }}</th>
            <th class="w-[10%]">{{ __('messages.trip.code') }}</th>
            <th class="w-[15%]">{{ __('messages.trip.departure') }}</th>
            <th class="w-[15%]">{{ __('messages.trip.arrival') }}</th>
            <th class="w-[15%]">{{ __('messages.trip.route') }}</th>
            <th class="w-[15%]">{{ __('messages.trip.bus') }}</th>
            <th class="w-[10%]">{{ __('messages.trip.duration') }}</th>
            <th class="w-[15%] text-center">{{ __('messages.trip.action') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($trips as $trip)
                <tr class="row-hover">
                    <td class="truncate">
                        {{ $trips->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate font-medium text-ink">
                        {{ $trip->trip_code }}
                    </td>

                    <td class="truncate" title="{{ $trip->departure_at->format('d M Y H:i') }}">
                        {{ $trip->departure_at->format('d M Y H:i') }}
                    </td>

                    <td class="truncate" title="{{ $trip->arrival_at->format('d M Y H:i') }}">
                        {{ $trip->arrival_at->format('d M Y H:i') }}
                    </td>

                    <td class="truncate font-medium text-ink"
                        title="{{ $trip->origin_city_name }} - {{ $trip->destination_city_name }}">
                        {{ $trip->origin_city_name }} - {{ $trip->destination_city_name }}
                    </td>

                    <td class="truncate" title="{{ $trip->bus_name }}">
                        {{ $trip->bus_name }}
                    </td>

                    <td class="truncate">
                        {{ number_format($trip->duration) }} {{ __('messages.trip.minutes') }}
                    </td>

                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('trips.edit', $trip) }}" class="btn btn-sm btn-warning shrink-0">
                                {{ __('messages.trip.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.trip.delete_title')),
                                    message: @js(__('messages.trip.delete_confirmation')),
                                    confirmColor: 'btn-danger-solid',
                                    formId: 'delete-trip-{{ $trip->id }}'
                                })"
                                class="btn btn-sm btn-danger shrink-0">
                                {{ __('messages.trip.delete') }}
                            </button>

                            <form id="delete-trip-{{ $trip->id }}" action="{{ route('trips.destroy', $trip) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:body>

        <x-slot:pagination>
            {{ $trips->links() }}
        </x-slot:pagination>
    </x-table>
@endsection

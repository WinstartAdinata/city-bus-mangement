@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.trip.title')" :description="__('messages.trip.description')" add-route="trips.create" :add-label="__('messages.trip.add')" :empty-message="__('messages.trip.empty')"
        :is-empty="$trips->isEmpty()" :colspan="8">
        <x-slot:head>
            <th class="w-[5%] px-6 py-4 font-semibold">
                {{ __('messages.trip.number') }}
            </th>

            <th class="w-[10%] px-6 py-4 font-semibold">
                {{ __('messages.trip.code') }}
            </th>

            <th class="w-[15%] px-6 py-4 font-semibold">
                {{ __('messages.trip.departure') }}
            </th>

            <th class="w-[15%] px-6 py-4 font-semibold">
                {{ __('messages.trip.arrival') }}
            </th>

            <th class="w-[15%] px-6 py-4 font-semibold">
                {{ __('messages.trip.route') }}
            </th>

            <th class="w-[15%] px-6 py-4 font-semibold">
                {{ __('messages.trip.bus') }}
            </th>

            <th class="w-[10%] px-6 py-4 font-semibold">
                {{ __('messages.trip.duration') }}
            </th>

            <th class="w-[15%] px-6 py-4 text-center font-semibold">
                {{ __('messages.trip.action') }}
            </th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($trips as $trip)
                <tr class="transition hover:bg-gray-50">
                    <td class="truncate px-6 py-4">
                        {{ $trips->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate px-6 py-4 font-medium text-gray-800">
                        {{ $trip->trip_code }}
                    </td>

                    <td class="truncate px-6 py-4" title="{{ $trip->departure_at->format('d M Y H:i') }}">
                        {{ $trip->departure_at->format('d M Y H:i') }}
                    </td>

                    <td class="truncate px-6 py-4" title="{{ $trip->arrival_at->format('d M Y H:i') }}">
                        {{ $trip->arrival_at->format('d M Y H:i') }}
                    </td>

                    <td class="truncate px-6 py-4 font-medium text-gray-800"
                        title="{{ $trip->origin_city_name }} - {{ $trip->destination_city_name }}">
                        {{ $trip->origin_city_name }} - {{ $trip->destination_city_name }}
                    </td>

                    <td class="truncate px-6 py-4" title="{{ $trip->bus_name }}">
                        {{ $trip->bus_name }}
                    </td>

                    <td class="truncate px-6 py-4">
                        {{ number_format($trip->duration) }} {{ __('messages.trip.minutes') }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('trips.edit', $trip) }}"
                                class="shrink-0 rounded-lg bg-yellow-50 px-3 py-2 text-sm font-medium text-yellow-700 hover:bg-yellow-100">
                                {{ __('messages.trip.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.trip.delete_title')),
                                    message: @js(__('messages.trip.delete_confirmation')),
                                    formId: 'delete-trip-{{ $trip->id }}'
                                })"
                                class="shrink-0 rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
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

@extends('layouts.template')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ __('messages.trip.create_title') }}
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.trip.create_description') }}
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <x-form.layout :action="route('trips.store')" :submit-label="__('messages.trip.create_button')" :cancel-url="route('trips.index')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="departure_at" :label="__('messages.trip.departure')" type="datetime-local" required />

                <x-form.input name="arrival_at" :label="__('messages.trip.arrival')" type="datetime-local" required />

                <x-form.select name="route_id" :label="__('messages.trip.route')" :options="$routes" required />

                <x-form.select name="bus_id" :label="__('messages.trip.bus')" :options="$buses" required />
            </div>
        </x-form.layout>
    </div>
@endsection

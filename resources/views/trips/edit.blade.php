@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.trip.edit_title')" :description="__('messages.trip.edit_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.trip')" :action="route('trips.update', $trip)" method="PUT" :submit-label="__('messages.trip.save_button')" :cancel-url="route('trips.index')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="departure_at" :label="__('messages.trip.departure')" type="datetime-local" :value="$trip->departure_at->format('Y-m-d\TH:i')"
                    :rules="['required' => true]" />

                <x-form.input name="arrival_at" :label="__('messages.trip.arrival')" type="datetime-local" :value="$trip->arrival_at->format('Y-m-d\TH:i')"
                    :rules="['required' => true, 'after' => 'departure_at', 'max_minutes' => 720]" />

                <x-form.select name="route_id" :label="__('messages.trip.route')" :options="$routes" :value="$trip->route_id" :required="true" />

                <x-form.select name="bus_id" :label="__('messages.trip.bus')" :options="$buses" :value="$trip->bus_id" :required="true" />
            </div>
        </x-form.layout>
    </div>
@endsection

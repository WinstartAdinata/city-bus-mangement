@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.trip.create_title')" :description="__('messages.trip.create_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.trip')" :action="route('trips.store')" :submit-label="__('messages.trip.create_button')" :cancel-url="route('trips.index')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="departure_at" :label="__('messages.trip.departure')" type="datetime-local" :rules="['required' => true, 'after_now' => true]" />

                <x-form.input name="arrival_at" :label="__('messages.trip.arrival')" type="datetime-local" :rules="['required' => true, 'after' => 'departure_at', 'max_minutes' => 720]" />

                <x-form.select name="route_id" :label="__('messages.trip.route')" :options="$routes" :required="true" />

                <x-form.select name="bus_id" :label="__('messages.trip.bus')" :options="$buses" :required="true" />
            </div>
        </x-form.layout>
    </div>
@endsection

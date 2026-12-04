@extends('layouts.template')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-950">
            {{ __('messages.route.create_title') }}
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.route.create_description') }}
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <x-form.layout :action="route('routes.store')" :cancel-url="route('routes.index')" :submit-label="__('messages.route.create_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.select name="origin_city_id" :label="__('messages.route.origin')" :options="$cities" required />

                <x-form.select name="destination_city_id" :label="__('messages.route.destination')" :options="$cities" required />

                <x-form.input name="distance_km" :label="__('messages.route.distance')" type="number" placeholder="Enter distance in KM"
                    :rules="[
                        'required' => true,
                        'integer' => true,
                        'min_value' => 1,
                    ]" required />
            </div>
        </x-form.layout>
    </div>
@endsection

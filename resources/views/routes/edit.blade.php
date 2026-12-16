@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.route.edit_title')" :description="__('messages.route.edit_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.route')" :action="route('routes.update', $route)" :cancel-url="route('routes.index')" method="PUT" :submit-label="__('messages.route.save_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.select name="origin_city_id" :label="__('messages.route.origin')" :options="$cities" :value="$route->origin_city_id"
                    :required="true" />

                <x-form.select name="destination_city_id" :label="__('messages.route.destination')" :options="$cities" :value="$route->destination_city_id"
                    :rules="['required' => true, 'different' => 'origin_city_id']" />

                <x-form.input name="distance_km" :label="__('messages.route.distance')" type="number" :placeholder="__('messages.route.distance')" :value="$route->distance_km"
                    :rules="[
                        'required' => true,
                        'integer' => true,
                        'min_value' => 1,
                        'max_value' => 2147483647,
                    ]" />
            </div>
        </x-form.layout>
    </div>
@endsection

@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.route.create_title')" :description="__('messages.route.create_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.route')" :action="route('routes.store')" :cancel-url="route('routes.index')" :submit-label="__('messages.route.create_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.select name="origin_city_id" :label="__('messages.route.origin')" :options="$cities" :required="true" />

                <x-form.select name="destination_city_id" :label="__('messages.route.destination')" :options="$cities" :rules="['required' => true, 'different' => 'origin_city_id']" />

                <x-form.input name="distance_km" :label="__('messages.route.distance')" type="number" :placeholder="__('messages.route.distance')" :rules="[
                    'required' => true,
                    'integer' => true,
                    'min_value' => 1,
                    'max_value' => 2147483647,
                ]" />
            </div>
        </x-form.layout>
    </div>
@endsection

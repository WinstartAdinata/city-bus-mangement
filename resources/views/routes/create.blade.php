
@extends('layouts.template')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-blue-950">
                {{ __('messages.route.create_title') }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                {{ __('messages.route.create_description') }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <form action="{{ route('routes.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-form.select
                    name="origin_city_id"
                    :label="__('messages.route.origin')"
                    :options="$cities"
                    :required="true"
                />

                <x-form.select
                    name="destination_city_id"
                    :label="__('messages.route.destination')"
                    :options="$cities"
                    :required="true"
                />

                <x-form.input
                    name="distance_km"
                    :label="__('messages.route.distance')"
                    type="number"
                    placeholder="Enter distance in KM"
                    :rules="[
                        'required' => true,
                        'integer' => true,
                        'min_value' => 1
                    ]"
                    :required="true"
                />

                <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="{{ route('routes.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        {{ __('messages.menu.cancel') }}
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-900">
                        {{ __('messages.route.create_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

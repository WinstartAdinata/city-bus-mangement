@extends('layouts.template')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-950">
            {{ __('messages.fleet.create_title') }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.fleet.create_description') }}
        </p>
    </div>

    <div x-data="{
        step: 1,
        form: {
            name: '',
            brand: '',
            plate_number: '',
            color: '',
            bus_type_id: '',
        },
    }" class="rounded-xl bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center gap-3">
            <div class="flex items-center gap-2">
                <span
                    class="flex size-8 items-center justify-center rounded-full bg-blue-950 text-sm font-semibold text-white">1</span>
                <span class="text-sm font-semibold text-blue-950">Basic Information</span>
            </div>

            <div class="h-px flex-1 bg-gray-200"></div>

            <div class="flex items-center gap-2">
                <span
                    class="flex size-8 items-center justify-center rounded-full bg-gray-200 text-sm font-semibold text-gray-500">2</span>
                <span class="text-sm text-gray-400">Seat Layout</span>
            </div>
        </div>

        <form method="POST" action="{{ route('fleets.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <x-form.label for="name" :value="__('messages.fleet.bus_name')" />
                    <x-form.input id="name" name="name" type="text" maxlength="25" required x-model="form.name"
                        data-rules="required|max:25" />
                    <x-form.error field="name" />
                </div>

                <div>
                    <x-form.label for="brand" :value="__('messages.fleet.brand')" />
                    <x-form.input id="brand" name="brand" type="text" maxlength="25" required x-model="form.brand"
                        data-rules="required|max:25" />
                    <x-form.error field="brand" />
                </div>

                <div>
                    <x-form.label for="plate_number" :value="__('messages.fleet.plate_number')" />
                    <x-form.input id="plate_number" name="plate_number" type="text" required x-model="form.plate_number"
                        data-rules="required" />
                    <x-form.error field="plate_number" />
                </div>

                <div>
                    <x-form.label for="color" :value="__('messages.fleet.color')" />
                    <x-form.input id="color" name="color" type="text" maxlength="25" required x-model="form.color"
                        data-rules="required|max:25" />
                    <x-form.error field="color" />
                </div>

                <div>
                    <x-form.label for="bus_type_id" :value="__('messages.fleet.bus_type')" />
                    <x-form.select id="bus_type_id" name="bus_type_id" :options="$busTypes" required x-model="form.bus_type_id"
                        data-rules="required" />
                    <x-form.error field="bus_type_id" />
                </div>
            </div>

            <div class="mt-8 flex justify-between border-t border-gray-200 pt-5">
                <a href="{{ route('fleets.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    {{ __('messages.common.back') }}
                </a>

                <button type="button" @click="$dispatch('validate-form')"
                    class="rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-900">
                    Next
                </button>
            </div>
        </form>
    </div>
@endsection

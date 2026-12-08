@extends('layouts.template')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                {{ __('messages.fleet.create_title') }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                {{ __('messages.fleet.create_description') }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <form action="{{ route('fleets.store') }}" method="POST" novalidate x-data="{
                ...formValidation(@js(__('messages.validation'))),
                step: 1,

                get selectedBusTypeOption() {
                    return this.$el.querySelector('[name=bus_type_id]')
                        ?.selectedOptions[0];
                },

                get hasSelectedBusType() {
                    return !!this.selectedBusTypeOption?.value;
                }
            }"
                @submit="if (step === 1) { $event.preventDefault(); if (validateForm($refs.basicInformation)) step = 2; }"
                class="space-y-6">
                @csrf

                {{-- Step Indicator --}}
                <div class="flex items-center gap-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-semibold"
                        :class="step === 1 ?
                            'bg-blue-950 text-white' :
                            'bg-blue-100 text-blue-950'">
                        1
                    </div>

                    <div class="h-px flex-1 bg-gray-200"></div>

                    <div class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-semibold"
                        :class="step === 2 ?
                            'bg-blue-950 text-white' :
                            'bg-gray-100 text-gray-500'">
                        2
                    </div>
                </div>

                {{-- Step 1: Basic Information --}}
                <div x-show="step === 1" x-ref="basicInformation" class="space-y-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ __('messages.fleet.basic_information') }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Enter the basic information of the bus.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <x-form.input name="name" :label="__('messages.fleet.name')" :rules="['required' => true, 'max' => 25]" :required="true" :value="old('name')"
                            maxlength="25" />

                        <x-form.input name="brand" :label="__('messages.fleet.brand')" :rules="['required' => true, 'max' => 25]" :required="true" :value="old('brand')"
                            maxlength="25" />

                        <x-form.input name="plate_number" :label="__('messages.fleet.plate_number')" :rules="['required' => true]" :required="true"
                            :value="old('plate_number')" />

                        <x-form.input name="color" :label="__('messages.fleet.color')" :rules="['required' => true, 'max' => 25]" :required="true"
                            :value="old('color')" maxlength="25" />

                        <div>
                            <x-form.label for="bus_type_id" required>
                                {{ __('messages.fleet.type') }}
                            </x-form.label>

                            <select id="bus_type_id" name="bus_type_id" data-rules='{"required":true}'
                                @change="$dispatch('bus-type-changed')"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-950 focus:outline-none focus:ring-1 focus:ring-blue-950">
                                <option value="">
                                    {{ __('messages.fleet.select_type') }}
                                </option>

                                @foreach ($busTypes as $busType)
                                    <option value="{{ $busType->id }}" data-lower-capacity="{{ $busType->max_seat_lower }}"
                                        data-upper-capacity="{{ $busType->max_seat_upper }}" @selected(old('bus_type_id') == $busType->id)>
                                        {{ $busType->name }}
                                    </option>
                                @endforeach
                            </select>

                            <x-form.error name="bus_type_id" />
                        </div>
                    </div>

                    {{-- Selected Bus Type Capacity --}}
                    <div class="rounded-lg bg-blue-50 p-4">
                        <template x-if="hasSelectedBusType">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <p class="text-sm text-gray-500">
                                        Lower Deck Capacity
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-900"
                                        x-text="selectedBusTypeOption.dataset.lowerCapacity + ' seats'"></p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500">
                                        Upper Deck Capacity
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-900"
                                        x-text="Number(selectedBusTypeOption.dataset.upperCapacity) > 0
                                            ? selectedBusTypeOption.dataset.upperCapacity + ' seats'
                                            : 'Not available'">
                                    </p>
                                </div>
                            </div>
                        </template>

                        <template x-if="!hasSelectedBusType">
                            <p class="text-sm text-gray-500">
                                Select a bus type to see its seat capacity.
                            </p>
                        </template>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">
                        <a href="{{ route('fleets.index') }}"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            {{ __('messages.menu.cancel') }}
                        </a>

                        <button type="button" @click="if (validateForm($refs.basicInformation)) step = 2"
                            class="rounded-lg bg-blue-950 px-5 py-2 text-sm font-medium text-white hover:bg-blue-900">
                            {{ __('messages.fleet.next') }}
                        </button>
                    </div>
                </div>

                {{-- Step 2: Seat Layout --}}
                <div x-show="step === 2" x-cloak class="space-y-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ __('messages.fleet.seat_layout') }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Configure the seats for each available deck.
                        </p>
                    </div>

                    <x-seat-layout :seat-classes="$seatClasses" />

                    <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">
                        <button type="button" @click="step = 1"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            {{ __('messages.fleet.back') }}
                        </button>

                        <button type="submit"
                            class="rounded-lg bg-blue-950 px-5 py-2 text-sm font-medium text-white hover:bg-blue-900">
                            {{ __('messages.fleet.save') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

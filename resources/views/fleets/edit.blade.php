@extends('layouts.template')

@section('content')
    @php
        $hasSeatErrors = collect(array_keys($errors->getBag('default')->getMessages()))->contains(
            fn($key) => str_starts_with($key, 'seats'),
        );
    @endphp

    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                {{ __('messages.fleet.edit_title') }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                {{ __('messages.fleet.edit_description') }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <x-form.layout :action="route('fleets.update', $fleet)" method="PUT" :cancel-url="route('fleets.index')" :submit-label="__('messages.fleet.update_button')"
                @seat-layout-validation.window="
                    seatLayoutValid = $event.detail.valid;
                    seatLayoutError = $event.detail.message;
                "
                @submit="
                    showValidationErrors = true;

                    const basicInformationValid = validateForm(
                        $el.querySelector('[data-basic-information]')
                    );

                    $dispatch('validate-seat-layout');

                    if (!basicInformationValid || !seatLayoutValid) {
                        $event.preventDefault();
                    }
                ">
                <div x-data="{
                    showValidationErrors: false,
                    seatLayoutValid: false,
                    seatLayoutError: '',

                    selectedBusTypeId: @js(old('bus_type_id', $fleet->bus_type_id)),
                    busTypesData: @js($busTypes),

                    get selectedBusType() {
                        return this.busTypesData.find(
                            busType => busType.id == this.selectedBusTypeId
                        );
                    },

                    get lowerCapacity() {
                        return this.selectedBusType?.max_seat_lower ?? '';
                    },

                    get upperCapacity() {
                        return this.selectedBusType?.max_seat_upper ?? 0;
                    },

                    get hasSelectedBusType() {
                        return this.selectedBusTypeId !== '';
                    },

                    init() {
                        this.$nextTick(() => {
                            this.dispatchBusTypeChanged();
                        });
                    },

                    dispatchBusTypeChanged() {
                        this.$dispatch('bus-type-changed', {
                            lowerCapacity: Number(this.lowerCapacity || 0),
                            upperCapacity: Number(this.upperCapacity || 0),
                        });
                    },

                    handleBusTypeChange(event) {
                        if (event.target.name !== 'bus_type_id') return;

                        this.selectedBusTypeId = event.target.value;
                        this.dispatchBusTypeChanged();
                    },
                }" @change="handleBusTypeChange($event)" class="space-y-8">
                    {{-- Basic Information --}}
                    <section data-basic-information class="space-y-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                {{ __('messages.fleet.basic_information') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ __('messages.fleet.edit_basic_information_description') }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <x-form.input name="name" :label="__('messages.fleet.name')" :value="$fleet->name" :placeholder="__('messages.fleet.name_placeholder')"
                                :rules="['required' => true, 'max' => 25]" required />

                            <x-form.select name="brand" :label="__('messages.fleet.brand')" :options="$brands" :value="$fleet->brand"
                                :rules="['required' => true]" required />

                            <x-form.input name="plate_number" :label="__('messages.fleet.plate_number')" :value="$fleet->plate_number" :placeholder="__('messages.fleet.plate_number_placeholder')"
                                :rules="['required' => true, 'max' => 25]" required />

                            <x-form.select name="color" :label="__('messages.fleet.color')" :options="$colors" :value="$fleet->color"
                                :rules="['required' => true]" required />

                            <x-form.select name="bus_type_id" :label="__('messages.fleet.type')" :options="$busTypes" :value="$fleet->bus_type_id"
                                :rules="['required' => true]" lower-capacity-field="max_seat_lower"
                                upper-capacity-field="max_seat_upper" required />

                            <div x-show="hasSelectedBusType" x-cloak class="grid grid-cols-2 gap-4">
                                <x-form.input name="lower_capacity" :label="__('messages.fleet.lower_capacity')" disabled ::value="lowerCapacity ? lowerCapacity + ' ' + @js(__('messages.fleet.seats')) : ''" />

                                <x-form.input name="upper_capacity" :label="__('messages.fleet.upper_capacity')" disabled ::value="Number(upperCapacity) > 0 ? upperCapacity + ' ' + @js(__('messages.fleet.seats')) :
                                    @js(__('messages.fleet.not_available'))" />
                            </div>
                        </div>
                    </section>

                    {{-- Seat Layout --}}
                    <section x-show="hasSelectedBusType || @js($hasSeatErrors)" x-cloak
                        class="space-y-6 border-t border-gray-100 pt-6">
                        <x-seat-layout :seat-classes="$seatClasses" :initial-seats="$initialSeats" />

                        <p x-show="showValidationErrors && seatLayoutError" x-cloak x-text="seatLayoutError"
                            class="text-sm text-red-600"></p>

                        {{-- Laravel Seat Layout Errors --}}
                        @foreach ($errors->getBag('default')->getMessages() as $field => $messages)
                            @if (str_starts_with($field, 'seats'))
                                @foreach ($messages as $message)
                                    <p class="text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @endforeach
                            @endif
                        @endforeach
                    </section>
                </div>
            </x-form.layout>
        </div>
    </div>
@endsection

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

                    lowerCapacity: '',
                    upperCapacity: 0,

                    get selectedBusType() {
                        return this.busTypesData.find(
                            busType => String(busType.id) === String(this.selectedBusTypeId)
                        );
                    },

                    get hasSelectedBusType() {
                        return this.selectedBusTypeId !== '';
                    },

                    init() {
                        this.updateCapacity();

                        this.$nextTick(() => {
                            this.dispatchBusTypeChanged();
                        });
                    },

                    updateCapacity() {
                        const busType = this.selectedBusType;

                        this.lowerCapacity = busType?.max_seat_lower ?? '';
                        this.upperCapacity = busType?.max_seat_upper ?? 0;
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
                        this.updateCapacity();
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
                                option-value="name" :rules="['required' => true]" required />

                            <x-form.input name="plate_number" :label="__('messages.fleet.plate_number')" :value="$fleet->plate_number" :placeholder="__('messages.fleet.plate_number_placeholder')"
                                :rules="['required' => true, 'max' => 25]" required />

                            <x-form.select name="color" :label="__('messages.fleet.color')" :options="$colors" :value="$fleet->color"
                                option-value="name" :rules="['required' => true]" required />

                            <x-form.select name="bus_type_id" :label="__('messages.fleet.type')" :options="$busTypes" :value="$fleet->bus_type_id"
                                :rules="['required' => true]" lower-capacity-field="max_seat_lower"
                                upper-capacity-field="max_seat_upper" required />

                            <div x-show="hasSelectedBusType" x-cloak class="grid grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <x-form.label for="lower_capacity">
                                        {{ __('messages.fleet.lower_capacity') }}
                                    </x-form.label>

                                    <div
                                        class="w-full rounded-lg border border-gray-200 bg-gray-100 px-3 py-2.5 text-sm text-gray-500">
                                        <span
                                            x-text="lowerCapacity ? lowerCapacity + ' ' + @js(__('messages.fleet.seats')) : ''"></span>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <x-form.label for="upper_capacity">
                                        {{ __('messages.fleet.upper_capacity') }}
                                    </x-form.label>

                                    <div
                                        class="w-full rounded-lg border border-gray-200 bg-gray-100 px-3 py-2.5 text-sm text-gray-500">
                                        <span
                                            x-text="Number(upperCapacity) > 0
                ? upperCapacity + ' ' + @js(__('messages.fleet.seats'))
                : @js(__('messages.fleet.not_available'))">
                                        </span>
                                    </div>
                                </div>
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

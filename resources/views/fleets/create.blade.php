@extends('layouts.template')

@section('content')
    @php
        $hasSeatErrors = collect(array_keys($errors->getBag('default')->getMessages()))->contains(
            fn($key) => str_starts_with($key, 'seats'),
        );
    @endphp

    <div class="space-y-6">
        <x-page-header :title="__('messages.fleet.create_title')" :description="__('messages.fleet.create_description')" />

        <div class="card p-6">
            <x-form.layout :confirm-entity="__('messages.confirm.entities.fleet')" :confirm-message="__('messages.confirm.fleet_create_message')" :action="route('fleets.store')" :cancel-url="route('fleets.index')" :submit-label="__('messages.fleet.create_button')">
                <div x-data="{
                    showValidationErrors: false,
                    seatLayoutValid: false,
                    seatLayoutError: '',
                    seatsLabel: @js(__('messages.fleet.seats')),
                    notAvailableLabel: @js(__('messages.fleet.not_available')),

                    selectedBusTypeId: @js(old('bus_type_id', '')),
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
                }" @change="handleBusTypeChange($event)"
                    @seat-layout-validation.window="
                        seatLayoutValid = $event.detail.valid;
                        seatLayoutError = $event.detail.message;
                    "
                    @form-validate.window="
                        showValidationErrors = true;
                        $dispatch('validate-seat-layout');
                        if (!seatLayoutValid) $event.detail.valid = false;
                    "
                    class="space-y-8">
                    {{-- Basic Information --}}
                    <section class="space-y-6">
                        <div>
                            <h2 class="section-title">
                                {{ __('messages.fleet.basic_information') }}
                            </h2>

                            <p class="mt-1 text-sm text-muted">
                                {{ __('messages.fleet.basic_information_description') }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <x-form.input name="name" :label="__('messages.fleet.name')" :placeholder="__('messages.fleet.name_placeholder')" :rules="['required' => true, 'max' => 25]" />

                            <x-form.select name="brand" :label="__('messages.fleet.brand')" :options="$brands" :required="true" />

                            <x-form.input name="plate_number" :label="__('messages.fleet.plate_number')" :placeholder="__('messages.fleet.plate_number_placeholder')" :rules="[
                                'required' => true,
                                'plate_number' => \App\Services\Utilities\PlateNumber::AREA_CODES,
                                'max' => 11,
                            ]"
                                class="uppercase placeholder:normal-case" />

                            <x-form.select name="color" :label="__('messages.fleet.color')" :options="$colors" :required="true" />

                            <x-form.select name="bus_type_id" :label="__('messages.fleet.type')" :options="$busTypes" :required="true"
                                lower-capacity-field="max_seat_lower" upper-capacity-field="max_seat_upper" />

                            <div x-show="hasSelectedBusType" x-cloak class="grid grid-cols-2 gap-4">
                                <x-form.input name="lower_capacity" :label="__('messages.fleet.lower_capacity')" disabled ::value="lowerCapacity ? lowerCapacity + ' ' + seatsLabel : ''" />

                                <x-form.input name="upper_capacity" :label="__('messages.fleet.upper_capacity')" disabled ::value="Number(upperCapacity) > 0 ? upperCapacity + ' ' + seatsLabel : notAvailableLabel" />
                            </div>
                        </div>
                    </section>

                    {{-- Seat Layout --}}
                    <section x-show="hasSelectedBusType || @js($hasSeatErrors)" x-cloak
                        class="space-y-6 border-t border-line-soft pt-6">
                        <x-seat-layout :seat-classes="$seatClasses" />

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

@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.booking.add_title')" :description="__('messages.booking.add_description')" />

    <div class="card p-6">
        <x-form.layout :action="route('bookings.store')" :cancel-url="route('bookings.index')" :submit-label="__('messages.booking.add_button')">
            <x-booking-form :trips="$trips" :payment-methods="$paymentMethods" :genders="$genders"
                :initial-passengers="$initialPassengers" />
        </x-form.layout>
    </div>
@endsection

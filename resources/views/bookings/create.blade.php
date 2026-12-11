@extends('layouts.template')
@section('content')
    <div class="mb-6"><h1 class="page-title">{{ __('messages.booking.add_title') }}</h1><p class="mt-1 text-sm text-muted">{{ __('messages.booking.add_description') }}</p></div>
    <div class="card p-6"><x-form.layout :action="route('bookings.store')" :cancel-url="route('bookings.index')" :submit-label="__('messages.booking.add_button')"  :validation="false">
        <x-booking-form :trips="$trips" :payment-methods="$paymentMethods" :genders="$genders" :initial-passengers="$initialPassengers" :booking="$booking ?? null" />
    </x-form.layout></div>
@endsection

@extends('layouts.template')
@section('content')
    <div class="mb-6"><h1 class="page-title">{{ __('messages.booking.edit_title') }}</h1><p class="mt-1 text-sm text-muted">{{ __('messages.booking.edit_description') }} · {{ $booking->book_code }}</p></div>
    <div class="card p-6"><x-form.layout :action="route('bookings.update', $booking)" method="PUT" :cancel-url="route('bookings.index')" :submit-label="__('messages.booking.save_button')"  :validation="false">
        <x-booking-form :trips="$trips" :payment-methods="$paymentMethods" :genders="$genders" :initial-passengers="$initialPassengers" :booking-statuses="$bookingStatuses" :booking="$booking ?? null" />
    </x-form.layout></div>
@endsection

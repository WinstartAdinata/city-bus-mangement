@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.booking.edit_title')" :description="__('messages.booking.edit_description') . ' · ' . $booking->book_code" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.booking')" :confirm-message="__('messages.confirm.booking_update_message')" :action="route('bookings.update', $booking)" method="PUT" :cancel-url="route('bookings.index')"
            :submit-label="__('messages.booking.save_button')">
            <x-booking-form :trips="$trips" :payment-methods="$paymentMethods" :genders="$genders" :initial-passengers="$initialPassengers" :booking-statuses="$bookingStatuses"
                :booking="$booking" />
        </x-form.layout>
    </div>
@endsection

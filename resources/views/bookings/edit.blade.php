@extends('layouts.template')

@section('content')
    @php
        $locked = $booking->status === \App\Enums\BookingStatus::Paid;
    @endphp

    <x-page-header class="mb-6" :title="__($locked ? 'messages.booking.view_title' : 'messages.booking.edit_title')" :description="__($locked ? 'messages.booking.view_description' : 'messages.booking.edit_description') .
        ' · ' .
        $booking->book_code" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.booking')" :confirm-message="__('messages.confirm.booking_update_message')" :action="route('bookings.update', $booking)" method="PUT" :cancel-url="route('bookings.index')"
            :cancel-label="$locked ? __('messages.booking.back') : null" :submit-label="__('messages.booking.save_button')" :submit-disabled="$locked">
            <x-booking-form :trips="$trips" :payment-methods="$paymentMethods" :genders="$genders" :initial-passengers="$initialPassengers" :booking-statuses="$bookingStatuses"
                :booking="$booking" :locked="$locked" />
        </x-form.layout>
    </div>
@endsection

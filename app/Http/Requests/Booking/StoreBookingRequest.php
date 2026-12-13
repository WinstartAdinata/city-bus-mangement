<?php

namespace App\Http\Requests\Booking;

use App\Enums\Gender;
use App\Http\Requests\BaseRequest;
use App\Models\Trip;
use App\Services\Utilities\PriceCalculator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'trip_id' => ['required', 'integer', Rule::exists('trips', 'id')],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')],
            'passengers' => ['required', 'array', 'min:1'],
            'passengers.*.firstname' => ['required', 'string', 'max:100'],
            'passengers.*.lastname' => ['required', 'string', 'max:100'],
            'passengers.*.birth_date' => ['required', 'date', 'before:today'],
            'passengers.*.phone' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:7', 'max:16'],
            'passengers.*.id_number' => ['required', 'string', 'max:50'],
            'passengers.*.gender' => ['required', Rule::in(Gender::values())],
            'passengers.*.seat_id' => ['required', 'integer', 'distinct', Rule::exists('seats', 'id')],
        ];
    }

    public function attributes(): array
    {
        return [
            'trip_id' => __('messages.booking.trip'),
            'payment_method_id' => __('messages.booking.payment_method'),
            'status' => __('messages.booking.status'),
            'passengers' => __('messages.booking.passengers'),
            'passengers.*.firstname' => __('messages.booking.firstname'),
            'passengers.*.lastname' => __('messages.booking.lastname'),
            'passengers.*.birth_date' => __('messages.booking.birth_date'),
            'passengers.*.phone' => __('messages.booking.phone'),
            'passengers.*.id_number' => __('messages.booking.id_number'),
            'passengers.*.gender' => __('messages.booking.gender'),
            'passengers.*.seat_id' => __('messages.booking.seat'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            // Hanya jalan bila format dasar valid, agar Carbon::parse tidak error.
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $trip = Trip::find($this->input('trip_id'));

            if (!$trip) {
                return;
            }

            $types = collect($this->input('passengers'))->map(
                fn($passenger) => PriceCalculator::passengerType(
                    Carbon::parse($passenger['birth_date']),
                    $trip->departure_at
                )
            );

            if ($types->contains('child') && !$types->contains('adult')) {
                $validator->errors()->add('passengers', __('messages.booking.child_requires_adult'));
            }
        });
    }
}

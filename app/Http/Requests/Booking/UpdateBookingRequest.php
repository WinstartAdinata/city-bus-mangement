<?php

namespace App\Http\Requests\Booking;

use App\Enums\BookingStatus;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends StoreBookingRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'status' => ['required', Rule::in(BookingStatus::values())],
        ];
    }
}

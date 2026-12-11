<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Trip;
use Illuminate\Validation\Validator;
use Illuminate\Support\Carbon;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $trip = Trip::find($this->input('trip_id'));
            $passengers = $this->input('passengers', []);

            if (!$trip || !is_array($passengers)) {
                return;
            }

            $hasAdult = collect($passengers)->contains(function ($passenger) use ($trip) {
                if (empty($passenger['birth_date'])) return false;
                return Carbon::parse($passenger['birth_date'])->diffInYears($trip->departure_at) >= 17;
            });

            $hasChild = collect($passengers)->contains(function ($passenger) use ($trip) {
                if (empty($passenger['birth_date'])) return false;
                return Carbon::parse($passenger['birth_date'])->diffInYears($trip->departure_at) < 17;
            });

            if ($hasChild && !$hasAdult) {
                $validator->errors()->add('passengers', __('messages.booking.child_requires_adult'));
            }
        });
    }

    public function rules(): array
    {
        return [
            'trip_id' => ['required', 'integer', Rule::exists('trips', 'id')],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')],
            'status' => [$this->isMethod('put') || $this->isMethod('patch') ? 'required' : 'sometimes', Rule::in(['pending', 'paid', 'cancelled'])],
            'passengers' => ['required', 'array', 'min:1'],
            'passengers.*.firstname' => ['required', 'string', 'max:100'],
            'passengers.*.lastname' => ['required', 'string', 'max:100'],
            'passengers.*.birth_date' => ['required', 'date', 'before:today'],
            'passengers.*.phone' => ['nullable', 'string', 'max:25'],
            'passengers.*.id_number' => ['required', 'string', 'max:50'],
            'passengers.*.gender' => ['required', Rule::in(['male', 'female'])],
            'passengers.*.seat_id' => ['required', 'integer', 'distinct', Rule::exists('seats', 'id')],
        ];
    }
}

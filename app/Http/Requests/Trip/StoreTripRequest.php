<?php

namespace App\Http\Requests\Trip;

use App\Http\Requests\BaseRequest;
use Closure;

class StoreTripRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'departure_at' => ['required', 'date', 'after:now'],
            'arrival_at' => ['required', 'date', 'after:departure_at', $this->maxDuration()],
            'route_id' => ['required', 'integer', 'exists:routes,id'],
            'bus_id' => ['required', 'integer', 'exists:buses,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'departure_at' => __('messages.trip.departure'),
            'arrival_at' => __('messages.trip.arrival'),
            'route_id' => __('messages.trip.route'),
            'bus_id' => __('messages.trip.bus'),
        ];
    }

    private function maxDuration(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $departure = strtotime((string) $this->input('departure_at'));
            $arrival = strtotime((string) $value);

            if ($departure && $arrival && ($arrival - $departure) / 60 > 720) {
                $fail(__('messages.validation.max_duration'));
            }
        };
    }
}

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

    /** Kolom duration bertipe smallint (maks. 32767 menit). */
    private function maxDuration(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $departure = strtotime((string) $this->input('departure_at'));

            if ($departure && (strtotime((string) $value) - $departure) / 60 > 32767) {
                $fail(__('messages.validation.max_duration'));
            }
        };
    }
}

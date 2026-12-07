<?php

namespace App\Http\Requests\Trip;

use App\Http\Requests\BaseRequest;


class StoreTripRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'departure_at' => ['required', 'date', 'after:now'],
            'arrival_at' => ['required', 'date', 'after:departure_at'],
            'route_id' => ['required', 'integer', 'exists:routes,id'],
            'bus_id' => ['required', 'integer', 'exists:buses,id'],
        ];
    }
}

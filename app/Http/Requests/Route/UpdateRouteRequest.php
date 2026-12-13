<?php

namespace App\Http\Requests\Route;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateRouteRequest extends BaseRequest
{
    public function rules(): array
    {
        $route = $this->route('route');

        return [
            'origin_city_id' => [
                'required',
                'integer',
                'exists:cities,id',
            ],
            'destination_city_id' => [
                'required',
                'integer',
                'different:origin_city_id',
                'exists:cities,id',
                Rule::unique('routes', 'destination_city_id')
                    ->where('origin_city_id', $this->input('origin_city_id'))
                    ->ignore($route->id),
            ],
            'distance_km' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'origin_city_id' => __('messages.route.origin'),
            'destination_city_id' => __('messages.route.destination'),
            'distance_km' => __('messages.route.distance'),
        ];
    }
}

<?php

namespace App\Http\Requests\Fleet;

use App\Enums\BusBrand;
use App\Enums\BusColor;
use App\Enums\SeatDeck;
use App\Http\Requests\BaseRequest;
use App\Rules\IndonesianPlateNumber;
use App\Services\Utilities\PlateNumber;
use Illuminate\Validation\Rule;

class UpdateFleetRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('plate_number'))) {
            $this->merge(['plate_number' => PlateNumber::normalize($this->input('plate_number'))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:25'],
            'brand' => ['required', Rule::in(BusBrand::values())],
            'color' => ['required', Rule::in(BusColor::values())],
            'plate_number' => [
                'required',
                'string',
                'max:11',
                new IndonesianPlateNumber,
                Rule::unique('buses', 'plate_number')->ignore($this->route('fleet')),
            ],
            'bus_type_id' => ['required', 'integer', Rule::exists('bus_types', 'id')],

            'seats' => ['required', 'array', 'min:1'],
            'seats.*.id' => ['nullable', 'integer', 'distinct'],
            'seats.*.seat_code' => ['required', 'string', 'max:25', 'distinct'],
            'seats.*.row_number' => ['required', 'integer', 'min:1', 'max:' . config('cbm.seat_grid.max_rows')],
            'seats.*.column_number' => ['required', 'integer', 'min:1', 'max:' . config('cbm.seat_grid.max_columns')],
            'seats.*.deck' => ['required', Rule::in(SeatDeck::values())],
            'seats.*.seat_class_id' => ['required', 'integer', Rule::exists('seat_classes', 'id')],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('messages.fleet.name'),
            'brand' => __('messages.fleet.brand'),
            'color' => __('messages.fleet.color'),
            'plate_number' => __('messages.fleet.plate_number'),
            'bus_type_id' => __('messages.fleet.type'),
            'seats' => __('messages.fleet.seat_layout'),
        ];
    }
}

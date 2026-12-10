<?php

namespace App\Http\Requests\Fleet;

use App\Enums\BusBrand;
use App\Enums\BusColor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFleetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:25'],
            'brand' => ['required', Rule::enum(BusBrand::class)],
            'color' => ['required', Rule::enum(BusColor::class)],
            'plate_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('buses', 'plate_number'),
            ],
            'bus_type_id' => [
                'required',
                'integer',
                Rule::exists('bus_types', 'id'),
            ],

            'seats' => ['required', 'array', 'min:1'],
            'seats.*.seat_code' => [
                'required',
                'string',
                'max:25',
                'distinct',
            ],
            'seats.*.row_number' => ['required', 'integer', 'min:1'],
            'seats.*.column_number' => ['required', 'integer', 'min:1'],
            'seats.*.deck' => [
                'required',
                Rule::in(['lower', 'upper']),
            ],
            'seats.*.seat_class_id' => [
                'required',
                'integer',
                Rule::exists('seat_classes', 'id'),
            ],
        ];
    }
}

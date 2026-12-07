<?php

namespace App\Http\Requests\Fleet;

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
            'brand' => ['required', 'string', 'max:25'],
            'plate_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('buses', 'plate_number'),
            ],
            'color' => ['required', 'string', 'max:25'],
            'bus_type_id' => ['required', 'integer', 'exists:bus_types,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('messages.validation.required'),
            'brand.required' => __('messages.validation.required'),
            'plate_number.required' => __('messages.validation.required'),
            'plate_number.unique' => __('messages.validation.unique'),
            'color.required' => __('messages.validation.required'),
            'bus_type_id.required' => __('messages.validation.required'),
            'bus_type_id.exists' => __('messages.validation.exists'),
        ];
    }
}

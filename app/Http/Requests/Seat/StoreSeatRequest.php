<?php

namespace App\Http\Requests\Seat;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSeatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('seat_classes', 'name'),
            ],
            'price' => [
                'required',
                'integer',
                'min:0',
            ],
            'child_discount_percent' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
        ];
    }
}

<?php

namespace App\Http\Requests\Seat;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $seatClass = $this->route('seat');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('seat_classes', 'name')->ignore($seatClass),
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

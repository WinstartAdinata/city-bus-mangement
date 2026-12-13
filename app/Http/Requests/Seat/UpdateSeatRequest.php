<?php

namespace App\Http\Requests\Seat;

use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;

class UpdateSeatRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:25',
                Rule::unique('seat_classes', 'name')->ignore($this->route('seat')),
            ],
            'price' => [
                'required',
                'integer',
                'min:0',
                'max:2147483647',
            ],
            'child_discount_percent' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('messages.seat.name'),
            'price' => __('messages.seat.price'),
            'child_discount_percent' => __('messages.seat.child_discount'),
        ];
    }
}

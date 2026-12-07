<?php

namespace App\Http\Requests\Route;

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
                Rule::unique('seats', 'name')->ignore($this->route('seat')),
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

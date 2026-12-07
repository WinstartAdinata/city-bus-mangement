<?php

namespace App\Http\Requests\Route;

use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;

class StoreSeatRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:25',
                Rule::unique('seats', 'name'),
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

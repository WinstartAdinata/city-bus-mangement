<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'required' => __('messages.validation.required'),
            'string' => __('messages.validation.string'),
            'email' => __('messages.validation.email'),
            'min' => __('messages.validation.min'),
            'max' => __('messages.validation.max'),
            'numeric' => __('messages.validation.numeric'),
            'integer' => __('messages.validation.integer'),
            'unique' => __('messages.validation.unique'),
            'confirmed' => __('messages.validation.confirmed'),
            'phone.regex' => __('messages.validation.phone_format'),
            'alpha_dash' => __('messages.validation.alpha_dash'),
            'different' => __('messages.validation.different_2'),
        ];
    }
}

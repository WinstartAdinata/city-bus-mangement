<?php

namespace App\Http\Requests\Password;

use App\Http\Requests\BaseRequest;

class UpdatePasswordRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'old_password' => [
                'required',
                'current_password',
            ],
            'new_password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'different:old_password',
            ],
            'new_password_confirmation' => [
                'required',
                'same:new_password',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'old_password' => __('messages.password.old_password'),
            'new_password' => __('messages.password.new_password'),
            'new_password_confirmation' => __('messages.password.confirm_new_password'),
        ];
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'current_password' => __('messages.validation.current_password'),
            'different' => __('messages.validation.different_password'),
            'same' => __('messages.validation.same'),
        ]);
    }
}

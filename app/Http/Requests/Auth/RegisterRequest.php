<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;


class RegisterRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:25'],
            'lastname' => ['required', 'string', 'max:25'],
            'username' => ['required', 'string', 'alpha_dash', 'max:25', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:7', 'max:16'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'firstname' => __('messages.auth.first_name'),
            'lastname' => __('messages.auth.last_name'),
            'username' => __('messages.auth.username'),
            'email' => __('messages.auth.email'),
            'phone' => __('messages.auth.phone'),
            'address' => __('messages.auth.address'),
            'password' => __('messages.auth.password'),
            'password_confirmation' => __('messages.auth.password_confirmation'),
        ];
    }
}

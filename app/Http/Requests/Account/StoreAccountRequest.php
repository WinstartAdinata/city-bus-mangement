<?php

namespace App\Http\Requests\Account;

use App\Http\Requests\BaseRequest;

class StoreAccountRequest extends BaseRequest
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
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ];
    }

    public function attributes(): array
    {
        return [
            'firstname' => __('messages.account.first_name'),
            'lastname' => __('messages.account.last_name'),
            'username' => __('messages.account.username'),
            'email' => __('messages.account.email'),
            'phone' => __('messages.account.phone'),
            'address' => __('messages.account.address'),
            'role_id' => __('messages.account.role'),
            'password' => __('messages.account.password'),
        ];
    }
}

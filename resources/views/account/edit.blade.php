@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.account.edit_title')" :description="__('messages.account.edit_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.account')" :confirm-message="__('messages.confirm.account_update_message')" :action="route('accounts.update', $account)" :cancel-url="route('accounts.index')" method="PUT"
            :submit-label="__('messages.account.save_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="firstname" :label="__('messages.account.first_name')" :value="$account->firstname" :rules="['required' => true, 'max' => 25]" />
                <x-form.input name="lastname" :label="__('messages.account.last_name')" :value="$account->lastname" :rules="['required' => true, 'max' => 25]" />

                <x-form.input name="username" :label="__('messages.account.username')" :value="$account->username" :rules="['required' => true, 'max' => 25] +
                    (preg_match('/^[\pL\pM\pN_-]+$/u', $account->username) ? ['alpha_dash' => true] : [])" />
                <x-form.input name="email" :label="__('messages.account.email')" type="email" :value="$account->email" :rules="['required' => true, 'email' => true, 'max' => 255]" />

                <x-form.input name="phone" :label="__('messages.account.phone')" :value="$account->phone" type="tel" :rules="['required' => true, 'phone_format' => true, 'min' => 7, 'max' => 16]" />
                <x-form.select name="role_id" :label="__('messages.account.role')" :options="$roles" :value="$account->role_id" :required="true" />

                <div class="md:col-span-2">
                    <x-form.textarea name="address" :label="__('messages.account.address')" :value="$account->address" :rules="['max' => 255]" />
                </div>

                <x-form.input name="password" :label="__('messages.account.new_password')" type="password" :rules="['min' => 8, 'max' => 255]" />
                <x-form.input name="password_confirmation" :label="__('messages.account.confirm_new_password')" type="password" :rules="['confirmed' => 'password', 'max' => 255]" />
            </div>
        </x-form.layout>
    </div>
@endsection

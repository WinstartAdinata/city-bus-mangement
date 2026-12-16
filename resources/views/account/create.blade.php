@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.account.create_title')" :description="__('messages.account.create_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.account')" :action="route('accounts.store')" :cancel-url="route('accounts.index')" :submit-label="__('messages.account.create_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="firstname" :label="__('messages.account.first_name')" :rules="['required' => true, 'max' => 25]" />
                <x-form.input name="lastname" :label="__('messages.account.last_name')" :rules="['required' => true, 'max' => 25]" />

                <x-form.input name="username" :label="__('messages.account.username')" :rules="['required' => true, 'alpha_dash' => true, 'max' => 25]" />
                <x-form.input name="email" :label="__('messages.account.email')" type="email" :rules="['required' => true, 'email' => true, 'max' => 255]" />

                <x-form.input name="phone" :label="__('messages.account.phone')" type="tel" :rules="['required' => true, 'phone_format' => true, 'min' => 7, 'max' => 16]" />
                <x-form.select name="role_id" :label="__('messages.account.role')" :options="$roles" :required="true" />

                <div class="md:col-span-2">
                    <x-form.textarea name="address" :label="__('messages.account.address')" :rules="['max' => 255]" />
                </div>

                <x-form.input name="password" :label="__('messages.account.password')" type="password" :rules="['required' => true, 'min' => 8, 'max' => 255]" />
                <x-form.input name="password_confirmation" :label="__('messages.account.confirm_password')" type="password" :rules="['required' => true, 'confirmed' => 'password', 'max' => 255]" />
            </div>
        </x-form.layout>
    </div>
@endsection

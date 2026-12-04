@extends('layouts.template')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-950">
            {{ __('messages.account.edit_title') }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.account.edit_description') }}
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <x-form.layout :action="route('accounts.update', $account)" :cancel-url="route('accounts.index')" method="PUT" :submit-label="__('messages.account.save_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="firstname" :label="__('messages.account.first_name')" :value="$account->firstname" required />
                <x-form.input name="lastname" :label="__('messages.account.last_name')" :value="$account->lastname" required />

                <x-form.input name="username" :label="__('messages.account.username')" :value="$account->username" required />
                <x-form.input name="email" :label="__('messages.account.email')" type="email" :value="$account->email" required />

                <x-form.input name="phone" :label="__('messages.account.phone')" :value="$account->phone" required />
                <x-form.select name="role_id" :label="__('messages.account.role')" :options="$roles" :value="$account->role_id" required />

                <div class="md:col-span-2">
                    <x-form.textarea name="address" :label="__('messages.account.address')" :value="$account->address" />
                </div>

                <x-form.input name="password" :label="__('messages.account.new_password')" type="password" />
                <x-form.input name="password_confirmation" :label="__('messages.account.confirm_new_password')" type="password" />
            </div>
        </x-form.layout>
    </div>
@endsection

@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.account.create_title')" :description="__('messages.account.create_description')" />

    <div class="card p-6">
        <x-form.layout :action="route('accounts.store')" :cancel-url="route('accounts.index')" :submit-label="__('messages.account.create_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="firstname" :label="__('messages.account.first_name')" required />
                <x-form.input name="lastname" :label="__('messages.account.last_name')" required />

                <x-form.input name="username" :label="__('messages.account.username')" required />
                <x-form.input name="email" :label="__('messages.account.email')" type="email" required />

                <x-form.input name="phone" :label="__('messages.account.phone')" required />
                <x-form.select name="role_id" :label="__('messages.account.role')" :options="$roles" required />

                <div class="md:col-span-2">
                    <x-form.textarea name="address" :label="__('messages.account.address')" />
                </div>

                <x-form.input name="password" :label="__('messages.account.password')" type="password" required />
                <x-form.input name="password_confirmation" :label="__('messages.account.confirm_password')" type="password" required />
            </div>
        </x-form.layout>
    </div>
@endsection

@extends('layouts.template')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">

        <x-page-header :title="__('messages.password.title')" :description="__('messages.password.description')" />

        {{-- Password Form --}}
        <div class="card p-6">
            <x-form.layout :confirm-title="__('messages.confirm.password_title')" :confirm-message="__('messages.confirm.password_message')" :confirm-text="__('messages.confirm.password_button')" :action="route('password.update')" method="PUT"
                :show-cancel="false" :submit-label="__('messages.password.save_button')">
                {{-- Old Password --}}
                <x-form.input name="old_password" :label="__('messages.password.old_password')" type="password" :placeholder="__('messages.password.old_password')" :rules="['required' => true]"
                    :required="true" />

                {{-- New Password --}}
                <x-form.input name="new_password" :label="__('messages.password.new_password')" type="password" :placeholder="__('messages.password.new_password')" :rules="[
                    'required' => true,
                    'min' => 8,
                    'max' => 255,
                    'different' => 'old_password',
                    'different_message' => 'different_password',
                ]"
                    :required="true" />

                {{-- Confirm New Password --}}
                <x-form.input name="new_password_confirmation" :label="__('messages.password.confirm_new_password')" type="password" :placeholder="__('messages.password.confirm_new_password')"
                    :rules="[
                        'required' => true,
                        'max' => 255,
                        'confirmed' => 'new_password',
                    ]" :required="true" />
            </x-form.layout>
        </div>
    </div>
@endsection

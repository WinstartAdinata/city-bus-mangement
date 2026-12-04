@extends('layouts.template')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-semibold text-blue-950">
                {{ __('messages.password.title') }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                {{ __('messages.password.description') }}
            </p>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Password Form --}}
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-5" x-data="formValidation(@js(__('messages.validation')))"
                @submit="if (!validateForm()) $event.preventDefault()" novalidate>
                @csrf
                @method('PUT')

                {{-- Old Password --}}
                <x-form.input name="old_password" :label="__('messages.password.old_password')" type="password" :placeholder="__('messages.password.old_password')" :rules="['required' => true]"
                    :required="true" x-ref="old_password" />

                {{-- New Password --}}
                <x-form.input name="new_password" :label="__('messages.password.new_password')" type="password" :placeholder="__('messages.password.new_password')" :rules="[
                    'required' => true,
                    'min' => 8,
                    'max' => 255,
                    'different' => 'old_password',
                ]"
                    :required="true" x-ref="new_password" />

                {{-- Confirm New Password --}}
                <x-form.input name="new_password_confirmation" :label="__('messages.password.confirm_new_password')" type="password" :placeholder="__('messages.password.confirm_new_password')"
                    :rules="[
                        'required' => true,
                        'max' => 255,
                        'confirmed' => 'new_password',
                    ]" :required="true" />

                {{-- Submit --}}
                <div class="flex justify-end border-t border-gray-100 pt-5">
                    <button type="submit"
                        class="rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-900">
                        {{ __('messages.password.save_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

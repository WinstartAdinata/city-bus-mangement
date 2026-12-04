@extends('layouts.template')

@section('content')
    <div class="relative flex min-h-screen items-center justify-center p-4">

        <div class="absolute inset-0 bg-white"></div>

        <div class="absolute inset-0 bg-blue-950" style="clip-path: polygon(0 0, 100% 0, 0 100%);"></div>

        <div class="relative w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl">

            {{-- Header --}}
            <div class="mb-8 flex items-center justify-between">

                {{-- Company Logo & Name --}}
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-950 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M5 17h14M5 17a2 2 0 01-2-2V7a3 3 0 013-3h12a3 3 0 013 3v8a2 2 0 01-2 2M5 17v2m14-2v2M5 8h14M7 13h2m6 0h2" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-blue-950">
                            City Bus
                        </h2>
                        <p class="text-xs text-gray-500">
                            Management System
                        </p>
                    </div>
                </div>

                {{-- Language Switcher --}}
                <div class="flex items-center gap-2 text-sm">
                    <a href="{{ route('language.switch', 'en') }}"
                        class="{{ app()->getLocale() === 'en' ? 'font-bold text-blue-950' : 'text-gray-400 hover:text-blue-950' }}">
                        EN
                    </a>

                    <span class="text-gray-300">|</span>

                    <a href="{{ route('language.switch', 'id') }}"
                        class="{{ app()->getLocale() === 'id' ? 'font-bold text-blue-950' : 'text-gray-400 hover:text-blue-950' }}">
                        ID
                    </a>
                </div>

            </div>

            {{-- Title --}}
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold text-blue-950">
                    {{ __('messages.auth.register_title') }}
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    {{ __('messages.auth.register_subtitle') }}
                </p>
            </div>

            {{-- Register Form --}}
            <form action="{{ route('register.process') }}" method="POST" class="space-y-6" x-data="formValidation(@js(__('messages.validation')))"
                @submit="if (!validateForm()) $event.preventDefault()" novalidate>
                @csrf

                <div class="grid grid-cols-1 gap-x-5 gap-y-5 md:grid-cols-2">

                    {{-- First Name --}}
                    <x-form.input name="firstname" :label="__('messages.auth.first_name')" type="text" :placeholder="__('messages.auth.first_name')" :rules="['required' => true, 'max' => 25]"
                        :required="true" :value="old('firstname')" />

                    {{-- Last Name --}}
                    <x-form.input name="lastname" :label="__('messages.auth.last_name')" type="text" :placeholder="__('messages.auth.last_name')" :rules="['required' => true, 'max' => 25]"
                        :required="true" :value="old('lastname')" />

                    {{-- Username --}}
                    <x-form.input name="username" :label="__('messages.auth.username')" type="text" :placeholder="__('messages.auth.username')" :rules="['required' => true, 'alpha_dash' => true, 'max' => 25]"
                        :required="true" :value="old('username')" />

                    {{-- Email --}}
                    <x-form.input name="email" :label="__('messages.auth.email')" type="email" :placeholder="__('messages.auth.email_placeholder')" :rules="['required' => true, 'email' => true, 'max' => 255]"
                        :required="true" :value="old('email')" />

                    {{-- Phone --}}
                    <x-form.input name="phone" :label="__('messages.auth.phone')" type="tel" placeholder="08123456789"
                        :rules="['required' => true, 'phone_format' => true, 'min' => 7, 'max' => 16]" :required="true" :value="old('phone')" />

                    {{-- Address --}}
                    <x-form.input name="address" :label="__('messages.auth.address')" type="text" :placeholder="__('messages.auth.address')" :rules="['max' => 255]"
                        :value="old('address')" />

                    {{-- Password --}}
                    <x-form.input name="password" :label="__('messages.auth.password')" type="password" :placeholder="__('messages.auth.password_placeholder')" :rules="['required' => true, 'min' => 8, 'max' => 255]"
                        :required="true" x-ref="password" />

                    {{-- Confirm Password --}}
                    <x-form.input name="password_confirmation" :label="__('messages.auth.password_confirmation')" type="password" :placeholder="__('messages.auth.password_confirmation')"
                        :rules="['required' => true, 'max' => 255, 'confirmed' => 'password']" :required="true" />

                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full rounded-lg bg-blue-950 py-3 font-medium text-white transition hover:bg-blue-900">
                    {{ __('messages.auth.register_button') }}
                </button>

            </form>

            {{-- Login Link --}}
            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">
                    {{ __('messages.auth.already_account') }}
                </span>

                <a href="{{ route('login') }}" class="font-semibold text-blue-950 transition hover:text-blue-700">
                    {{ __('messages.auth.login_link') }}
                </a>
            </div>

        </div>
    </div>
@endsection

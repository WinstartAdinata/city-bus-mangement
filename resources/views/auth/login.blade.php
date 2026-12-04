@extends('layouts.template')

@section('content')
    <div class="relative flex min-h-screen items-center justify-center p-4">

        <div class="absolute inset-0 bg-white"></div>

        <div class="absolute inset-0 bg-blue-950" style="clip-path: polygon(0 0, 100% 0, 0 100%);">
        </div>

        <div class="relative w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">

            {{-- Language Switcher --}}
            <div class="mb-5 flex justify-end gap-2 text-sm">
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

            {{-- Title --}}
            <h1 class="text-center text-2xl font-bold text-blue-950">
                {{ __('messages.auth.title') }}
            </h1>

            <p class="mb-8 mt-2 text-center text-gray-500">
                {{ __('messages.auth.subtitle') }}
            </p>

            {{-- Login Form --}}
            <form action="{{ route('login.process') }}" method="POST" class="space-y-5" x-data="formValidation(@js(__('messages.validation')))"
                @submit="if (!validateForm()) $event.preventDefault()" novalidate>
                @csrf

                {{-- Email --}}
                <x-form.input name="email" :label="__('messages.auth.email')" type="email" :placeholder="__('messages.auth.email_placeholder')" :rules="['required' => true, 'email' => true, 'max' => 255]"
                    :required="true" :value="old('email')" />

                {{-- Password --}}
                <x-form.input name="password" :label="__('messages.auth.password')" type="password" :placeholder="__('messages.auth.password_placeholder')" :rules="['required' => true, 'max' => 255]"
                    :required="true" />

                {{-- Submit --}}
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-blue-950 py-3 font-medium text-white transition hover:bg-blue-900">
                    {{ __('messages.auth.button') }}
                </button>

            </form>

            {{-- Register Link --}}
            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">
                    {{ __('messages.auth.no_account') }}
                </span>

                <a href="{{ route('register') }}" class="font-semibold text-blue-950 transition hover:text-blue-700">
                    {{ __('messages.auth.register_link') }}
                </a>
            </div>

        </div>
    </div>
@endsection

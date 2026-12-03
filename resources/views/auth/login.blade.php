@extends('layouts.template')

@section('title', __('messages.auth.title'))

@section('content')
    <div class="min-h-screen relative flex items-center justify-center p-4">

        <div class="absolute inset-0 bg-white"></div>

        <div class="absolute inset-0 bg-blue-950" style="clip-path: polygon(0 0, 100% 0, 0 100%);">
        </div>

        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

            <div class="flex justify-end gap-2 text-sm mb-5">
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

            <h1 class="text-2xl font-bold text-blue-950 text-center">
                {{ __('messages.auth.title') }}
            </h1>

            <p class="text-gray-500 text-center mt-2 mb-8">
                {{ __('messages.auth.subtitle') }}
            </p>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-5" x-data="formValidation(@js(__('messages.validation')))"
                @submit="if (!validateForm()) $event.preventDefault()" novalidate>
                @csrf

                <x-form.input name="email" :label="__('messages.auth.email')" type="email" :placeholder="__('messages.auth.email_placeholder')" :rules="['required' => true, 'email' => true]"
                    :required="true" :value="old('email')" />

                <x-form.input name="password" :label="__('messages.auth.password')" type="password" :placeholder="__('messages.auth.password_placeholder')" :rules="['required' => true]"
                    :required="true" />

                <button type="submit"
                    class="w-full bg-blue-950 hover:bg-blue-900 text-white font-medium rounded-lg py-3 transition cursor-pointer">
                    {{ __('messages.auth.button') }}
                </button>

            </form>
        </div>
    </div>
@endsection

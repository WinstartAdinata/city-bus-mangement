@extends('layouts.guest')

@section('content')
    <x-shell>

        {{-- Language Switcher --}}
        <x-language-switcher class="mb-5 justify-end" />

        {{-- Title --}}
        <h1 class="page-title text-center">
            {{ __('messages.auth.title') }}
        </h1>

        <p class="mb-8 mt-2 text-center text-sm text-muted">
            {{ __('messages.auth.subtitle') }}
        </p>

        {{-- Login Form --}}
        <x-form.layout :confirm="false" :action="route('login.process')" :show-cancel="false" actions-class="" submit-class="btn btn-primary w-full py-3"
            :submit-label="__('messages.auth.button')">

            {{-- Email --}}
            <x-form.input name="email" :label="__('messages.auth.email')" type="email" :placeholder="__('messages.auth.email_placeholder')" :rules="['required' => true, 'email' => true, 'max' => 255]"
                :required="true" />

            {{-- Password --}}
            <x-form.input name="password" :label="__('messages.auth.password')" type="password" :placeholder="__('messages.auth.password_placeholder')" :rules="['required' => true, 'max' => 255]"
                :required="true" />
        </x-form.layout>

        {{-- Register Link --}}
        <div class="mt-6 text-center text-sm">
            <span class="text-muted">
                {{ __('messages.auth.no_account') }}
            </span>

            <a href="{{ route('register') }}" class="font-semibold text-primary transition hover:text-primary-ink">
                {{ __('messages.auth.register_link') }}
            </a>
        </div>

    </x-shell>
@endsection

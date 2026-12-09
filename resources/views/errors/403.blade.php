@extends('layouts.template')

@section('content')
    <div class="rounded-xl bg-white p-10 text-center shadow-sm">
        <p class="text-5xl font-bold text-blue-950">403</p>
        <h1 class="mt-3 text-lg font-semibold text-gray-800">{{ __('messages.error.forbidden_title') }}</h1>
        <p class="mt-1 text-sm text-gray-500">{{ __('messages.error.forbidden_message') }}</p>

        <a href="{{ auth()->user()->role->name === 'admin' ? route('accounts.index') : route('dashboard.index') }}"
            class="mt-6 inline-block rounded-lg bg-blue-950 px-5 py-2 text-sm font-medium text-white transition hover:bg-blue-900">
            {{ __('messages.error.back_home') }}
        </a>
    </div>
@endsection

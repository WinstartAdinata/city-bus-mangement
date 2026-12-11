@extends('layouts.template')

@section('content')
    <div class="card p-10 text-center">
        <p class="text-5xl font-semibold text-primary">403</p>
        <h1 class="section-title mt-3">{{ __('messages.error.forbidden_title') }}</h1>
        <p class="mt-1 text-sm text-muted">{{ __('messages.error.forbidden_message') }}</p>

        <a href="{{ auth()->user()->role->name === 'admin' ? route('accounts.index') : route('dashboard.index') }}"
            class="btn btn-primary mt-6 px-5">
            {{ __('messages.error.back_home') }}
        </a>
    </div>
@endsection

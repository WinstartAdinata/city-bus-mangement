@extends('layouts.template')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-950">
            {{ __('messages.seat.create_title') }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.seat.create_description') }}
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <x-form.layout :action="route('seats.store')" :cancel-url="route('seats.index')" :submit-label="__('messages.seat.create_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="name" :label="__('messages.seat.name')" :placeholder="__('messages.seat.name_placeholder')" required />

                <x-form.input name="price" :label="__('messages.seat.price')" type="number" :placeholder="__('messages.seat.price_placeholder')" required />

                <x-form.input name="child_discount_percent" :label="__('messages.seat.child_discount')" type="number" :placeholder="__('messages.seat.child_discount_placeholder')" required />
            </div>
        </x-form.layout>
    </div>
@endsection

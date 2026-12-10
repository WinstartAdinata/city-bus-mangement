@extends('layouts.template')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-950">
            {{ __('messages.seat.edit_title') }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.seat.edit_description') }}
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <x-form.layout :action="route('seats.update', $seat)" :cancel-url="route('seats.index')" method="PUT" :submit-label="__('messages.seat.save_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="name" :label="__('messages.seat.name')" :value="$seat->name" :placeholder="__('messages.seat.name_placeholder')" required />

                <x-form.input name="price" :label="__('messages.seat.price')" type="number" :value="$seat->price" :placeholder="__('messages.seat.price_placeholder')" required />

                <x-form.input name="child_discount_percent" :label="__('messages.seat.child_discount')" type="number" :value="$seat->child_discount_percent"
                    :placeholder="__('messages.seat.child_discount_placeholder')" required />
            </div>
        </x-form.layout>
    </div>
@endsection

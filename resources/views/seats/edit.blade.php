@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.seat.edit_title')" :description="__('messages.seat.edit_description')" />

    <div class="card p-6">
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

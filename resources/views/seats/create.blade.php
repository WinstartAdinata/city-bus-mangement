@extends('layouts.template')

@section('content')
    <x-page-header class="mb-6" :title="__('messages.seat.create_title')" :description="__('messages.seat.create_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.seat')" :action="route('seats.store')" :cancel-url="route('seats.index')" :submit-label="__('messages.seat.create_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="name" :label="__('messages.seat.name')" :placeholder="__('messages.seat.name_placeholder')" :rules="['required' => true, 'max' => 25]" />

                <x-form.input name="price" :label="__('messages.seat.price')" type="number" :placeholder="__('messages.seat.price_placeholder')" :rules="['required' => true, 'integer' => true, 'min_value' => 0, 'max_value' => 2147483647]" />

                <x-form.input name="child_discount_percent" :label="__('messages.seat.child_discount')" type="number" :placeholder="__('messages.seat.child_discount_placeholder')"
                    :rules="['required' => true, 'integer' => true, 'min_value' => 0, 'max_value' => 100]" />
            </div>
        </x-form.layout>
    </div>
@endsection

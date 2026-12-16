@extends('layouts.template')

@section('content')
    @php
        $statusOptions = collect([
            (object) ['id' => 1, 'name' => __('messages.payment_method.active')],
            (object) ['id' => 0, 'name' => __('messages.payment_method.inactive')],
        ]);
    @endphp

    <x-page-header class="mb-6" :title="__('messages.payment_method.edit_title')" :description="__('messages.payment_method.edit_description')" />

    <div class="card p-6">
        <x-form.layout :confirm-entity="__('messages.confirm.entities.payment_method')" :action="route('payment-methods.update', $paymentMethod)" :cancel-url="route('payment-methods.index')" method="PUT" :submit-label="__('messages.payment_method.save_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="name" :label="__('messages.payment_method.name')" :placeholder="__('messages.payment_method.name_placeholder')" :value="$paymentMethod->name" :rules="[
                    'required' => true,
                    'max' => 255,
                ]" />

                <x-form.select name="status" :label="__('messages.payment_method.status')" :options="$statusOptions" :value="$paymentMethod->status ? 1 : 0" :rules="['required' => true, 'in' => [0, 1]]" />
            </div>
        </x-form.layout>
    </div>
@endsection

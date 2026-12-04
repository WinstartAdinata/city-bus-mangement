@extends('layouts.template')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-950">
            {{ __('messages.payment_method.create_title') }}
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.payment_method.create_description') }}
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <x-form.layout :action="route('payment-methods.store')" :cancel-url="route('payment-methods.index')" :submit-label="__('messages.payment_method.create_button')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-form.input name="name" :label="__('messages.payment_method.name')" :placeholder="__('messages.payment_method.name_placeholder')" :rules="[
                    'required' => true,
                    'max' => 255,
                ]" required />

                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                        {{ __('messages.payment_method.status') }}
                    </label>

                    <select id="status" name="status" data-rules='{"required":true}'
                        :class="errors['status'] ? 'border-red-500 focus:border-red-500' : 'border-gray-300'"
                        class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-blue-900 focus:ring-2 focus:ring-blue-100">
                        <option value="">
                            {{ __('messages.payment_method.select_status') }}
                        </option>

                        <option value="1" @selected(old('status', '1') == '1')>
                            {{ __('messages.payment_method.active') }}
                        </option>

                        <option value="0" @selected(old('status') === '0')>
                            {{ __('messages.payment_method.inactive') }}
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <template x-if="errors['status']">
                        <p class="mt-1 text-xs text-red-600" x-text="errors['status']"></p>
                    </template>
                </div>
            </div>
        </x-form.layout>
    </div>
@endsection

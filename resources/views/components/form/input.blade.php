@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => '',
    'rules' => [],
    'required' => false,
    'value' => null,
])

<div class="space-y-1.5">

    <x-form.label :for="$name" :required="$required">
        {{ $label }}
    </x-form.label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif placeholder="{{ $placeholder }}"
        data-rules="{{ json_encode($rules) }}"
        {{ $attributes->merge([
            'class' =>
                'w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100',
        ]) }}
        :class="errors['{{ $name }}'] ? 'border-red-500 focus:border-red-500 focus:ring-red-100' : ''">

    <x-form.error :name="$name" />

</div>

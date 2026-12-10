@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => '',
    'rules' => [],
    'required' => false,
    'disabled' => false,
    'value' => null,
])

<div class="space-y-1.5">
    <x-form.label :for="$name" :required="$required">
        {{ $label }}
    </x-form.label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif @disabled($disabled)
        placeholder="{{ $placeholder }}" data-rules="{{ json_encode($rules) }}"
        {{ $attributes->merge(['class' => 'input']) }} :class="errors['{{ $name }}'] ? 'input-error' : ''">

    <x-form.error :name="$name" />
</div>

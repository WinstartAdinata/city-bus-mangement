@props([
    'name',
    'label' => null,
    'value' => '',
    'rows' => 3,
    'placeholder' => '',
    'rules' => [],
    'required' => false,
    'disabled' => false,
])

@php
    $rules = $required ? ['required' => true] + $rules : $rules;
    $isRequired = !empty($rules['required']);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <x-form.label :for="$name" :required="$isRequired">
            {{ $label }}
        </x-form.label>
    @endif

    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
        @disabled($disabled) @if ($rules) data-rules="{{ json_encode($rules) }}" @endif
        {{ $attributes->merge(['class' => 'input']) }}
        :class="errors['{{ $name }}'] ? 'input-error' : ''">{{ old($name, $value) }}</textarea>

    <x-form.error :name="$name" />
</div>

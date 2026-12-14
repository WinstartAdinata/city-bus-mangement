@props([
    'name',
    'label' => null,
    'type' => 'text',
    'placeholder' => '',
    'rules' => [],
    'required' => false,
    'disabled' => false,
    'value' => null,
    'bind' => null,
    'submit' => true,
])

@php
    $rules = $required ? ['required' => true] + $rules : $rules;
    $isRequired = !empty($rules['required']);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <x-form.label :for="$bind ? null : $name" :required="$isRequired" ::for="{{ $bind ?? 'null' }}">
            {{ $label }}
        </x-form.label>
    @endif

    <input type="{{ $type }}"
        @if ($bind) :id="{{ $bind }}" :name="{{ $bind }}"
        @else id="{{ $name }}" @if ($submit) name="{{ $name }}" @endif
        @endif
    @if (!$bind && $type !== 'password') value="{{ old($name, $value) }}" @endif @disabled($disabled)
    placeholder="{{ $placeholder }}" @if ($rules) data-rules="{{ json_encode($rules) }}" @endif
    {{ $attributes->merge(['class' => 'input']) }}
    :class="errors[{{ $bind ?? "'{$name}'" }}] ? 'input-error' : ''">

    <x-form.error :name="$name" :bind="$bind" />
</div>

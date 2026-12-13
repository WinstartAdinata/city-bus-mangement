@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => '',
    'rules' => [],
    'required' => false,
    'disabled' => false,
    'placeholder' => null, // false = tanpa opsi kosong
    'lowerCapacityField' => null,
    'upperCapacityField' => null,
    'optionValue' => 'id',
    'bind' => null,
    'submit' => true,
])

@php
    $rules = $required ? ['required' => true] + $rules : $rules;
    $isRequired = !empty($rules['required']);
    $placeholder ??= __('messages.form.select') . ' ' . strtolower((string) $label);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <x-form.label :for="$bind ? null : $name" :required="$isRequired" ::for="{{ $bind ?? 'null' }}">
            {{ $label }}
        </x-form.label>
    @endif

    <select
        @if ($bind) :id="{{ $bind }}" :name="{{ $bind }}"
        @else id="{{ $name }}" @if ($submit) name="{{ $name }}" @endif
        @endif
        @disabled($disabled) @if ($rules) data-rules="{{ json_encode($rules) }}" @endif
        {{ $attributes->merge(['class' => 'input']) }}
        :class="errors[{{ $bind ?? "'{$name}'" }}] ? 'input-error' : ''">

        @if ($placeholder !== false)
            <option value="">{{ $placeholder }}</option>
        @endif

        {{-- Slot dipakai bila opsi dibuat manual / oleh Alpine --}}
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @else
            @foreach ($options as $option)
                <option value="{{ $option->{$optionValue} }}"
                    @if ($lowerCapacityField) data-lower-capacity="{{ $option->{$lowerCapacityField} }}" @endif
                    @if ($upperCapacityField) data-upper-capacity="{{ $option->{$upperCapacityField} }}" @endif
                    @selected((string) old($name, $value) === (string) $option->{$optionValue})>
                    {{ ucfirst($option->name) }}
                </option>
            @endforeach
        @endif
    </select>

    <x-form.error :name="$name" :bind="$bind" />
</div>

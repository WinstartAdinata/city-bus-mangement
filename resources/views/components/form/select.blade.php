@props([
    'name',
    'label',
    'options',
    'value' => '',
    'rules' => [],
    'required' => false,
    'lowerCapacityField' => null,
    'upperCapacityField' => null,
    'optionValue' => 'id',
])

<div class="space-y-1.5">
    <x-form.label :for="$name" :required="$required">
        {{ $label }}
    </x-form.label>

    <select id="{{ $name }}" name="{{ $name }}" @required($required) data-rules="{{ json_encode($rules) }}"
        {{ $attributes->merge(['class' => 'input']) }} :class="errors['{{ $name }}'] ? 'input-error' : ''">

        <option value="">
            {{ __('messages.form.select') }} {{ strtolower($label) }}
        </option>

        @foreach ($options as $option)
            <option value="{{ $option->{$optionValue} }}"
                @if ($lowerCapacityField) data-lower-capacity="{{ $option->{$lowerCapacityField} }}" @endif
                @if ($upperCapacityField) data-upper-capacity="{{ $option->{$upperCapacityField} }}" @endif
                @selected(old($name, $value) == $option->{$optionValue})>
                {{ ucfirst($option->name) }}
            </option>
        @endforeach
    </select>

    <x-form.error :name="$name" />
</div>

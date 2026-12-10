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
        {{ $attributes->merge([
            'class' =>
                'w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-blue-900 focus:ring-2 focus:ring-blue-100',
        ]) }}
        :class="errors['{{ $name }}'] ? 'border-red-500 focus:border-red-500 focus:ring-red-100' : ''">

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

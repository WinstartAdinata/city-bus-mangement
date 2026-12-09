@props([
    'name',
    'label',
    'options',
    'value' => '',
    'required' => false,
    'lowerCapacityField' => null,
    'upperCapacityField' => null,
])

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <select id="{{ $name }}" name="{{ $name }}" @required($required)
        {{ $attributes->merge([
            'class' =>
                'w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-blue-900 focus:ring-2 focus:ring-blue-100',
        ]) }}>
        <option value="">
            Select {{ strtolower($label) }}
        </option>

        @foreach ($options as $option)
            <option value="{{ $option->id }}"
                @if ($lowerCapacityField) data-lower-capacity="{{ $option->{$lowerCapacityField} }}" @endif
                @if ($upperCapacityField) data-upper-capacity="{{ $option->{$upperCapacityField} }}" @endif
                @selected(old($name, $value) == $option->id)>
                {{ ucfirst($option->name) }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

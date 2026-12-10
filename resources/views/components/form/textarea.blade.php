@props(['name', 'label', 'value' => '', 'rows' => 3, 'required' => false])

<div class="space-y-1.5">
    <x-form.label :for="$name" :required="$required">
        {{ $label }}
    </x-form.label>

    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
        {{ $attributes->merge(['class' => 'input']) }} :class="errors['{{ $name }}'] ? 'input-error' : ''">{{ old($name, $value) }}</textarea>

    <x-form.error :name="$name" />
</div>

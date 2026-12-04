@props(['name', 'label', 'value' => '', 'rows' => 3, 'required' => false])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-blue-900 focus:ring-2 focus:ring-blue-100">{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

@props(['for', 'required' => false])

<label for="{{ $for }}" class="label">
    {{ $slot }}

    @if ($required)
        <span class="text-red-600">*</span>
    @endif
</label>

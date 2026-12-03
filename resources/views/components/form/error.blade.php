@props(['name'])

<p x-cloak x-show="errors['{{ $name }}']" x-text="errors['{{ $name }}']" class="mt-1 text-xs text-red-600">
</p>

@error($name)
    <p x-show="!errors['{{ $name }}']" class="mt-1 text-xs text-red-600">
        {{ $message }}
    </p>
@enderror

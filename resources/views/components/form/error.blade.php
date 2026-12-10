@props(['name'])

<p x-cloak x-show="errors['{{ $name }}']" x-text="errors['{{ $name }}']" class="mt-1 text-error">
</p>

@error($name)
    <p x-show="!errors['{{ $name }}']" class="mt-1 text-error">
        {{ $message }}
    </p>
@enderror

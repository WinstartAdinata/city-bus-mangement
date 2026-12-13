@props([
    'name' => null,
    'bind' => null, // ekspresi Alpine untuk nama field dinamis, mis. `passengers[${index}][firstname]`
])

@php $key = $bind ?? "'{$name}'"; @endphp

<p x-cloak x-show="errors[{{ $key }}]" x-text="errors[{{ $key }}]" class="mt-1 text-error"></p>

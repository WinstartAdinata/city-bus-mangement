@props(['title', 'description' => null])

<div {{ $attributes }}>
    <h1 class="page-title">{{ $title }}</h1>

    @if ($description)
        <p class="mt-1 text-sm text-muted">{{ $description }}</p>
    @endif
</div>

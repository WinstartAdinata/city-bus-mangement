@php
    $locale = app()->getLocale();
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-2 text-sm']) }}>
    @foreach (['en' => 'EN', 'id' => 'ID'] as $code => $label)
        @unless ($loop->first)
            <span class="text-line-strong">|</span>
        @endunless

        <a href="{{ route('language.switch', $code) }}"
            class="{{ $locale === $code ? 'font-semibold text-primary' : 'text-muted hover:text-primary' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

@props(['maxWidth' => 'max-w-md'])

<div class="relative flex min-h-screen items-center justify-center p-4">

    <div class="absolute inset-0 bg-surface"></div>

    <div class="absolute inset-0 bg-primary" style="clip-path: polygon(0 0, 100% 0, 0 100%);"></div>

    <div class="relative w-full {{ $maxWidth }} rounded-2xl bg-surface p-8 shadow-2xl">
        {{ $slot }}
    </div>

</div>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'City Bus Management')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon2.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

    <div x-data="{ sidebarOpen: true }" class="min-h-screen">

        {{-- Navbar --}}
        @include('components.navbar')

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Main Content --}}
        <main :class="sidebarOpen ? 'ml-60' : 'ml-0'"
            class="min-h-[calc(100vh-64px)] min-w-0 bg-slate-50 p-7 transition-all duration-300 ease-in-out">
            @yield('content')
        </main>

    </div>

    <x-modal />

    @stack('scripts')

    <x-toast />
</body>

</html>

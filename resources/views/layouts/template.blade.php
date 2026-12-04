<!DOCTYPE html>
<html lang="en">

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

        <div class="flex min-h-[calc(100vh-64px)]">

            {{-- Sidebar --}}
            @include('components.sidebar')

            {{-- Main Content --}}
            <main class="min-w-0 flex-1 bg-slate-50 p-7">
                @yield('content')
            </main>

        </div>

    </div>

    <x-modal />

    @stack('scripts')

</body>

</html>

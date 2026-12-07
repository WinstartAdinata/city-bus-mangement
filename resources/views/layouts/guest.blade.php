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

<body class="min-h-screen bg-slate-50 text-gray-800">

    @yield('content')

    @stack('scripts')

    <x-toast />
</body>

</html>

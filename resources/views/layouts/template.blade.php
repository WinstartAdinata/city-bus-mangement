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

    @yield('content')

    <x-modal />

    @stack('scripts')
</body>

</html>

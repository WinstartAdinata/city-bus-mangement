@extends('layouts.template')
@section('content')
    <div x-data="{ sidebarOpen: true }" class="min-h-screen">

        @include('components.navbar')

        <div class="flex min-h-[calc(100vh-64px)]">

            @include('components.sidebar')

            <main class="min-w-0 flex-1 p-7">
                @yield('content')
            </main>

        </div>

    </div>

    @stack('scripts')
@endsection

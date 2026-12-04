@extends('layouts.template')

@section('content')
    <div x-data="{ sidebarOpen: true }" class="min-h-screen">

        @include('components.navbar')

        <div class="flex min-h-[calc(100vh-64px)]">

            @include('components.sidebar')

            <main class="min-w-0 flex-1 bg-slate-50 p-7">

                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        {{ __('messages.dashboard.title') }}
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ __('messages.dashboard.subtitle') }}
                    </p>
                </div>

                {{-- Statistics --}}
                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm text-slate-500">
                            {{ __('messages.dashboard.total_bus') }}
                        </p>

                        <p class="mt-2 text-3xl font-bold text-slate-800">
                            {{ number_format($dashboard['totalBuses']) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm text-slate-500">
                            {{ __('messages.dashboard.total_booking') }}
                        </p>

                        <p class="mt-2 text-3xl font-bold text-slate-800">
                            {{ number_format($dashboard['totalBookings']) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm text-slate-500">
                            {{ __('messages.dashboard.total_passengers') }}
                        </p>

                        <p class="mt-2 text-3xl font-bold text-slate-800">
                            {{ number_format($dashboard['totalPassengers']) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm text-slate-500">
                            {{ __('messages.dashboard.total_revenue') }}
                        </p>

                        <p class="mt-2 text-3xl font-bold text-slate-800">
                            Rp {{ number_format($dashboard['totalRevenue'], 0, ',', '.') }}
                        </p>
                    </div>

                </div>

                {{-- Charts --}}
                <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

                    {{-- Booking Trend --}}
                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-800">
                            {{ __('messages.dashboard.booking_trend') }}
                        </h2>

                        <div class="mt-5 h-72">
                            <canvas id="bookingTrendChart"></canvas>
                        </div>
                    </div>

                    {{-- Booking Status --}}
                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-800">
                            {{ __('messages.dashboard.booking_status') }}
                        </h2>

                        <div class="mt-5 h-72">
                            <canvas id="bookingStatusChart"></canvas>
                        </div>
                    </div>

                    {{-- Revenue by Route --}}
                    <div class="rounded-xl bg-white p-6 shadow-sm xl:col-span-2">
                        <h2 class="text-lg font-semibold text-slate-800">
                            {{ __('messages.dashboard.revenue_by_route') }}
                        </h2>

                        <div class="mt-5 h-80">
                            <canvas id="revenueByRouteChart"></canvas>
                        </div>
                    </div>

                </div>

                {{-- Chart Data --}}
                <script>
                    window.dashboardData =
                        {{ Illuminate\Support\Js::from([
                            'bookingTrend' => $dashboard['bookingTrend'],
                            'bookingStatuses' => $dashboard['bookingStatuses'],
                            'revenueByRoute' => $dashboard['revenueByRoute'],
                        ]) }};
                </script>

            </main>

        </div>

    </div>
@endsection

@push('scripts')
    @vite('resources/js/dashboard.js')
@endpush

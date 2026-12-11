@extends('layouts.template')

@section('content')
    {{-- Dashboard Title --}}
    <x-page-header :title="__('messages.dashboard.title')" :description="__('messages.dashboard.subtitle')" />

    {{-- Statistics --}}
    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="card p-6">
            <p class="text-sm text-muted">
                {{ __('messages.dashboard.total_bus') }}
            </p>

            <p class="kpi-value mt-2">
                {{ number_format($dashboard['totalBuses']) }}
            </p>
        </div>

        <div class="card p-6">
            <p class="text-sm text-muted">
                {{ __('messages.dashboard.total_booking') }}
            </p>

            <p class="kpi-value mt-2">
                {{ number_format($dashboard['totalBookings']) }}
            </p>
        </div>

        <div class="card p-6">
            <p class="text-sm text-muted">
                {{ __('messages.dashboard.total_passengers') }}
            </p>

            <p class="kpi-value mt-2">
                {{ number_format($dashboard['totalPassengers']) }}
            </p>
        </div>

        <div class="card p-6">
            <p class="text-sm text-muted">
                {{ __('messages.dashboard.total_revenue') }}
            </p>

            <p class="kpi-value mt-2">
                Rp {{ number_format($dashboard['totalRevenue'], 0, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- Charts --}}
    <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

        {{-- Booking Trend --}}
        <div class="card p-6">
            <h2 class="section-title">
                {{ __('messages.dashboard.booking_trend') }}
            </h2>

            <div class="mt-5 h-72">
                <canvas id="bookingTrendChart"></canvas>
            </div>
        </div>

        {{-- Booking Status --}}
        <div class="card p-6">
            <h2 class="section-title">
                {{ __('messages.dashboard.booking_status') }}
            </h2>

            <div class="mt-5 h-72">
                <canvas id="bookingStatusChart"></canvas>
            </div>
        </div>

        {{-- Revenue by Route --}}
        <div class="card p-6 xl:col-span-2">
            <h2 class="section-title">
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
@endsection

@push('scripts')
    @vite('resources/js/dashboard.js')
@endpush

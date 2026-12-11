<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 30px; }
        body { font-family: DejaVu Sans, sans-serif; color: #111; font-size: 12px; }
        .ticket { page-break-after: always; }
        .ticket:last-child { page-break-after: auto; }
        .brand { color: #172554; font-size: 12px; }
        h1 { color: #172554; font-size: 22px; margin: 8px 0; }
        .box { border: 1px solid #9ca3af; padding: 14px; margin-top: 16px; }
        .row { padding: 9px 0; border-bottom: 1px solid #ddd; }
        .label { color: #666; font-size: 10px; text-transform: uppercase; }
        .value { font-weight: bold; margin-top: 4px; }
        .code { font-size: 18px; color: #172554; font-weight: bold; }
        .footer { color: #666; font-size: 9px; margin-top: 20px; }
    </style>
</head>
<body>
@foreach ($booking->passengers as $passenger)
    <section class="ticket">
        <div class="brand">{{ config('cbm.company_name') }}</div>
        <h1>{{ __('messages.booking.ticket_title') }}</h1>
        <div class="code">{{ $booking->book_code }}</div>
        <div class="box">
            <div class="row"><div class="label">{{ __('messages.booking.passenger') }}</div><div class="value">{{ $passenger->display_name }}</div></div>
            <div class="row"><div class="label">{{ __('messages.booking.route') }}</div><div class="value">{{ $booking->trip->origin_city_name }} → {{ $booking->trip->destination_city_name }}</div></div>
            <div class="row"><div class="label">{{ __('messages.booking.departure') }}</div><div class="value">{{ $booking->trip->departure_at->format('d M Y H:i') }}</div></div>
            <div class="row"><div class="label">{{ __('messages.booking.arrival') }}</div><div class="value">{{ $booking->trip->arrival_at->format('d M Y H:i') }}</div></div>
            <div class="row"><div class="label">{{ __('messages.booking.bus') }}</div><div class="value">{{ $booking->trip->bus_name }} · {{ $booking->trip->plate_number }}</div></div>
            <div class="row"><div class="label">{{ __('messages.booking.seat') }}</div><div class="value">{{ $passenger->seat_code }} · {{ $passenger->seat_class_name }}</div></div>
            <div class="row"><div class="label">{{ __('messages.booking.payment_method') }}</div><div class="value">{{ $booking->payment_method_name }}</div></div>
        </div>
        <p class="footer">{{ __('messages.report.printed_at') }} {{ $printedAt->format('d M Y H:i') }}</p>
    </section>
@endforeach
</body>
</html>

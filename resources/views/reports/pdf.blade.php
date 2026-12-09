<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 24px 28px 46px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #111;
        }

        h1 {
            font-size: 15px;
            margin: 0 0 2px;
            color: #172554;
        }

        .company {
            font-size: 10px;
            color: #555;
            margin-bottom: 8px;
        }

        .sub {
            color: #555;
            margin: 0 0 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 4px 6px;
            vertical-align: top;
        }

        th {
            background: #172554;
            color: #fff;
            text-align: left;
        }

        .r {
            text-align: right;
        }

        tfoot td {
            font-weight: bold;
            background: #e5e7eb;
        }

        #footer {
            position: fixed;
            bottom: -28px;
            left: 0;
            right: 0;
            font-size: 8.5px;
            color: #666;
            text-align: right;
        }

        #footer .page:after {
            content: counter(page);
        }
    </style>
</head>

<body>
    <div id="footer">
        {{ __('messages.report.printed_at') }} {{ $printedAt->format('d M Y H:i') }} · <span class="page"></span>
    </div>

    <div class="company">{{ config('cbm.company_name') }}</div>
    <h1>{{ $summary['title'] }}</h1>
    @foreach ($summary['subtitle'] as $line)
        <p class="sub">{{ $line }}</p>
    @endforeach

    <table>
        <thead>
            <tr>
                <th>{{ __('messages.report.number') }}</th>
                <th>{{ __('messages.report.trip_code') }}</th>
                <th>{{ __('messages.report.book_code') }}</th>
                <th>{{ __('messages.report.bus') }}</th>
                <th>{{ __('messages.report.route') }}</th>
                <th>{{ __('messages.report.departure') }}</th>
                <th class="r">{{ __('messages.report.adult') }}</th>
                <th class="r">{{ __('messages.report.child') }}</th>
                <th class="r">{{ __('messages.report.tickets') }}</th>
                <th class="r">{{ __('messages.report.revenue') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($trips as $trip)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trip->trip_code }}</td>
                    <td>{{ $trip->bookings->pluck('book_code')->implode(', ') }}</td>
                    <td>{{ $trip->bus_name }} ({{ $trip->bus_type_name }})</td>
                    <td>{{ $trip->origin_city_name }} → {{ $trip->destination_city_name }}</td>
                    <td>{{ $trip->departure_at->format('d M Y H:i') }}</td>
                    <td class="r">{{ $trip->adults_count }}</td>
                    <td class="r">{{ $trip->children_count }}</td>
                    <td class="r">{{ $trip->tickets_count }}</td>
                    <td class="r">{{ number_format((int) $trip->revenue, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">{{ __('messages.report.empty') }}</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6">{{ __('messages.report.total') }}</td>
                <td class="r">{{ $summary['totals']['adults'] }}</td>
                <td class="r">{{ $summary['totals']['children'] }}</td>
                <td class="r">{{ $summary['totals']['tickets'] }}</td>
                <td class="r">{{ number_format($summary['totals']['revenue'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>

</html>

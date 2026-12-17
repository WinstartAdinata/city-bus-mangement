@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.booking.title')" :description="__('messages.booking.description')" add-route="bookings.create" :add-label="__('messages.booking.add')" :is-empty="$bookings->isEmpty()"
        :empty-message="__('messages.booking.empty')" :colspan="6">
        <x-slot:head>
            <th class="w-[6%]">{{ __('messages.booking.number') }}</th>
            <th class="w-[12%]">{{ __('messages.booking.code') }}</th>
            <th class="w-[15%]">{{ __('messages.booking.booked_at') }}</th>
            <th class="w-[23%]">{{ __('messages.booking.passengers') }}</th>
            <th class="w-[11%]">{{ __('messages.booking.status') }}</th>
            <th class="w-auto text-center">{{ __('messages.booking.action') }}</th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($bookings as $booking)
                <tr class="row-hover">
                    <td class="truncate">
                        {{ $bookings->firstItem() + $loop->index }}
                    </td>
                    <td class="truncate font-medium text-ink" title="{{ $booking->book_code }}">
                        {{ $booking->book_code }}
                    </td>
                    <td class="truncate" title="{{ $booking->booked_at->format('d M Y H:i') }}">
                        {{ $booking->booked_at->format('d M Y H:i') }}
                    </td>
                    <td>
                        <div class="space-y-1">
                            @foreach ($booking->passengers as $passenger)
                                <div class="truncate" title="{{ $passenger->display_name }}">
                                    {{ $passenger->display_name }}
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <span
                            class="badge {{ ['pending' => 'badge-warning', 'paid' => 'badge-success', 'cancelled' => 'badge-neutral'][$booking->status->value] }}">
                            {{ __('messages.booking.status_' . $booking->status->value) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            @if ($booking->status->value == 'paid')
                                <a href="{{ route('bookings.edit', $booking) }}"
                                    class="btn btn-sm btn-warning">{{ __('messages.booking.view') }}</a>
                                <a href="{{ route('bookings.tickets', $booking) }}" target="_blank"
                                    class="btn btn-sm btn-soft">{{ __('messages.booking.print_ticket') }}</a>
                                <a href="{{ route('bookings.invoice', $booking) }}" target="_blank"
                                    class="btn btn-sm btn-soft">{{ __('messages.booking.print_invoice') }}</a>
                            @else
                                <a href="{{ route('bookings.edit', $booking) }}"
                                    class="btn btn-sm btn-warning">{{ __('messages.booking.edit') }}</a>
                                <form id="delete-booking-{{ $booking->id }}"
                                    action="{{ route('bookings.destroy', $booking) }}" method="POST" class="hidden">@csrf
                                    @method('DELETE')</form>
                                <button type="button"
                                    @click="$dispatch('open-confirmation', { title: @js(__('messages.booking.delete_title')), message: @js(__('messages.booking.delete_confirmation')), confirmColor: 'btn-danger-solid', formId: 'delete-booking-{{ $booking->id }}' })"
                                    class="btn btn-sm btn-danger">{{ __('messages.booking.delete') }}</button>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:body>

        <x-slot:pagination>
            {{ $bookings->links() }}
        </x-slot:pagination>
    </x-table>
@endsection

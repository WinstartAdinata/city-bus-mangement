@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.booking.title')" :description="__('messages.booking.description')" add-route="bookings.create" :add-label="__('messages.booking.add')" :is-empty="$bookings->isEmpty()"
        :empty-message="__('messages.booking.empty')" :colspan="5">
        <x-slot:head>
            <th class="w-[12%] truncate px-6 py-4 text-left font-semibold">
                {{ __('messages.booking.code') }}
            </th>
            <th class="w-[15%] truncate px-6 py-4 text-left font-semibold">
                {{ __('messages.booking.booked_at') }}
            </th>
            <th class="w-[30%] truncate px-6 py-4 text-left font-semibold">
                {{ __('messages.booking.passengers') }}
            </th>
            <th class="w-[10%] truncate px-6 py-4 text-left font-semibold">
                {{ __('messages.booking.status') }}
            </th>
            <th class="w-auto truncate px-6 py-4 text-center font-semibold">
                {{ __('messages.booking.action') }}
            </th>
        </x-slot:head>
        <x-slot name="body">
            @foreach ($bookings as $booking)
                <tr class="transition hover:bg-gray-50">
                    <td class="truncate px-6 py-4 text-sm font-semibold text-ink" title="{{ $booking->book_code }}">
                        {{ $booking->book_code }}
                    </td>
                    <td class="truncate px-6 py-4 text-sm text-body" title="{{ $booking->booked_at->format('d M Y H:i') }}">
                        {{ $booking->booked_at->format('d M Y H:i') }}
                    </td>
                    <td class="px-6 py-4 text-sm text-body">
                        <div class="space-y-1">
                            @foreach ($booking->passengers as $passenger)
                                <div class="truncate"
                                    title="{{ $passenger->lastname }}/{{ $passenger->firstname }}@if ($passenger->passenger_type->value === 'adult') , {{ $passenger->gender->value === 'male' ? 'Mr.' : 'Miss' }} @endif">
                                    {{ $passenger->lastname }}/{{ $passenger->firstname }}@if ($passenger->passenger_type->value === 'adult')
                                        , {{ $passenger->gender->value === 'male' ? 'Mr.' : 'Miss' }}
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td class="truncate px-6 py-4 text-sm capitalize text-body" title="{{ $booking->status->value }}">
                        {{ $booking->status->value }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            <a href="{{ route('bookings.edit', $booking) }}"
                                class="btn btn-sm bg-yellow-50 text-yellow-700 hover:bg-yellow-100">{{ __('messages.booking.edit') }}</a>
                            <a href="{{ route('bookings.tickets', $booking) }}" target="_blank"
                                class="btn btn-sm btn-soft">{{ __('messages.booking.print_ticket') }}</a>
                            <a href="{{ route('bookings.invoice', $booking) }}" target="_blank"
                                class="btn btn-sm btn-soft">{{ __('messages.booking.print_invoice') }}</a>
                            <form id="delete-booking-{{ $booking->id }}"
                                action="{{ route('bookings.destroy', $booking) }}" method="POST" class="hidden">@csrf
                                @method('DELETE')</form>
                            <button type="button"
                                @click="$dispatch('open-confirmation', { title: @js(__('messages.booking.delete_title')), message: @js(__('messages.booking.delete_confirmation')), formId: 'delete-booking-{{ $booking->id }}' })"
                                class="btn btn-sm btn-danger">{{ __('messages.booking.delete') }}</button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot>
        <x-slot name="pagination">{{ $bookings->links() }}</x-slot>
    </x-table>
@endsection

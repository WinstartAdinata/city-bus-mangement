@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.seat.title')" :description="__('messages.seat.description')" add-route="seats.create" :add-label="__('messages.seat.add')" :empty-message="__('messages.seat.empty')"
        :is-empty="$seats->isEmpty()" :colspan="4">
        <x-slot:head>
            <th class="w-[8%] px-6 py-4 font-semibold">
                {{ __('messages.seat.number') }}
            </th>
            <th class="w-[32%] px-6 py-4 font-semibold">
                {{ __('messages.seat.name') }}
            </th>
            <th class="w-[25%] px-6 py-4 font-semibold">
                {{ __('messages.seat.price') }}
            </th>
            <th class="w-[15%] px-6 py-4 font-semibold">
                {{ __('messages.seat.child_discount') }}
            </th>
            <th class="w-[20%] px-6 py-4 text-center font-semibold">
                {{ __('messages.seat.action') }}
            </th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($seats as $seat)
                <tr class="transition hover:bg-gray-50">
                    <td class="truncate px-6 py-4">
                        {{ $seats->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate px-6 py-4 font-medium text-gray-800" title="{{ $seat->name }}">
                        {{ $seat->name }}
                    </td>

                    <td class="truncate px-6 py-4">
                        {{ number_format($seat->price, 0, ',', '.') }}
                    </td>

                    <td class="truncate px-6 py-4">
                        {{ $seat->child_discount_percent }}%
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('seats.edit', $seat) }}"
                                class="shrink-0 rounded-lg bg-yellow-50 px-3 py-2 text-sm font-medium text-yellow-700 hover:bg-yellow-100">
                                {{ __('messages.seat.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.seat.delete_title')),
                                    message: @js(__('messages.seat.delete_confirmation')),
                                    formId: 'delete-seat-{{ $seat->id }}'
                                })"
                                class="shrink-0 rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                                {{ __('messages.seat.delete') }}
                            </button>

                            <form id="delete-seat-{{ $seat->id }}" action="{{ route('seats.destroy', $seat) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:body>

        <x-slot:pagination>
            {{ $seats->links() }}
        </x-slot:pagination>
    </x-table>
@endsection

@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.seat.title')" :description="__('messages.seat.description')" add-route="seats.create" :add-label="__('messages.seat.add')" :empty-message="__('messages.seat.empty')"
        :is-empty="$seats->isEmpty()" :colspan="5">
        <x-slot:head>
            <th class="w-[8%]">{{ __('messages.seat.number') }}</th>
            <th class="w-[32%]">{{ __('messages.seat.name') }}</th>
            <th class="w-[25%]">{{ __('messages.seat.price') }}</th>
            <th class="w-[15%]">{{ __('messages.seat.child_discount') }}</th>
            <th class="w-[20%] text-center">{{ __('messages.seat.action') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($seats as $seat)
                <tr class="row-hover">
                    <td class="truncate">
                        {{ $seats->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate font-medium text-ink" title="{{ $seat->name }}">
                        {{ $seat->name }}
                    </td>

                    <td class="truncate">
                        {{ number_format($seat->price, 0, ',', '.') }}
                    </td>

                    <td class="truncate">
                        {{ $seat->child_discount_percent }}%
                    </td>

                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('seats.edit', $seat) }}" class="btn btn-sm btn-warning shrink-0">
                                {{ __('messages.seat.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.seat.delete_title')),
                                    message: @js(__('messages.seat.delete_confirmation')),
                                    confirmColor: 'btn-danger-solid',
                                    formId: 'delete-seat-{{ $seat->id }}'
                                })"
                                class="btn btn-sm btn-danger shrink-0">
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

@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.fleet.title')" :description="__('messages.fleet.description')" add-route="fleets.create" :add-label="__('messages.fleet.add')" :is-empty="$fleets->isEmpty()"
        :empty-message="__('messages.fleet.empty')" :colspan="6">
        <x-slot:head>
            <th class="w-[6%]">{{ __('messages.fleet.number') }}</th>
            <th class="w-[16%]">{{ __('messages.fleet.code') }}</th>
            <th class="w-[20%]">{{ __('messages.fleet.name') }}</th>
            <th class="w-[18%]">{{ __('messages.fleet.type') }}</th>
            <th class="w-[20%]">{{ __('messages.fleet.plate_number') }}</th>
            <th class="w-[20%] text-center">{{ __('messages.fleet.action') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($fleets as $fleet)
                <tr class="row-hover">
                    <td class="truncate">
                        {{ $fleets->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate font-medium text-ink" title="{{ $fleet->bus_code }}">
                        {{ $fleet->bus_code }}
                    </td>

                    <td class="truncate" title="{{ $fleet->name }}">
                        {{ $fleet->name }}
                    </td>

                    <td class="truncate">
                        {{ $fleet->busType->name }}
                    </td>

                    <td class="truncate" title="{{ $fleet->plate_number }}">
                        {{ $fleet->plate_number }}
                    </td>

                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('fleets.edit', $fleet) }}" class="btn btn-sm btn-warning shrink-0">
                                {{ __('messages.fleet.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.fleet.delete_title')),
                                    message: @js(__('messages.fleet.delete_confirmation')),
                                    confirmColor: 'btn-danger-solid',
                                    formId: 'delete-fleet-{{ $fleet->id }}'
                                })"
                                class="btn btn-sm btn-danger shrink-0">
                                {{ __('messages.fleet.delete') }}
                            </button>

                            <form id="delete-fleet-{{ $fleet->id }}" action="{{ route('fleets.destroy', $fleet) }}"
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
            {{ $fleets->links() }}
        </x-slot:pagination>
    </x-table>
@endsection

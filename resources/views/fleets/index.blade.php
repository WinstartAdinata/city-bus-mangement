@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.fleet.title')" :description="__('messages.fleet.description')" add-route="fleets.create" :add-label="__('messages.fleet.add')" :is-empty="$fleets->isEmpty()"
        :empty-message="__('messages.fleet.empty')" :colspan="6">
        <x-slot name="head">
            <tr>
                <th class="w-[6%] px-6 py-4 text-left">
                    {{ __('messages.fleet.number') }}
                </th>
                <th class="w-[16%] px-6 py-4 text-left">
                    {{ __('messages.fleet.code') }}
                </th>
                <th class="w-[20%] px-6 py-4 text-left">
                    {{ __('messages.fleet.name') }}
                </th>
                <th class="w-[18%] px-6 py-4 text-left">
                    {{ __('messages.fleet.type') }}
                </th>
                <th class="w-[20%] px-6 py-4 text-left">
                    {{ __('messages.fleet.plate_number') }}
                </th>
                <th class="w-[20%] px-6 py-4 text-center">
                    {{ __('messages.fleet.action') }}
                </th>
            </tr>
        </x-slot>

        <x-slot name="body">
            @foreach ($fleets as $fleet)
                <tr class="transition hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $fleets->firstItem() + $loop->index }}
                    </td>

                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                        {{ $fleet->bus_code }}
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        <span class="block truncate" title="{{ $fleet->name }}">
                            {{ $fleet->name }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $fleet->busType->name }}
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $fleet->plate_number }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('fleets.edit', $fleet) }}"
                                class="rounded-lg bg-yellow-50 px-3 py-2 text-xs font-medium text-yellow-700 hover:bg-yellow-100">
                                {{ __('messages.fleet.edit') }}
                            </a>

                            <form id="delete-fleet-{{ $fleet->id }}" action="{{ route('fleets.destroy', $fleet) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.fleet.delete_title')),
                                    message: @js(__('messages.fleet.delete_confirmation')),
                                    formId: 'delete-fleet-{{ $fleet->id }}'
                                })"
                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-700 hover:bg-red-100">
                                {{ __('messages.fleet.delete') }}
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot>

        <x-slot name="pagination">
            {{ $fleets->links() }}
        </x-slot>
    </x-table>
@endsection

@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.route.title')" :description="__('messages.route.description')" add-route="routes.create" :add-label="__('messages.route.add')" :empty-message="__('messages.route.empty')"
        :is-empty="$routes->isEmpty()" :colspan="5">
        <x-slot:head>
            <th class="w-[6%] px-6 py-4 font-semibold">
                {{ __('messages.route.number') }}
            </th>

            <th class="w-[27%] px-6 py-4 font-semibold">
                {{ __('messages.route.origin') }}
            </th>

            <th class="w-[27%] px-6 py-4 font-semibold">
                {{ __('messages.route.destination') }}
            </th>

            <th class="w-[15%] px-6 py-4 font-semibold">
                {{ __('messages.route.distance') }}
            </th>

            <th class="w-[25%] px-6 py-4 text-center font-semibold">
                {{ __('messages.route.action') }}
            </th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($routes as $route)
                <tr class="transition hover:bg-gray-50">
                    <td class="truncate px-6 py-4">
                        {{ $routes->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate px-6 py-4 font-medium text-gray-800" title="{{ $route->origin->name }}">
                        {{ $route->origin->name }}
                    </td>

                    <td class="truncate px-6 py-4 font-medium text-gray-800" title="{{ $route->destination->name }}">
                        {{ $route->destination->name }}
                    </td>

                    <td class="truncate px-6 py-4">
                        {{ number_format($route->distance_km) }} KM
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('routes.edit', $route) }}"
                                class="shrink-0 rounded-lg bg-yellow-50 px-3 py-2 text-sm font-medium text-yellow-700 hover:bg-yellow-100">
                                {{ __('messages.route.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.route.delete_title')),
                                    message: @js(__('messages.route.delete_confirmation')),
                                    formId: 'delete-route-{{ $route->id }}'
                                })"
                                class="shrink-0 rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                                {{ __('messages.route.delete') }}
                            </button>

                            <form id="delete-route-{{ $route->id }}" action="{{ route('routes.destroy', $route) }}"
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
            {{ $routes->links() }}
        </x-slot:pagination>
    </x-table>
@endsection

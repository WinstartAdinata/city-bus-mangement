@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.route.title')" :description="__('messages.route.description')" add-route="routes.create" :add-label="__('messages.route.add')" :empty-message="__('messages.route.empty')"
        :is-empty="$routes->isEmpty()" :colspan="5">
        <x-slot:head>
            <th class="w-[6%]">{{ __('messages.route.number') }}</th>
            <th class="w-[27%]">{{ __('messages.route.origin') }}</th>
            <th class="w-[27%]">{{ __('messages.route.destination') }}</th>
            <th class="w-[15%]">{{ __('messages.route.distance') }}</th>
            <th class="w-[25%] text-center">{{ __('messages.route.action') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($routes as $route)
                <tr class="row-hover">
                    <td class="truncate">
                        {{ $routes->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate font-medium text-ink" title="{{ $route->origin->name }}">
                        {{ $route->origin->name }}
                    </td>

                    <td class="truncate font-medium text-ink" title="{{ $route->destination->name }}">
                        {{ $route->destination->name }}
                    </td>

                    <td class="truncate">
                        {{ number_format($route->distance_km) }} KM
                    </td>

                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('routes.edit', $route) }}" class="btn btn-sm btn-warning shrink-0">
                                {{ __('messages.route.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.route.delete_title')),
                                    message: @js(__('messages.route.delete_confirmation')),
                                    confirmColor: 'btn-danger-solid',
                                    formId: 'delete-route-{{ $route->id }}'
                                })"
                                class="btn btn-sm btn-danger shrink-0">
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


@extends('layouts.template')

@section('content')
    <div class="space-y-6">
        <x-table
            :title="__('messages.route.title')"
            :description="__('messages.route.description')"
            addRoute="routes.create"
            :addLabel="__('messages.route.add')"
            :isEmpty="$routes->isEmpty()"
            :emptyMessage="__('messages.route.empty')"
            :colspan="5"
        >
            <x-slot name="head">
                <th class="w-16 px-5 py-3">{{ __('messages.route.number') }}</th>
                <th class="px-5 py-3">{{ __('messages.route.origin') }}</th>
                <th class="px-5 py-3">{{ __('messages.route.destination') }}</th>
                <th class="px-5 py-3">{{ __('messages.route.distance') }}</th>
                <th class="px-5 py-3 text-center">{{ __('messages.route.action') }}</th>
            </x-slot>

            <x-slot name="body">
                @foreach ($routes as $route)
                    <tr>
                        <td class="px-5 py-4">
                            {{ $routes->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4 font-medium text-gray-800">
                            {{ $route->origin->name }}
                        </td>

                        <td class="px-5 py-4 font-medium text-gray-800">
                            {{ $route->destination->name }}
                        </td>

                        <td class="px-5 py-4">
                            {{ number_format($route->distance_km) }} km
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('routes.edit', $route) }}"
                                    class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100">
                                    {{ __('messages.route.edit') }}
                                </a>

                                <form action="{{ route('routes.destroy', $route) }}"
                                    method="POST"
                                    onsubmit="return confirm(@js(__('messages.route.delete_confirmation')))">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">
                                        {{ __('messages.route.delete') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-slot>

            <x-slot name="pagination">
                {{ $routes->links() }}
            </x-slot>
        </x-table>
    </div>
@endsection

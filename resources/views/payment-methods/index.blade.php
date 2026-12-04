@extends('layouts.template')

@section('content')
    <div class="space-y-6">
        <x-table :title="__('messages.payment_method.title')" :description="__('messages.payment_method.description_page')" addRoute="payment-methods.create" :addLabel="__('messages.payment_method.add')" :isEmpty="$paymentMethods->isEmpty()"
            :emptyMessage="__('messages.payment_method.empty')" :colspan="3">
            <x-slot name="head">
                <th class="w-16 px-5 py-3">
                    {{ __('messages.payment_method.number') }}
                </th>

                <th class="px-5 py-3">
                    {{ __('messages.payment_method.name') }}
                </th>

                <th class="px-5 py-3 text-center">
                    {{ __('messages.payment_method.status') }}
                </th>

                <th class="px-5 py-3 text-center">
                    {{ __('messages.payment_method.action') }}
                </th>
            </x-slot>

            <x-slot name="body">
                @foreach ($paymentMethods as $paymentMethod)
                    <tr>
                        <td class="px-5 py-4">
                            {{ $paymentMethods->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4 font-medium text-gray-800">
                            {{ $paymentMethod->name }}
                        </td>

                        <td class="px-5 py-4 text-center">
                            @if ($paymentMethod->status)
                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                    {{ __('messages.payment_method.active') }}
                                </span>
                            @else
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                    {{ __('messages.payment_method.inactive') }}
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('payment-methods.edit', $paymentMethod) }}"
                                    class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100">
                                    {{ __('messages.payment_method.edit') }}
                                </a>

                                <form action="{{ route('payment-methods.destroy', $paymentMethod) }}" method="POST"
                                    onsubmit="return confirm(@js(__('messages.payment_method.delete_confirmation')))">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">
                                        {{ __('messages.payment_method.delete') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-slot>

            <x-slot name="pagination">
                {{ $paymentMethods->links() }}
            </x-slot>
        </x-table>
    </div>
@endsection

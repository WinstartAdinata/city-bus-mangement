@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.payment_method.title')" :description="__('messages.payment_method.description_page')" add-route="payment-methods.create" :add-label="__('messages.payment_method.add')" :empty-message="__('messages.payment_method.empty')"
        :is-empty="$paymentMethods->isEmpty()" :colspan="4">
        <x-slot:head>
            <th class="w-[8%] px-6 py-4 font-semibold">
                {{ __('messages.payment_method.number') }}
            </th>

            <th class="w-[35%] px-6 py-4 font-semibold">
                {{ __('messages.payment_method.name') }}
            </th>

            <th class="w-[20%] px-6 py-4 font-semibold">
                {{ __('messages.payment_method.status') }}
            </th>

            <th class="w-[37%] px-6 py-4 text-center font-semibold">
                {{ __('messages.payment_method.action') }}
            </th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($paymentMethods as $paymentMethod)
                <tr class="transition hover:bg-gray-50">
                    <td class="truncate px-6 py-4">
                        {{ $paymentMethods->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate px-6 py-4 font-medium text-gray-800" title="{{ $paymentMethod->name }}">
                        {{ $paymentMethod->name }}
                    </td>

                    <td class="truncate px-6 py-4">
                        <span
                            class="inline-block max-w-full truncate rounded-full px-3 py-1 text-xs font-medium {{ $paymentMethod->status ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $paymentMethod->status ? __('messages.payment_method.active') : __('messages.payment_method.inactive') }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('payment-methods.edit', $paymentMethod) }}"
                                class="shrink-0 rounded-lg bg-yellow-50 px-3 py-2 text-sm font-medium text-yellow-700 hover:bg-yellow-100">
                                {{ __('messages.payment_method.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.payment_method.delete')),
                                    message: @js(__('messages.payment_method.delete_confirmation')),
                                    formId: 'delete-payment-method-{{ $paymentMethod->id }}'
                                })"
                                class="shrink-0 rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                                {{ __('messages.payment_method.delete') }}
                            </button>

                            <form id="delete-payment-method-{{ $paymentMethod->id }}"
                                action="{{ route('payment-methods.destroy', $paymentMethod) }}" method="POST"
                                class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:body>

        <x-slot:pagination>
            {{ $paymentMethods->links() }}
        </x-slot:pagination>
    </x-table>
@endsection

@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.payment_method.title')" :description="__('messages.payment_method.description_page')" add-route="payment-methods.create" :add-label="__('messages.payment_method.add')" :empty-message="__('messages.payment_method.empty')"
        :is-empty="$paymentMethods->isEmpty()" :colspan="4">
        <x-slot:head>
            <th class="w-[8%]">{{ __('messages.payment_method.number') }}</th>
            <th class="w-[35%]">{{ __('messages.payment_method.name') }}</th>
            <th class="w-[20%]">{{ __('messages.payment_method.status') }}</th>
            <th class="w-[37%] text-center">{{ __('messages.payment_method.action') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($paymentMethods as $paymentMethod)
                <tr class="row-hover">
                    <td class="truncate">
                        {{ $paymentMethods->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate font-medium text-ink" title="{{ $paymentMethod->name }}">
                        {{ $paymentMethod->name }}
                    </td>

                    <td class="truncate">
                        <span class="badge {{ $paymentMethod->status ? 'badge-success' : 'badge-neutral' }}">
                            {{ $paymentMethod->status ? __('messages.payment_method.active') : __('messages.payment_method.inactive') }}
                        </span>
                    </td>

                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('payment-methods.edit', $paymentMethod) }}"
                                class="btn btn-sm btn-warning shrink-0">
                                {{ __('messages.payment_method.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.payment_method.delete')),
                                    message: @js(__('messages.payment_method.delete_confirmation')),
                                    confirmColor: 'btn-danger-solid',
                                    formId: 'delete-payment-method-{{ $paymentMethod->id }}'
                                })"
                                class="btn btn-sm btn-danger shrink-0">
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

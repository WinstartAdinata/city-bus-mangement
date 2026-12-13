@props([
    'action',
    'method' => 'POST',
    'submitLabel' => 'Save',
    'cancelUrl' => null,
    'validation' => true,
    'showCancel' => true,
    'formClass' => 'space-y-5',
    'submitClass' => 'btn btn-primary px-5',
    'actionsClass' => 'flex justify-end gap-3 border-t border-line pt-5',
])

@php
    $isGet = strtoupper($method) === 'GET';
    $serverErrors = collect($errors->getMessages())->map(fn($messages) => $messages[0]);
@endphp

<form action="{{ $action }}" method="{{ $isGet ? 'GET' : 'POST' }}"
    @if ($validation) x-data="formValidation(@js(__('messages.validation')), @js($serverErrors))"
        @submit="submit($event)" @input="onInput($event)" @change="onChange($event)" novalidate @endif
    {{ $attributes->merge(['class' => $formClass]) }}>
    @unless ($isGet)
        @csrf

        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif
    @endunless

    {{ $slot }}

    {{-- Slot "actions" mengganti tombol bawaan --}}
    @isset($actions)
        {{ $actions }}
    @else
        <div class="{{ $actionsClass }}">
            @if ($showCancel)
                <a href="{{ $cancelUrl ?? url()->previous() }}" class="btn btn-secondary px-5">
                    {{ __('messages.menu.cancel') }}
                </a>
            @endif

            <button type="submit" class="{{ $submitClass }}">
                {{ $submitLabel }}
            </button>
        </div>
    @endisset
</form>

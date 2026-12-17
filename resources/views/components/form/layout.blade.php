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
    'submitDisabled' => false,
    'cancelLabel' => null,
    'confirm' => true,
    'confirmEntity' => null,
    'confirmTitle' => null,
    'confirmMessage' => null,
    'confirmText' => null,
    'cancelText' => null,
    'confirmColor' => 'btn-primary',
])

@php
    $isGet = strtoupper($method) === 'GET';
    $kind = strtoupper($method) === 'POST' ? 'create' : 'update';
    $entity = $confirmEntity ?? __('messages.confirm.entity_default');
    $serverErrors = collect($errors->getMessages())->map(fn($messages) => $messages[0]);

    $confirmation =
        $confirm && $validation && !$isGet
            ? [
                'title' => $confirmTitle ?? __("messages.confirm.{$kind}_title", ['entity' => $entity]),
                'message' => $confirmMessage ?? __("messages.confirm.{$kind}_message"),
                'confirmText' => $confirmText ?? __('messages.confirm.confirm_button'),
                'cancelText' => $cancelText ?? __('messages.menu.cancel'),
                'confirmColor' => $confirmColor,
            ]
            : null;
@endphp

<form action="{{ $action }}" method="{{ $isGet ? 'GET' : 'POST' }}"
    @if ($validation) x-data="formValidation(@js(__('messages.validation')), @js($serverErrors), @js($confirmation))"
        @submit="submit($event)" @input="onInput($event)" @change="onChange($event)" novalidate @endif
    {{ $attributes->merge(['class' => $formClass]) }}>
    @unless ($isGet)
        @csrf

        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif
    @endunless

    {{ $slot }}

    @isset($actions)
        {{ $actions }}
    @else
        <div class="{{ $actionsClass }}">
            @if ($showCancel)
                <a href="{{ $cancelUrl ?? url()->previous() }}" class="btn btn-secondary px-5">
                    {{ $cancelLabel ?? __('messages.menu.cancel') }}
                </a>
            @endif

            <button type="submit" class="{{ $submitClass }}" @disabled($submitDisabled)>
                {{ $submitLabel }}
            </button>
        </div>
    @endisset
</form>

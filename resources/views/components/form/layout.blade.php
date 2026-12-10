@props(['action', 'method' => 'POST', 'submitLabel' => 'Save', 'cancelUrl' => null, 'validation' => true])

<form action="{{ $action }}" method="POST"
    @if ($validation) x-data="formValidation(@js(__('messages.validation')))" @endif
    {{ $attributes->merge(['class' => 'space-y-5']) }}>
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    {{ $slot }}

    <div class="flex justify-end gap-3 border-t border-line pt-5">
        <a href="{{ $cancelUrl ?? url()->previous() }}" class="btn btn-secondary px-5">
            {{ __('messages.menu.cancel') }}
        </a>

        <button type="submit" class="btn btn-primary px-5">
            {{ $submitLabel }}
        </button>
    </div>
</form>

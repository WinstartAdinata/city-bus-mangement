@props(['action', 'method' => 'POST', 'submitLabel' => 'Save', 'cancelUrl' => null, 'validation' => true])

<form action="{{ $action }}" method="POST"
    @if ($validation) x-data="formValidation(@js(__('messages.validation')))" @endif
    {{ $attributes->merge(['class' => 'space-y-5']) }}>
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    {{ $slot }}

    <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">
        <a href="{{ $cancelUrl ?? url()->previous() }}"
            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
            {{ __('messages.menu.cancel') }}
        </a>

        <button type="submit"
            class="rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-900">
            {{ $submitLabel }}
        </button>
    </div>
</form>

<nav class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-line bg-surface px-6">

    {{-- Left Section --}}
    <div class="flex min-w-0 items-center gap-4">

        <button type="button" @click="sidebarOpen = !sidebarOpen"
            class="shrink-0 rounded-lg p-2 text-body transition hover:bg-surface-sunken hover:text-primary"
            :title="sidebarOpen ? 'Close sidebar' : 'Open sidebar'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <img src="{{ asset('images/banner.png') }}" alt="City Bus Management"
            class="h-14 w-auto shrink-0 object-contain">

    </div>

    {{-- Right Section --}}
    <div class="flex shrink-0 items-center gap-6">

        {{-- Language Switcher --}}
        <x-language-switcher class="shrink-0" />

        {{-- User Information --}}
        <div class="flex min-w-0 items-center gap-3 text-sm">

            <span
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-soft-hover font-semibold text-primary">
                {{ strtoupper(substr(auth()->user()->firstname, 0, 1) . substr(auth()->user()->lastname, 0, 1)) }}
            </span>

            <span class="max-w-40 truncate font-medium text-body">
                {{ auth()->user()->username }}
            </span>

        </div>

        <span class="h-6 w-px shrink-0 bg-line"></span>

        <button type="button"
            @click="$dispatch('open-confirmation', {
                title: @js(__('messages.menu.logout_title')),
                message: @js(__('messages.menu.logout_confirmation')),
                confirmText: @js(__('messages.menu.logout')),
                cancelText: @js(__('messages.menu.cancel')),
                confirmColor: 'btn-danger-solid',
                formId: 'logout-form'
            })"
            title="{{ __('messages.menu.logout') }}" aria-label="{{ __('messages.menu.logout') }}"
            class="flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-body transition hover:bg-surface-sunken hover:text-red-600">
            <x-dynamic-component component="lucide-log-out" class="h-5 w-5 shrink-0" />

            <span class="hidden sm:inline">{{ __('messages.menu.logout') }}</span>
        </button>

    </div>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>

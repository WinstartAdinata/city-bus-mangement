@php
    $userRole = auth()->user()->role->name;
@endphp

<aside :class="sidebarOpen ? 'w-60 translate-x-0' : 'w-0 -translate-x-full'"
    class="fixed bottom-0 left-0 top-16 z-30 overflow-y-auto bg-blue-950 text-white transition-all duration-300 ease-in-out">
    <nav class="w-60 space-y-1 px-3 py-5">

        @foreach (config('menu') as $menu)
            @if (in_array($userRole, $menu['roles'] ?? []))
                @if ($menu['route'] === 'logout')
                    <button type="button"
                        @click="$dispatch('open-confirmation', {
                            title: @js(__('messages.menu.logout_title')),
                            message: @js(__('messages.menu.logout_confirmation')),
                            confirmText: @js(__('messages.menu.logout')),
                            cancelText: @js(__('messages.menu.cancel')),
                            confirmColor: 'bg-red-600 hover:bg-red-700',
                            formId: 'logout-form'
                        })"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-blue-100 transition hover:bg-blue-900">

                        <span class="w-5 text-center">
                            {{ $menu['icon'] }}
                        </span>

                        <span>{{ __($menu['label']) }}</span>
                    </button>
                @else
                    <a href="{{ route($menu['route']) }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                            {{ request()->routeIs($menu['route']) ? 'bg-white font-semibold text-blue-950' : 'text-blue-100 hover:bg-blue-900' }}">

                        <span class="w-5 text-center">
                            {{ $menu['icon'] }}
                        </span>

                        <span>{{ __($menu['label']) }}</span>
                    </a>
                @endif
            @endif
        @endforeach

    </nav>
</aside>

{{-- Logout Form --}}
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>

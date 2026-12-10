@php
    $userRole = auth()->user()->role->name;
@endphp

<aside :class="sidebarOpen ? 'w-60 translate-x-0' : 'w-0 -translate-x-full'"
    class="fixed bottom-0 left-0 top-16 z-30 overflow-y-auto bg-primary text-white transition-all duration-300 ease-in-out">
    <nav class="w-60 space-y-1 px-3 py-5">
        @foreach (config('menu') as $menu)
            @if (in_array($userRole, $menu['roles'] ?? []))
                @php
                    $isLogout = $menu['route'] === 'logout';
                    $isActive = request()->routeIs($menu['route']);
                @endphp

                @if ($isLogout)
                    <button type="button"
                        @click="$dispatch('open-confirmation', {
                            title: @js(__('messages.menu.logout_title')),
                            message: @js(__('messages.menu.logout_confirmation')),
                            confirmText: @js(__('messages.menu.logout')),
                            cancelText: @js(__('messages.menu.cancel')),
                            confirmColor: 'btn-danger-solid',
                            formId: 'logout-form'
                        })"
                        class="nav-link">
                        <x-dynamic-component :component="'lucide-' . $menu['icon']" class="h-5 w-5 shrink-0" />

                        <span>{{ __($menu['label']) }}</span>
                    </button>
                @else
                    <a href="{{ route($menu['route']) }}" class="nav-link {{ $isActive ? 'nav-link-active' : '' }}">
                        <x-dynamic-component :component="'lucide-' . $menu['icon']" class="h-5 w-5 shrink-0" />

                        <span>{{ __($menu['label']) }}</span>
                    </a>
                @endif
            @endif
        @endforeach
    </nav>
</aside>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>

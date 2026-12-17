@php
    $userRole = auth()->user()->role->name;
@endphp

<aside :class="sidebarOpen ? 'w-60 translate-x-0' : 'w-0 -translate-x-full'"
    class="fixed bottom-0 left-0 top-16 z-30 overflow-y-auto bg-primary text-white transition-all duration-300 ease-in-out">
    <nav class="w-60 space-y-1 px-3 py-5">
        @foreach (config('menu') as $menu)
            @if (in_array($userRole, $menu['roles'] ?? []))
                @php
                    $isActive = request()->routeIs($menu['route']);
                @endphp

                <a href="{{ route($menu['route']) }}" class="nav-link {{ $isActive ? 'nav-link-active' : '' }}">
                    <x-dynamic-component :component="'lucide-' . $menu['icon']" class="h-5 w-5 shrink-0" />

                    <span>{{ __($menu['label']) }}</span>
                </a>
            @endif
        @endforeach
    </nav>
</aside>

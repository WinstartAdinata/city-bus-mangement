<aside :class="sidebarOpen ? 'w-60' : 'w-0'"
    class="min-h-full shrink-0 overflow-hidden bg-blue-950 text-white transition-all duration-300 ease-in-out">
    <nav class="w-60 space-y-1 px-3 py-5">

        @foreach (config('menu') as $menu)
            <a href="#"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                    {{ request()->routeIs($menu['route']) ? 'bg-white font-semibold text-blue-950' : 'text-blue-100 hover:bg-blue-900' }}">
                <span class="w-5 text-center">
                    {{ $menu['icon'] }}
                </span>

                <span>{{ $menu['label'] }}</span>
            </a>
        @endforeach

    </nav>
</aside>

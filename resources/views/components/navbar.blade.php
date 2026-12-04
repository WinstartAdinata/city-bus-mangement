<nav class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-6">

    {{-- Sidebar Toggle --}}
    <button type="button" @click="sidebarOpen = !sidebarOpen"
        class="rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 hover:text-blue-900"
        :title="sidebarOpen ? 'Close sidebar' : 'Open sidebar'">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <div class="flex items-center gap-6">

        {{-- Language Switcher --}}
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('language.switch', ['locale' => 'en']) }}"
                class="{{ app()->getLocale() === 'en' ? 'font-semibold text-blue-900' : 'text-gray-500 hover:text-blue-900' }}">
                EN
            </a>

            <span class="text-gray-300">|</span>

            <a href="{{ route('language.switch', ['locale' => 'id']) }}"
                class="{{ app()->getLocale() === 'id' ? 'font-semibold text-blue-900' : 'text-gray-500 hover:text-blue-900' }}">
                ID
            </a>
        </div>

        {{-- User Information --}}
        <div class="flex items-center gap-3 text-sm">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-900">
                {{ strtoupper(substr(auth()->user()->firstname, 0, 1) . substr(auth()->user()->lastname, 0, 1)) }}
            </span>

            <span class="font-medium text-gray-700">
                {{ auth()->user()->firstname }} {{ auth()->user()->lastname }}
            </span>
        </div>

    </div>
</nav>

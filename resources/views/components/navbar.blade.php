<nav class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-6">

    {{-- Left Section --}}
    <div class="flex min-w-0 items-center gap-4">

        <button type="button" @click="sidebarOpen = !sidebarOpen"
            class="shrink-0 rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 hover:text-blue-900"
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
        <div class="flex shrink-0 items-center gap-2 text-sm">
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
        <div class="flex min-w-0 items-center gap-3 text-sm">

            <span
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-900">
                {{ strtoupper(substr(auth()->user()->firstname, 0, 1) . substr(auth()->user()->lastname, 0, 1)) }}
            </span>

            <span class="max-w-40 truncate font-medium text-gray-700">
                {{ auth()->user()->username }}
            </span>

        </div>

    </div>
</nav>

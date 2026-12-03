<nav class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-6">
    <div class="flex items-center gap-4">

        <button @click="sidebarOpen = !sidebarOpen"
            class="rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 hover:text-blue-900"
            :title="sidebarOpen ? 'Close sidebar' : 'Open sidebar'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <a href="{{ url('/dashboard') }}" class="flex items-center">
            <img src="{{ asset('images/banner.png') }}" alt="CityBus CBM" class="h-16 w-auto object-contain">
        </a>

    </div>

    <div class="flex items-center gap-5">

        <div class="flex items-center gap-2 text-sm">
            <a href="#" class="font-semibold text-blue-900">EN</a>
            <span class="text-gray-300">|</span>
            <a href="#" class="text-gray-500 hover:text-blue-900">ID</a>
        </div>

        <div x-data="{ profileOpen: false }" class="relative">

            <button @click="profileOpen = !profileOpen"
                class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm transition hover:bg-gray-100">
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-900">
                    JD
                </span>

                <span class="font-medium">John Doe</span>

                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                </svg>
            </button>

            <div x-cloak x-show="profileOpen" @click.outside="profileOpen = false" x-transition
                class="absolute right-0 mt-2 w-48 rounded-lg border border-gray-200 bg-white py-2 shadow-lg">
                <a href="{{ url('/change-password') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
                    Change Password
                </a>

                <div class="my-1 border-t border-gray-100"></div>

                <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                    Logout
                </a>
            </div>

        </div>

    </div>

</nav>

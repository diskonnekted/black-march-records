<nav x-data="{ open: false }" class="bg-[#0c0c0c] border-b border-[#1a1a1a]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="font-esoteric text-sm tracking-widest text-[#c5a455] hover:glow-text-gold font-bold">
                        BLACK MARCH
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center text-xs uppercase font-esoteric tracking-wider">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-gray-300 hover:text-white transition duration-150 ease-in-out {{ request()->routeIs('admin.dashboard') ? 'border-[#8b0000] text-white font-bold' : 'border-transparent hover:border-gray-700' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-gray-300 hover:text-white transition duration-150 ease-in-out {{ request()->routeIs('admin.products.*') ? 'border-[#8b0000] text-white font-bold' : 'border-transparent hover:border-gray-700' }}">
                        Products
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-gray-300 hover:text-white transition duration-150 ease-in-out {{ request()->routeIs('admin.categories.*') ? 'border-[#8b0000] text-white font-bold' : 'border-transparent hover:border-gray-700' }}">
                        Categories
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-gray-300 hover:text-white transition duration-150 ease-in-out {{ request()->routeIs('admin.orders.*') ? 'border-[#8b0000] text-white font-bold' : 'border-transparent hover:border-gray-700' }}">
                        Orders
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-gray-300 hover:text-white transition duration-150 ease-in-out {{ request()->routeIs('admin.settings.*') ? 'border-[#8b0000] text-white font-bold' : 'border-transparent hover:border-gray-700' }}">
                        Settings
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-[#2a2a2a] text-xs uppercase font-esoteric rounded text-gray-400 bg-transparent hover:text-white focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded overflow-hidden">
                            <x-dropdown-link :href="route('profile.edit')" class="text-gray-400 hover:text-white hover:bg-[#8b0000]/10 text-xs">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        class="text-gray-400 hover:text-white hover:bg-[#8b0000]/10 text-xs"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-[#1a1a1a] focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0d0d0d] border-t border-[#1a1a1a]">
        <div class="pt-2 pb-3 space-y-1 text-xs font-esoteric">
            <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-gray-400 hover:text-white hover:bg-[#141414]">
                Dashboard
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')" class="text-gray-400 hover:text-white hover:bg-[#141414]">
                Products
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" class="text-gray-400 hover:text-white hover:bg-[#141414]">
                Categories
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" class="text-gray-400 hover:text-white hover:bg-[#141414]">
                Orders
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" class="text-gray-400 hover:text-white hover:bg-[#141414]">
                Settings
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-[#1a1a1a] text-xs font-esoteric">
            <div class="px-4">
                <div class="font-medium text-sm text-gray-300">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-400 hover:text-white hover:bg-[#141414]">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            class="text-gray-400 hover:text-white hover:bg-[#141414]"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

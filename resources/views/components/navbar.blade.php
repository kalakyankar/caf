<nav class="bg-white shadow-md sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a wire:navigate href="/" class="flex items-center space-x-2">
                    <span class="text-2xl">☕</span>
                    <span class="text-xl font-bold text-amber-900">Cafexplore</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-6">
                <a wire:navigate href="/" class="text-gray-700 hover:text-amber-600 font-medium transition">
                    Beranda
                </a>
                <a wire:navigate href="/collections" class="text-gray-700 hover:text-amber-600 font-medium transition">
                    Koleksi
                </a>

                @auth
    <a wire:navigate href="/bookmarks" class="text-gray-700 hover:text-amber-600 font-medium transition flex items-center gap-2">
        <span>Bookmark</span>
        @if(auth()->user()->bookmarks()->count() > 0)
            <span class="bg-amber-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                {{ auth()->user()->bookmarks()->count() }}
            </span>
        @endif
    </a>
                    @if(auth()->user()->isAdmin())
                        <a wire:navigate href="/admin/dashboard" class="text-gray-700 hover:text-amber-600 font-medium transition">
                            Admin
                        </a>
                    @endif

                    <!-- User Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-amber-600 transition">
                            <div class="w-8 h-8 bg-amber-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="font-medium">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div 
                            x-show="open" 
                            @click.away="open = false"
                            x-cloak
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-gray-200"
                        >
                            <a wire:navigate href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Profil Saya
                            </a>
                            <div class="border-t border-gray-200 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a wire:navigate href="{{ route('login') }}" class="text-gray-700 hover:text-amber-600 font-medium transition">
                        Masuk
                    </a>
                    <a wire:navigate href="{{ route('register') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-medium transition">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button 
                    @click="$dispatch('toggle-mobile-menu')"
                    class="text-gray-700 hover:text-amber-600"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div 
        x-data="{ open: false }"
        @toggle-mobile-menu.window="open = !open"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="md:hidden border-t border-gray-200"
    >
        <div class="px-4 py-4 space-y-3">
            <a wire:navigate href="/" class="block text-gray-700 hover:text-amber-600 font-medium py-2">
                Beranda
            </a>
            <a wire:navigate href="/collections" class="block text-gray-700 hover:text-amber-600 font-medium py-2">
                Koleksi
            </a>

            @auth
<a wire:navigate href="/bookmarks" class="block text-gray-700 hover:text-amber-600 font-medium py-2 flex items-center justify-between">
    <span>Bookmark</span>
    @if(auth()->user()->bookmarks()->count() > 0)
        <span class="bg-amber-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
            {{ auth()->user()->bookmarks()->count() }}
        </span>
    @endif
</a>
                @if(auth()->user()->isAdmin())
                    <a wire:navigate href="/admin/dashboard" class="block text-gray-700 hover:text-amber-600 font-medium py-2">
                        Admin
                    </a>
                @endif

                <div class="border-t border-gray-200 my-2"></div>

                <a wire:navigate href="/profile" class="block text-gray-700 hover:text-amber-600 font-medium py-2">
                    Profil Saya
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="block w-full text-left text-red-600 hover:text-red-700 font-medium py-2">
                        Keluar
                    </button>
                </form>
            @else
                <a wire:navigate href="{{ route('login') }}" class="block text-gray-700 hover:text-amber-600 font-medium py-2">
                    Masuk
                </a>
                <a wire:navigate href="{{ route('register') }}" class="block bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-medium text-center">
                    Daftar
                </a>
            @endauth
        </div>
    </div>
</nav>
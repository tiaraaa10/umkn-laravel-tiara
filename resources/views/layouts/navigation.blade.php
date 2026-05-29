<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            {{-- LEFT --}}
            <div class="flex">

                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                {{-- MENU USER --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        {{ __('Beranda') }}
                    </x-nav-link>

                    <x-nav-link :href="route('halaman.game')" :active="request()->routeIs('halaman.game')">
                        🎮 {{ __('Game Vouchers') }}
                    </x-nav-link>

                    <x-nav-link :href="route('halaman.produk')" :active="request()->routeIs('halaman.produk')">
                        🛍️ {{ __('Produk Premium') }}
                    </x-nav-link>

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-5">

                <a href="{{ route('cart.index') }}"
                    class="relative p-2 text-gray-500 hover:text-gray-700 transition">

                    🛒

                    <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold text-white bg-red-600 rounded-full">
                        {{ count((array) session('cart')) }}
                    </span>

                </a>

                @auth

                    <x-dropdown align="right" width="48">

                        <x-slot name="trigger">

                            <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md hover:text-gray-700">

                                {{ Auth::user()->nama }}

                            </button>

                        </x-slot>

                        <x-slot name="content">

                            <x-dropdown-link :href="route('dashboard')">
                                ✨ Dashboard
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('profile.edit')">
                                👤 Profile
                            </x-dropdown-link>

                            <hr class="my-1">

                            <form method="POST"
                                action="{{ route('logout') }}">

                                @csrf

                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault();
                                    this.closest('form').submit();"
                                    class="text-red-600">

                                    Logout

                                </x-dropdown-link>

                            </form>

                        </x-slot>

                    </x-dropdown>

                @else

                    <a href="{{ route('login') }}"
                        class="text-sm">

                        Masuk

                    </a>

                    <a href="{{ route('register') }}"
                        class="text-sm px-4 py-2 bg-black text-white rounded-full">

                        Daftar

                    </a>

                @endauth

            </div>

            {{-- MOBILE --}}
            <div class="-me-2 flex items-center sm:hidden">

                <button @click="open = ! open"
                    class="p-2">

                    ☰

                </button>

            </div>

        </div>

    </div>

    {{-- MOBILE MENU --}}
    <div :class="{'block': open, 'hidden': ! open}"
        class="hidden sm:hidden border-t bg-white">

        <x-responsive-nav-link :href="route('home')">
            Beranda
        </x-responsive-nav-link>

        <x-responsive-nav-link :href="route('halaman.game')">
            Game
        </x-responsive-nav-link>

        <x-responsive-nav-link :href="route('halaman.produk')">
            Produk
        </x-responsive-nav-link>

    </div>

</nav>
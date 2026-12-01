<nav x-data="{ open: false }" class="bg-white border-b border-neutral-100 sticky top-0 z-40">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img src="{{ asset('images/logo.svg') }}" alt="StayNest" class="h-8 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        {{ __('Beranda') }}
                    </x-nav-link>
                    <x-nav-link :href="route('unit.index')" :active="request()->routeIs('unit.*')">
                        {{ __('Daftar Kontrakan') }}
                    </x-nav-link>
                    @auth
                        @if (auth()->user()->role === 'penyewa')
                            <x-nav-link :href="route('pengajuan-sewa.index')" :active="request()->routeIs('pengajuan-sewa.*')">
                                {{ __('Riwayat Sewa') }}
                            </x-nav-link>
                            <x-nav-link :href="route('booking-survey.index')" :active="request()->routeIs('booking-survey.*')">
                                {{ __('Booking Survey') }}
                            </x-nav-link>
                        @endif
                        @if (auth()->user()->role === 'pemilik')
                            <x-nav-link :href="route('dashboard-pemilik.index')" :active="request()->routeIs('dashboard-pemilik.*')">
                                {{ __('Dashboard Pemilik') }}
                            </x-nav-link>
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <x-nav-link :href="route('dashboard-admin.index')" :active="request()->routeIs('dashboard-admin.*')">
                                {{ __('Dashboard Admin') }}
                            </x-nav-link>
                            <x-nav-link :href="route('kelola.penyewa.index')" :active="request()->routeIs('kelola.*')">
                                {{ __('Kelola') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-neutral-500 bg-white hover:text-neutral-900 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil') }}
                            </x-dropdown-link>
                            @if (auth()->user()->role === 'penyewa')
                                <x-dropdown-link :href="route('pengajuan-sewa.index')">
                                    {{ __('Riwayat Sewa') }}
                                </x-dropdown-link>
                            @endif
                            @if (auth()->user()->role === 'pemilik')
                                <x-dropdown-link :href="route('dashboard-pemilik.index')">
                                    {{ __('Dashboard Pemilik') }}
                                </x-dropdown-link>
                            @endif
                            @if (auth()->user()->role === 'admin')
                                <x-dropdown-link :href="route('dashboard-admin.index')">
                                    {{ __('Dashboard Admin') }}
                                </x-dropdown-link>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Logout') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-neutral-500 hover:text-primary px-3 py-2">Login</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-primary hover:bg-primary-light rounded-md px-4 py-2">Register</a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-neutral-500 hover:text-neutral-900 hover:bg-neutral-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Beranda') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('unit.index')" :active="request()->routeIs('unit.*')">
                {{ __('Daftar Kontrakan') }}
            </x-responsive-nav-link>
            @auth
                @if (auth()->user()->role === 'penyewa')
                    <x-responsive-nav-link :href="route('pengajuan-sewa.index')">
                        {{ __('Riwayat Sewa') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('booking-survey.index')">
                        {{ __('Booking Survey') }}
                    </x-responsive-nav-link>
                @endif
                @if (auth()->user()->role === 'pemilik')
                    <x-responsive-nav-link :href="route('dashboard-pemilik.index')">
                        {{ __('Dashboard Pemilik') }}
                    </x-responsive-nav-link>
                @endif
                @if (auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('dashboard-admin.index')">
                        {{ __('Dashboard Admin') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('kelola.penyewa.index')">
                        {{ __('Kelola') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <div class="pt-4 pb-1 border-t border-neutral-100">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-neutral-900">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-neutral-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profil') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Logout') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('login')">{{ __('Login') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">{{ __('Register') }}</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>

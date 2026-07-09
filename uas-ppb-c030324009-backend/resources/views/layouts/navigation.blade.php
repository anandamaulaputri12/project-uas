<nav x-data="{ open: false }" class="bg-white/85 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 sm:h-20">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-pink-600 via-purple-600 to-pink-500 flex items-center justify-center shadow-md shadow-pink-100">
                            <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <span class="font-extrabold text-slate-900 tracking-tight text-base sm:text-lg">Portal Pelatihan</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex sm:gap-2">
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-pink-50 text-pink-700' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-50' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('peserta.index') }}" 
                           class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('peserta.*') ? 'bg-pink-50 text-pink-700' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-50' }}">
                            Kelola Peserta
                        </a>

                        <a href="{{ route('profile.edit') }}" 
                           class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('profile.edit') ? 'bg-pink-50 text-pink-700' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-50' }}">
                            Sandi Admin
                        </a>
                    @elseif(auth()->user()->role === 'peserta')
                        <a href="{{ route('peserta.dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('peserta.dashboard') ? 'bg-pink-50 text-pink-700' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-50' }}">
                            Katalog Pelatihan
                        </a>
                        
                        <a href="{{ route('peserta.profil.show') }}" 
                           class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('peserta.profil.show') ? 'bg-pink-50 text-pink-700' : 'text-slate-600 hover:text-slate-950 hover:bg-slate-50' }}">
                            Profil Pribadi
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-xl focus:outline-none transition duration-150 ease-in-out cursor-pointer">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if(auth()->user()->role === 'peserta')
                                <x-dropdown-link :href="route('peserta.profil.show')" class="font-semibold text-slate-700">
                                    Profil Pribadi
                                </x-dropdown-link>
                            @else
                                <x-dropdown-link :href="route('profile.edit')" class="font-semibold text-slate-700">
                                    Ubah Profil
                                </x-dropdown-link>
                            @endif

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="font-semibold text-red-600 hover:text-red-700 hover:bg-red-50">
                                    Keluar (Logout)
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1 px-3">
            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl font-bold">
                    Dashboard
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('peserta.index')" :active="request()->routeIs('peserta.*')" class="rounded-xl font-bold">
                    Kelola Peserta
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')" class="rounded-xl font-bold">
                    Sandi Admin
                </x-responsive-nav-link>
            @elseif(auth()->user()->role === 'peserta')
                <x-responsive-nav-link :href="route('peserta.dashboard')" :active="request()->routeIs('peserta.dashboard')" class="rounded-xl font-bold">
                    Katalog Pelatihan
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('peserta.profil.show')" :active="request()->routeIs('peserta.profil.show')" class="rounded-xl font-bold">
                    Profil Pribadi
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-slate-100 bg-slate-50/50 px-4">
            <div>
                <div class="font-extrabold text-slate-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-slate-500 mt-0.5">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-4 space-y-1">
                @if(auth()->user()->role === 'peserta')
                    <x-responsive-nav-link :href="route('peserta.profil.show')" class="rounded-xl font-semibold text-slate-700">
                        Profil Pribadi
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl font-semibold text-slate-700">
                        Ubah Profil
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="rounded-xl font-semibold text-red-600 hover:text-red-700 hover:bg-red-50">
                        Logout (Keluar)
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>


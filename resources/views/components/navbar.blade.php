<div class="fixed top-0 w-full z-40 h-16 bg-slate-900/90 backdrop-blur-sm shadow-xl border-b border-emerald-700/30"
     x-data="{ userMenuOpen: false, notificationOpen: false, searchOpen: false }">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <button @click="sidebarOpen = !sidebarOpen"
                        class="md:hidden -ml-2 mr-3 p-2 rounded-md text-emerald-200 hover:text-white hover:bg-emerald-700/50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500 transition-colors duration-300">
                    <span class="sr-only">Buka sidebar</span> {{-- Accessibility --}}
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-white tracking-tight">@yield('page_title', 'Dashboard')</h1>
                    <nav class="hidden md:flex ml-6 space-x-2 items-center text-sm font-medium">
                        <a href="/dashboard" class="text-emerald-300 hover:text-emerald-100 transition-colors duration-200">Home</a>
                        <span class="text-slate-500">/</span>
                        <span class="text-emerald-500">@yield('page_title', 'Dashboard')</span>
                    </nav>
                </div>
            </div>

            <div class="flex items-center space-x-3 md:space-x-4">
                <button @click="searchOpen = !searchOpen"
                        class="md:hidden p-2 rounded-md text-emerald-200 hover:text-white hover:bg-emerald-700/50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500 transition-colors duration-300">
                    <span class="sr-only">Cari</span> {{-- Accessibility --}}
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                <div class="hidden md:block relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" placeholder="Cari..."
                           class="block w-full pl-10 pr-3 py-2 border border-emerald-600/50 rounded-md leading-5 bg-slate-800 text-white placeholder-emerald-400 focus:outline-none focus:placeholder-emerald-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition-all duration-300 hover:border-emerald-500">
                </div>

                <div x-cloak
                     x-show="searchOpen"
                     @click.away="searchOpen = false"
                     x-transition.opacity
                     class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-40 flex items-start justify-center p-4 md:hidden"
                >
                    <div class="w-full max-w-md relative mt-12" @click.stop=""> 
                        <input type="text" placeholder="Cari..."
                               class="block w-full pl-10 pr-3 py-3 border border-emerald-600/50 rounded-lg leading-6 bg-slate-800 text-white placeholder-emerald-400 focus:outline-none focus:placeholder-emerald-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-base">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-6 w-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button @click="searchOpen = false" class="absolute top-3 right-3 text-emerald-300 hover:text-white">
                            <span class="sr-only">Tutup pencarian</span> {{-- Accessibility --}}
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="relative">
                    <button @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center rounded-full focus:outline-none focus:ring-2 focus:ring-emerald-500 transform transition-transform duration-200 hover:scale-105">
                        <span class="sr-only">Buka menu pengguna</span> {{-- Accessibility --}}
                        <img class="w-10 h-10 rounded-full" src="{{ asset('assets/blank.png') }}"
                             alt="Profile">
                    </button>

                    <div x-cloak
                         x-show="userMenuOpen"
                         @click.away="userMenuOpen = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="origin-top-right absolute right-0 mt-2 w-56 rounded-lg shadow-xl bg-slate-800 ring-1 ring-black ring-opacity-10 focus:outline-none z-50">
                        <div class="py-1">
                            <div class="px-4 py-3 text-sm text-white border-b border-slate-700">
                                @auth
                                    <p class="font-bold">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ auth()->user()->email }}</p>
                                @else
                                    <p class="font-bold">Guest User</p>
                                    <p class="text-xs text-slate-400 mt-0.5">guest@example.com</p>
                                @endauth
                            </div>
                            @auth
                                @if(auth()->user()->hasRole(['Admin', 'HRD']))
                                    <a href="{{ url('/admin') }}" class="block px-4 py-2 text-sm text-slate-200 hover:bg-slate-700 transition-colors duration-200">
                                        Kembali ke Panel Admin
                                    </a>
                                @endif
                            @endauth
                            <div class="border-t border-slate-700"></div>
                           <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="block px-4 py-2 text-sm text-red-400 hover:bg-slate-700 rounded-b-lg transition-colors duration-200">
                                Logout
                            </a>
                        </div>
                         <form action="{{ filament()->getLogoutUrl() }}" method="post" id="logout-form" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
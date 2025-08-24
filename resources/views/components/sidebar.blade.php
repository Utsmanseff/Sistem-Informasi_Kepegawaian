{{-- resources/views/components/sidebar.blade.php --}}
<div x-cloak
     x-show="sidebarOpen"
     class="fixed inset-0 flex z-40 md:hidden"
     role="dialog"
     aria-modal="true"
>
    <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm"
         @click="sidebarOpen = false"
         x-transition:opacity
    ></div>

    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-in-out duration-300 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }"
         class="fixed top-16 left-0 z-30 w-64 h-full bg-slate-800 text-white p-4 overflow-y-auto md:translate-x-0 md:static">
        <div class="absolute top-0 right-0 -mr-12 pt-2">
            <button @click="sidebarOpen = false"
                    class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500 bg-slate-800/50 hover:bg-slate-700/50 transition-colors duration-300"
            >
                <span class="sr-only">Tutup sidebar</span>
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="flex items-center h-16 flex-shrink-0 px-4 bg-gradient-to-r from-slate-900 to-emerald-900/80 border-b border-emerald-700/30 backdrop-blur-sm relative z-10">
            <div class="flex items-center group">
                <div class="flex-shrink-0 relative">
                    <div class="h-10 w-10 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:rotate-3">
                        <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 001.414 1.414L2 12.414V17a1 1 0 001 1h14a1 1 0 001-1v-4.586l.293.293a1 1 0 001.414-1.414l-9-9z"></path>
                        </svg>
                    </div>
                    <div class="absolute -top-1 -right-1 w-4 h-4 bg-emerald-400 rounded-full animate-pulse"></div>
                </div>
                <div class="ml-3">
                    <h1 class="text-lg font-bold text-white tracking-tight">BPN Dashboard</h1>
                    <p class="text-xs text-emerald-200/80 font-medium">Sistem Informasi</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-6 space-y-2 relative z-10 overflow-y-auto">
            {{-- Dashboard Absen --}}
            @php $isDashboardActive = request()->is('dashboard'); @endphp
            <a href="/dashboard" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isDashboardActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isDashboardActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isDashboardActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Dashboard Absen</span>
                </div>
                @if ($isDashboardActive)
                    <div class="ml-auto">
                        <div class="w-2 h-2 bg-emerald-300 rounded-full animate-pulse"></div>
                    </div>
                @endif
            </a>

            {{-- Riwayat Absen --}}
            @php $isRiwayatActive = request()->is('riwayat-absensi'); @endphp
            <a href="/riwayat-absensi" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isRiwayatActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isRiwayatActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isRiwayatActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Riwayat Absen</span>
                </div>
                @if (!$isRiwayatActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>

            {{-- Permohonan Cuti --}}
            @php $isCutiActive = request()->is('permohonan-cuti'); @endphp
            <a href="/permohonan-cuti" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isCutiActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isCutiActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isCutiActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Permohonan Cuti</span>
                </div>
                @if (!$isCutiActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>

            {{-- Ajukan Lembur --}}
            @php $isLemburActive = request()->is('pengajuan-lembur'); @endphp
            <a href="/pengajuan-lembur" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isLemburActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isLemburActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isLemburActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Ajukan Lembur</span>
                </div>
                @if (!$isLemburActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>

            {{-- Riwayat Gaji --}}
            @php $isGajiActive = request()->is('riwayat-gaji'); @endphp
            <a href="/riwayat-gaji" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isGajiActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isGajiActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isGajiActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Riwayat Gaji</span>
                </div>
                @if (!$isGajiActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>
        </nav>

        {{-- Bagian bawah sidebar (User Profile) --}}
        <div class="flex-shrink-0 bg-gradient-to-r from-slate-900 to-emerald-900/80 border-t border-emerald-700/30 backdrop-blur-sm relative z-10">
            <div class="p-4">
                <div class="flex items-center group cursor-pointer">
                    <div class="flex-shrink-0 relative">
                        <div class="h-10 w-10 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center shadow-lg transform transition-all duration-300 group-hover:scale-110">
                            @auth
                                @php
                                    $initials = '';
                                    $name = auth()->user()->name;
                                    $words = explode(' ', $name);
                                    foreach ($words as $word) {
                                        if (!empty($word)) {
                                            $initials .= strtoupper(substr($word, 0, 1));
                                        }
                                    }
                                    if (empty($initials)) {
                                        $initials = 'U';
                                    }
                                @endphp
                                <span class="text-sm font-bold text-white">{{ $initials }}</span>
                            @else
                                <span class="text-sm font-bold text-white">A</span>
                            @endauth
                        </div>
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-slate-900"></div>
                    </div>
                    <div class="ml-3 flex-1">
                        @auth
                        <p class="text-sm font-semibold text-white group-hover:text-emerald-300 transition-colors duration-300">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 group-hover:text-emerald-400 transition-colors duration-300">{{ auth()->user()->email }}</p>
                        @else
                        <p class="text-sm font-semibold text-white group-hover:text-emerald-300 transition-colors duration-300">Admin BPN</p>
                        <p class="text-xs text-slate-400 group-hover:text-emerald-400 transition-colors duration-300">admin@bpn.go.id</p>
                        @endauth
                    </div>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<aside class="hidden md:flex md:flex-shrink-0 fixed top-16 bottom-0 left-0 w-64 z-30">
    <div class="flex flex-col flex-1 bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-900 shadow-2xl border-r border-emerald-700/30 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-400/5 to-transparent"></div>
        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl transform translate-x-16 -translate-y-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-emerald-400/10 rounded-full blur-2xl transform -translate-x-8 translate-y-8"></div>
        
        <div class="flex items-center h-16 flex-shrink-0 px-4 bg-gradient-to-r from-slate-900 to-emerald-900/80 border-b border-emerald-700/30 backdrop-blur-sm relative z-10">
            <div class="flex items-center group">
                <div class="flex-shrink-0 relative">
                    <div class="h-10 w-10 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:rotate-3">
                        <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 001.414 1.414L2 12.414V17a1 1 0 001 1h14a1 1 0 001-1v-4.586l.293.293a1 1 0 001.414-1.414l-9-9z"></path>
                        </svg>
                    </div>
                    <div class="absolute -top-1 -right-1 w-4 h-4 bg-emerald-400 rounded-full animate-pulse"></div>
                </div>
                <div class="ml-3">
                    <h1 class="text-lg font-bold text-white tracking-tight">BPN Dashboard</h1>
                    <p class="text-xs text-emerald-200/80 font-medium">Sistem Informasi</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-6 space-y-2 relative z-10 overflow-y-auto">
            {{-- Dashboard Absen --}}
            @php $isDashboardActive = request()->is('dashboard'); @endphp
            <a href="/dashboard" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isDashboardActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isDashboardActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isDashboardActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Dashboard Absen</span>
                </div>
                @if ($isDashboardActive)
                    <div class="ml-auto">
                        <div class="w-2 h-2 bg-emerald-300 rounded-full animate-pulse"></div>
                    </div>
                @endif
            </a>

            {{-- Riwayat Absen --}}
            @php $isRiwayatActive = request()->is('riwayat-absensi'); @endphp
            <a href="/riwayat-absensi" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isRiwayatActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isRiwayatActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isRiwayatActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Riwayat Absen</span>
                </div>
                @if (!$isRiwayatActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>

            {{-- Permohonan Cuti --}}
            @php $isCutiActive = request()->is('permohonan-cuti'); @endphp
            <a href="/permohonan-cuti" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isCutiActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isCutiActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isCutiActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Permohonan Cuti</span>
                </div>
                @if (!$isCutiActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>

            {{-- Ajukan Lembur --}}
            @php $isLemburActive = request()->is('pengajuan-lembur'); @endphp
            <a href="/pengajuan-lembur" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isLemburActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isLemburActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isLemburActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Ajukan Lembur</span>
                </div>
                @if (!$isLemburActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>

            {{-- Riwayat Gaji --}}
            @php $isGajiActive = request()->is('riwayat-gaji'); @endphp
            <a href="/riwayat-gaji" class="group flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all duration-300 relative overflow-hidden
                {{ $isGajiActive
                    ? 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 shadow-lg scale-105 border border-emerald-500/30'
                    : 'text-slate-300 hover:text-white hover:bg-gradient-to-r hover:from-slate-800 hover:to-emerald-800/50 hover:shadow-lg hover:scale-105 border border-transparent hover:border-emerald-600/30'
                }}">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center relative z-10">
                    <div class="p-2 rounded-lg mr-3 transition-colors duration-300
                                {{ $isGajiActive ? 'bg-white/20' : 'bg-slate-700/50 group-hover:bg-emerald-600/20' }}">
                        <svg class="h-5 w-5 {{ $isGajiActive ? 'text-emerald-100' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                        </svg>
                    </div>
                    <span class="font-medium">Riwayat Gaji</span>
                </div>
                @if (!$isGajiActive)
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                @endif
            </a>
        </nav>

        {{-- Bagian bawah sidebar (User Profile) --}}
        <div class="flex-shrink-0 bg-gradient-to-r from-slate-900 to-emerald-900/80 border-t border-emerald-700/30 backdrop-blur-sm relative z-10">
            <div class="p-4">
                <div class="flex items-center group cursor-pointer">
                    <div class="flex-shrink-0 relative">
                        <div class="h-10 w-10 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center shadow-lg transform transition-all duration-300 group-hover:scale-110">
                            @auth
                                @php
                                    $initials = '';
                                    $name = auth()->user()->name;
                                    $words = explode(' ', $name);
                                    foreach ($words as $word) {
                                        if (!empty($word)) {
                                            $initials .= strtoupper(substr($word, 0, 1));
                                        }
                                    }
                                    if (empty($initials)) {
                                        $initials = 'U';
                                    }
                                @endphp
                                <span class="text-sm font-bold text-white">{{ $initials }}</span>
                            @else
                                <span class="text-sm font-bold text-white">A</span>
                            @endauth
                        </div>
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-slate-900"></div>
                    </div>
                    <div class="ml-3 flex-1">
                        @auth
                        <p class="text-sm font-semibold text-white group-hover:text-emerald-300 transition-colors duration-300">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 group-hover:text-emerald-400 transition-colors duration-300">{{ auth()->user()->email }}</p>
                        @else
                        <p class="text-sm font-semibold text-white group-hover:text-emerald-300 transition-colors duration-300">Admin BPN</p>
                        <p class="text-xs text-slate-400 group-hover:text-emerald-400 transition-colors duration-300">admin@bpn.go.id</p>
                        @endauth
                    </div>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>
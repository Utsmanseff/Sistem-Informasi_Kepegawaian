<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Laravel App'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @livewireStyles
    @yield('head_scripts')
</head>
<body class="font-sans antialiased bg-gray-50" x-data="{ sidebarOpen: window.innerWidth >= 768 ? true : false }">
    <div class="min-h-screen flex">
        @include('components.sidebar') 
        
        <div class="flex-1 flex flex-col overflow-hidden">
            @include('components.navbar')
            
            @hasSection('header')
                <div class="bg-white shadow-sm border-b border-gray-200">
                    <div class="px-4 sm:px-6 lg:px-8 py-6">
                        @yield('header')
                    </div>
                </div>
            @endif
            
            {{-- PERBAIKAN DI SINI: Tambahkan pt-16 --}}
            <main :class="{ 'ml-64': sidebarOpen, 'md:ml-64': sidebarOpen, 'ml-0': !sidebarOpen }" class="flex-1 overflow-y-auto pt-16">
                <div class="px-4 sm:px-6 lg:px-8 py-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    
    @include('components.scripts')
    
    @livewireScripts
    @yield('body_scripts')
</body>
</html>
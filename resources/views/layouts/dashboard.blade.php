<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Peniel Dashboard') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">
        
        <!-- SIDEBAR MOBILE DRAWER -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-50 flex md:hidden" style="display: none;" role="dialog" aria-modal="true">
            <!-- Backdrop -->
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-600 bg-opacity-75" @click="sidebarOpen = false"></div>
            
            <!-- Drawer menu -->
            <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative flex-1 flex flex-col max-w-xs w-full bg-[#001243] text-white pt-5 pb-4">
                <!-- Close Button -->
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button type="button" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" @click="sidebarOpen = false">
                        <i class="fa-solid fa-xmark text-xl text-white"></i>
                    </button>
                </div>

                <!-- Brand / Logo -->
                <div class="flex items-center shrink-0 px-4 gap-3">
                    <img src="{{ function_exists('setting') && setting('site_logo') ? asset(setting('site_logo')) : asset('logo.jpeg') }}" alt="Peniel Tequis" class="h-10 w-10 rounded-full object-cover border border-white/10">
                    <div>
                        <h1 class="font-serif font-bold text-white leading-none">Peniel</h1>
                        <span class="text-[10px] tracking-wider text-gold font-semibold uppercase">Dashboard</span>
                    </div>
                </div>

                <!-- Navigation List -->
                <div class="mt-5 flex-1 h-0 overflow-y-auto">
                    <nav class="px-2 space-y-1">
                        @include('layouts.partials.dashboard-nav-links')
                    </nav>
                </div>
            </div>
            <div class="shrink-0 w-14"></div>
        </div>

        <!-- SIDEBAR DESKTOP -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64 bg-[#001243] text-white">
                <!-- Brand / Logo -->
                <div class="flex items-center h-20 px-6 gap-3 border-b border-white/5">
                    <img src="{{ function_exists('setting') && setting('site_logo') ? asset(setting('site_logo')) : asset('logo.jpeg') }}" alt="Peniel Tequis" class="h-12 w-12 rounded-full object-cover border border-white/10">
                    <div class="flex flex-col">
                        <h1 class="font-serif font-bold text-white text-lg leading-none">Peniel</h1>
                        <span class="text-[10px] tracking-wider text-gold font-semibold uppercase mt-1">Dashboard</span>
                    </div>
                </div>

                <!-- Navigation List -->
                <div class="flex-1 flex flex-col overflow-y-auto py-5">
                    <nav class="flex-1 px-4 space-y-1.5">
                        @include('layouts.partials.dashboard-nav-links')
                    </nav>
                </div>
                
                <!-- Bottom User Info -->
                <div class="p-4 border-t border-white/5 bg-navy flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full bg-white/10 flex items-center justify-center text-gold font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-sm font-semibold truncate">{{ Auth::user()->name }}</span>
                        <span class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT AREA -->
        <div class="flex flex-col w-0 flex-1 overflow-hidden">
            <!-- TOPBAR -->
            <header class="relative z-10 flex-shrink-0 flex h-20 bg-white border-b border-gray-200">
                <!-- Hamburger menu button -->
                <button type="button" class="px-4 border-r border-gray-200 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-navy md:hidden" @click="sidebarOpen = true">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                
                <!-- Page Title / Welcome -->
                <div class="flex-1 px-4 md:px-8 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg md:text-xl font-bold text-navy">
                            @yield('dashboard-title', 'Panel de Control')
                        </h2>
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center gap-4">
                        <!-- Public Site Link -->
                        <a href="{{ url('/') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-steel hover:text-gold transition-colors">
                            <i class="fa-solid fa-globe"></i> Ver Sitio Público
                        </a>

                        <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

                        <!-- User Profile Dropdown -->
                        <div class="relative" x-data="{ dropdownOpen: false }" @click.away="dropdownOpen = false">
                            <button class="flex items-center gap-2 focus:outline-none group" @click="dropdownOpen = !dropdownOpen">
                                <div class="h-9 w-9 rounded-full bg-navy text-white flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline text-sm font-medium text-gray-700 group-hover:text-navy transition-colors">
                                    {{ Auth::user()->name }}
                                </span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400 group-hover:text-navy transition-colors"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" style="display: none;">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fa-solid fa-user mr-2 text-gray-400"></i> Mi Perfil
                                </a>
                                
                                <div class="border-t border-gray-100 my-1"></div>

                                <form method="POST" action="{{ route('logout') }}" id="logout-form-dashboard-nav">
                                    @csrf
                                    <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50" onclick="event.preventDefault(); document.getElementById('logout-form-dashboard-nav').submit();">
                                        <i class="fa-solid fa-right-from-bracket mr-2 text-red-400"></i> Cerrar Sesión
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- MAIN MAIN -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none bg-gray-50 p-6 md:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>

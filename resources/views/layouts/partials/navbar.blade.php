<!-- HEADER / NAVIGATION -->
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="{{ function_exists('setting') && setting('site_logo') ? asset(setting('site_logo')) : asset('logo.jpeg') }}" alt="Peniel Tequis" class="h-14 w-14 rounded-full object-cover border border-sky/30 shadow-sm group-hover:scale-105 transition-transform duration-300">
                <div class="flex flex-col">
                    <span class="font-serif font-bold text-navy text-xl leading-none">
                        {{ function_exists('setting') ? setting('site_name_short', 'Peniel') : 'Peniel' }}
                    </span>
                    <span class="text-xs font-semibold tracking-wider text-gold uppercase mt-1">
                        {{ function_exists('setting') ? setting('site_location_short', 'Tequisquiapan') : 'Tequisquiapan' }}
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-6 lg:gap-8 font-medium">
                <a href="{{ url('/') }}" 
                   class="{{ request()->is('/') ? 'text-gold border-b-2 border-gold pb-1' : 'text-steel hover:text-navy hover:border-b-2 hover:border-sky/50 pb-1' }} transition-colors">
                   {{ __('messages.home') }}
                </a>
                <a href="{{ url('/quienes-somos') }}" 
                   class="{{ request()->is('quienes-somos') ? 'text-gold border-b-2 border-gold pb-1' : 'text-steel hover:text-navy hover:border-b-2 hover:border-sky/50 pb-1' }} transition-all">
                   {{ __('messages.about_us') }}
                </a>
                <a href="{{ url('/ministerios') }}" 
                   class="{{ request()->is('ministerios*') ? 'text-gold border-b-2 border-gold pb-1' : 'text-steel hover:text-navy hover:border-b-2 hover:border-sky/50 pb-1' }} transition-all">
                   {{ __('messages.ministries') }}
                </a>
                <a href="{{ url('/recursos') }}" 
                   class="{{ request()->is('recursos*') ? 'text-gold border-b-2 border-gold pb-1' : 'text-steel hover:text-navy hover:border-b-2 hover:border-sky/50 pb-1' }} transition-all">
                   {{ __('messages.resources') }}
                </a>
                <a href="{{ url('/donaciones') }}" 
                   class="{{ request()->is('donaciones*') ? 'text-gold border-b-2 border-gold pb-1' : 'text-steel hover:text-navy hover:border-b-2 hover:border-sky/50 pb-1' }} transition-all">
                   {{ __('messages.donations') }}
                </a>
                <a href="{{ url('/contacto') }}" 
                   class="{{ request()->is('contacto*') ? 'text-gold border-b-2 border-gold pb-1' : 'text-steel hover:text-navy hover:border-b-2 hover:border-sky/50 pb-1' }} transition-all">
                   {{ __('messages.contact') }}
                </a>
            </nav>

            <!-- Desktop CTA & Language Switcher -->
            <div class="hidden md:flex items-center gap-4">
                <a href="{{ url('/contacto#soy-nuevo') }}" class="bg-gold hover:bg-gold/90 text-white font-semibold px-5 py-2.5 rounded-full shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 text-sm">
                    <i class="fa-solid fa-door-open mr-2"></i>{{ __('messages.i_am_new') }}
                </a>

                <!-- Language Switcher Dropdown / Toggle -->
                <div class="flex items-center gap-1.5 border-l border-sky/20 pl-4">
                    @if(app()->getLocale() == 'es')
                        <a href="{{ route('lang.switch', 'en') }}" class="text-xs font-bold text-steel hover:text-navy transition-all duration-200 flex items-center gap-1 bg-sky/5 hover:bg-sky/10 px-2.5 py-1.5 rounded-lg border border-sky/10" title="Switch to English">
                            🇬🇧 EN
                        </a>
                    @else
                        <a href="{{ route('lang.switch', 'es') }}" class="text-xs font-bold text-steel hover:text-navy transition-all duration-200 flex items-center gap-1 bg-sky/5 hover:bg-sky/10 px-2.5 py-1.5 rounded-lg border border-sky/10" title="Cambiar a Español">
                            🇪🇸 ES
                        </a>
                    @endif
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-navy hover:text-gold focus:outline-none transition-colors" aria-label="Abrir menú">
                <i class="fa-solid fa-bars text-2xl" id="menu-icon"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" class="hidden md:hidden bg-light border-t border-sky/20 transition-all duration-300">
        <div class="px-4 pt-3 pb-6 space-y-3 font-medium shadow-inner">
            <a href="{{ url('/') }}" 
               class="block px-3 py-2.5 rounded-lg {{ request()->is('/') ? 'bg-navy text-white font-semibold' : 'text-steel hover:bg-sky/10 hover:text-navy' }} transition-colors">
               {{ __('messages.home') }}
            </a>
            <a href="{{ url('/quienes-somos') }}" 
               class="block px-3 py-2.5 rounded-lg {{ request()->is('quienes-somos') ? 'bg-navy text-white font-semibold' : 'text-steel hover:bg-sky/10 hover:text-navy' }} transition-colors">
               {{ __('messages.about_us') }}
            </a>
            <a href="{{ url('/ministerios') }}" 
               class="block px-3 py-2.5 rounded-lg {{ request()->is('ministerios*') ? 'bg-navy text-white font-semibold' : 'text-steel hover:bg-sky/10 hover:text-navy' }} transition-colors">
               {{ __('messages.ministries') }}
            </a>
            <a href="{{ url('/recursos') }}" 
               class="block px-3 py-2.5 rounded-lg {{ request()->is('recursos*') ? 'bg-navy text-white font-semibold' : 'text-steel hover:bg-sky/10 hover:text-navy' }} transition-colors">
               {{ __('messages.resources') }}
            </a>
            <a href="{{ url('/donaciones') }}" 
               class="block px-3 py-2.5 rounded-lg {{ request()->is('donaciones*') ? 'bg-navy text-white font-semibold' : 'text-steel hover:bg-sky/10 hover:text-navy' }} transition-colors">
               {{ __('messages.donations') }}
            </a>
            <a href="{{ url('/contacto') }}" 
               class="block px-3 py-2.5 rounded-lg {{ request()->is('contacto*') ? 'bg-navy text-white font-semibold' : 'text-steel hover:bg-sky/10 hover:text-navy' }} transition-colors">
               {{ __('messages.contact') }}
            </a>
            <div class="pt-3 border-t border-sky/20 space-y-3">
                <a href="{{ url('/contacto#soy-nuevo') }}" class="block w-full text-center bg-gold hover:bg-gold/90 text-white font-semibold px-4 py-3 rounded-lg shadow-md transition-colors">
                    <i class="fa-solid fa-door-open mr-2"></i>{{ __('messages.i_am_new') }}
                </a>
                
                <div class="flex items-center justify-between px-3 py-2 bg-sky/5 rounded-lg border border-sky/10">
                    <span class="text-xs text-steel font-medium">Idioma / Language</span>
                    @if(app()->getLocale() == 'es')
                        <a href="{{ route('lang.switch', 'en') }}" class="text-xs font-bold text-navy bg-white hover:bg-sky/10 px-3 py-1.5 rounded-md border border-sky/20 shadow-sm transition-all flex items-center gap-1">
                            🇬🇧 English (EN)
                        </a>
                    @else
                        <a href="{{ route('lang.switch', 'es') }}" class="text-xs font-bold text-navy bg-white hover:bg-sky/10 px-3 py-1.5 rounded-md border border-sky/20 shadow-sm transition-all flex items-center gap-1">
                            🇪🇸 Español (ES)
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>

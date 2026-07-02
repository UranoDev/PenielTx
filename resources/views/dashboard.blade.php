<x-app-layout>
    @section('dashboard-title', 'Inicio')

    <!-- Welcome banner -->
    <div class="bg-gradient-to-r from-[#001243] to-[#365A7C] rounded-2xl shadow-sm text-white p-6 md:p-8 mb-8 relative overflow-hidden">
        <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none transform translate-y-1/4 translate-x-1/4">
            <i class="fa-solid fa-church text-[200px]"></i>
        </div>
        <div class="relative z-10 max-w-xl">
            <span class="text-xs font-bold text-gold uppercase tracking-widest font-mono">Panel Administrativo</span>
            <h1 class="text-2xl md:text-3xl font-serif font-bold mt-1">¡Hola, {{ Auth::user()->name }}!</h1>
            <p class="text-sky-100/90 text-sm mt-2 leading-relaxed">Bienvenido al centro de administración de la Iglesia Peniel Tequisquiapan. Aquí puedes gestionar los contenidos del sitio web, coordinar eventos y revisar la bandeja de contacto de forma ágil y segura.</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach(Auth::user()->roles as $role)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-gold border border-white/5">
                        <i class="fa-solid fa-shield-halved text-[10px]"></i> {{ $role->name }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick stats/summary cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Stat card 1 -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="h-12 w-12 rounded-lg bg-gold/10 text-gold flex items-center justify-center shrink-0">
                <i class="fa-solid fa-envelope text-xl"></i>
            </div>
            <div>
                <span class="block text-xs text-gray-400 font-semibold uppercase tracking-wider font-mono">Mensajes Recibidos</span>
                <span class="block text-lg font-bold text-navy mt-1">Bandeja Activa</span>
            </div>
        </div>
        <!-- Stat card 2 -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="h-12 w-12 rounded-lg bg-sky-50 text-steel flex items-center justify-center shrink-0">
                <i class="fa-solid fa-calendar-days text-xl"></i>
            </div>
            <div>
                <span class="block text-xs text-gray-400 font-semibold uppercase tracking-wider font-mono">Próxima Reunión</span>
                <span class="block text-sm font-bold text-navy mt-1">Domingo — 11:00 AM</span>
            </div>
        </div>
        <!-- Stat card 3 -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4 sm:col-span-2 lg:col-span-1">
            <div class="h-12 w-12 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-check text-xl"></i>
            </div>
            <div>
                <span class="block text-xs text-gray-400 font-semibold uppercase tracking-wider font-mono">Estado de Servidores</span>
                <span class="block text-sm font-bold text-emerald-600 mt-1">Operativo y En Línea</span>
            </div>
        </div>
    </div>

    <!-- Quick Shortcuts Title -->
    <h3 class="text-base font-bold text-navy mb-4 flex items-center gap-2">
        <i class="fa-solid fa-star text-gold"></i> Accesos Rápidos de Módulo
    </h3>

    <!-- Shortcuts Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Settings (Admin only) -->
        @can('manage settings')
            <a href="{{ url('/dashboard/settings') }}" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all hover:border-gold/30">
                <div class="flex items-start justify-between">
                    <div class="h-10 w-10 rounded-lg bg-navy/5 text-navy group-hover:bg-[#001243] group-hover:text-white flex items-center justify-center transition-all">
                        <i class="fa-solid fa-sliders text-lg"></i>
                    </div>
                    <i class="fa-solid fa-arrow-right-long text-gray-300 group-hover:text-gold transition-colors"></i>
                </div>
                <h4 class="text-sm font-bold text-navy mt-4 group-hover:text-navy transition-colors">Ajustes Globales</h4>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Configura los datos de contacto, enlaces de redes sociales, dirección oficial de la iglesia y claves API del sitio.</p>
            </a>
        @endcan

        <!-- Users (Admin only) -->
        @can('manage users')
            <a href="{{ route('dashboard.users.index') }}" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all hover:border-gold/30">
                <div class="flex items-start justify-between">
                    <div class="h-10 w-10 rounded-lg bg-navy/5 text-navy group-hover:bg-[#001243] group-hover:text-white flex items-center justify-center transition-all">
                        <i class="fa-solid fa-users text-lg"></i>
                    </div>
                    <i class="fa-solid fa-arrow-right-long text-gray-300 group-hover:text-gold transition-colors"></i>
                </div>
                <h4 class="text-sm font-bold text-navy mt-4 group-hover:text-navy transition-colors">Usuarios y Roles</h4>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Crea, edita o desactiva cuentas administrativas y define los roles de acceso para Editores o Servidores.</p>
            </a>
        @endcan

        <!-- Localidades -->
        @can('manage locations')
            <a href="{{ url('/dashboard/localidades') }}" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all hover:border-gold/30">
                <div class="flex items-start justify-between">
                    <div class="h-10 w-10 rounded-lg bg-navy/5 text-navy group-hover:bg-[#001243] group-hover:text-white flex items-center justify-center transition-all">
                        <i class="fa-solid fa-map-location-dot text-lg"></i>
                    </div>
                    <i class="fa-solid fa-arrow-right-long text-gray-300 group-hover:text-gold transition-colors"></i>
                </div>
                <h4 class="text-sm font-bold text-navy mt-4 group-hover:text-navy transition-colors">Localidades</h4>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Gestiona las diferentes sedes físicas de la iglesia, ubicaciones geográficas y mapas de contacto.</p>
            </a>
        @endcan

        <!-- Servicios / Horarios -->
        @can('manage services')
            <a href="{{ url('/dashboard/servicios') }}" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all hover:border-gold/30">
                <div class="flex items-start justify-between">
                    <div class="h-10 w-10 rounded-lg bg-navy/5 text-navy group-hover:bg-[#001243] group-hover:text-white flex items-center justify-center transition-all">
                        <i class="fa-solid fa-clock text-lg"></i>
                    </div>
                    <i class="fa-solid fa-arrow-right-long text-gray-300 group-hover:text-gold transition-colors"></i>
                </div>
                <h4 class="text-sm font-bold text-navy mt-4 group-hover:text-navy transition-colors">Servicios y Horarios</h4>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Define las reuniones semanales, clases, horarios, descripciones y asigna su sede física correspondiente.</p>
            </a>
        @endcan

        <!-- Ministerios -->
        @can('manage ministries')
            <a href="{{ url('/dashboard/ministerios') }}" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all hover:border-gold/30">
                <div class="flex items-start justify-between">
                    <div class="h-10 w-10 rounded-lg bg-navy/5 text-navy group-hover:bg-[#001243] group-hover:text-white flex items-center justify-center transition-all">
                        <i class="fa-solid fa-hands-holding-child text-lg"></i>
                    </div>
                    <i class="fa-solid fa-arrow-right-long text-gray-300 group-hover:text-gold transition-colors"></i>
                </div>
                <h4 class="text-sm font-bold text-navy mt-4 group-hover:text-navy transition-colors">Ministerios</h4>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Crea, edita o actualiza los ministerios activos de la iglesia (Niños, Jóvenes, Familias) con sus enfoques específicos.</p>
            </a>
        @endcan

        <!-- Consejería / Reservas -->
        @can('manage reservations')
            <a href="{{ url('/dashboard/reservas') }}" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all hover:border-gold/30">
                <div class="flex items-start justify-between">
                    <div class="h-10 w-10 rounded-lg bg-navy/5 text-navy group-hover:bg-[#001243] group-hover:text-white flex items-center justify-center transition-all">
                        <i class="fa-solid fa-calendar-check text-lg"></i>
                    </div>
                    <i class="fa-solid fa-arrow-right-long text-gray-300 group-hover:text-gold transition-colors"></i>
                </div>
                <h4 class="text-sm font-bold text-navy mt-4 group-hover:text-navy transition-colors">Consejería / Reservas</h4>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">Revisa, coordina y dale seguimiento a las solicitudes de consejería pastoral reservadas por los creyentes.</p>
            </a>
        @endcan
    </div>
</x-app-layout>

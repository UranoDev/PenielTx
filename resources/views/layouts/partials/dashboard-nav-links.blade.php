<!-- Dashboard Link -->
<a href="{{ url('/dashboard') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-gauge mr-3 text-lg transition-colors {{ request()->is('dashboard') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Inicio
</a>

<!-- Ajustes Globales (Admin only) -->
@can('manage settings')
<a href="{{ url('/dashboard/settings') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/settings*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-sliders mr-3 text-lg transition-colors {{ request()->is('dashboard/settings*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Ajustes Globales
</a>
@endcan

<!-- Usuarios (Admin only) -->
@can('manage users')
<a href="{{ url('/dashboard/usuarios') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/usuarios*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-users mr-3 text-lg transition-colors {{ request()->is('dashboard/usuarios*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Usuarios y Roles
</a>
@endcan

<!-- Localidades -->
@can('manage locations')
<a href="{{ url('/dashboard/localidades') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/localidades*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-map-location-dot mr-3 text-lg transition-colors {{ request()->is('dashboard/localidades*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Localidades
</a>
@endcan

<!-- Servicios -->
@can('manage services')
<a href="{{ url('/dashboard/servicios') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/servicios*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-clock mr-3 text-lg transition-colors {{ request()->is('dashboard/servicios*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Servicios / Horarios
</a>
@endcan

<!-- Tarjetas de Credos -->
@can('manage credos')
<a href="{{ url('/dashboard/credos') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/credos*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-book-open mr-3 text-lg transition-colors {{ request()->is('dashboard/credos*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Tarjetas de Credos
</a>
@endcan

<!-- Ministerios -->
@can('manage ministries')
<a href="{{ url('/dashboard/ministerios') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/ministerios*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-hands-holding-child mr-3 text-lg transition-colors {{ request()->is('dashboard/ministerios*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Ministerios
</a>
@endcan

<!-- Pastores y Servidores -->
@can('manage team')
<a href="{{ url('/dashboard/equipo') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/equipo*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-user-tie mr-3 text-lg transition-colors {{ request()->is('dashboard/equipo*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Pastores / Servidores
</a>
@endcan

<!-- Prédicas y Recursos -->
@can('manage sermons')
<a href="{{ url('/dashboard/predicas') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/predicas*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-video mr-3 text-lg transition-colors {{ request()->is('dashboard/predicas*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Prédicas / Recursos
</a>
@endcan

<!-- Donaciones (Stripe) -->
@can('view donations')
<a href="{{ url('/dashboard/donaciones') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/donaciones*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-heart mr-3 text-lg transition-colors {{ request()->is('dashboard/donaciones*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Donaciones / Stripe
</a>
@endcan

<!-- Bandeja de Contacto -->
@can('manage contact')
<a href="{{ url('/dashboard/mensajes') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/mensajes*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-envelope mr-3 text-lg transition-colors {{ request()->is('dashboard/mensajes*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Bandeja de Contacto
</a>
@endcan

<!-- Consejería (Reservas) -->
@can('manage reservations')
<a href="{{ url('/dashboard/reservas') }}" 
   class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all {{ request()->is('dashboard/reservas*') ? 'bg-[#365A7C] text-gold font-semibold' : 'text-sky-100/80 hover:bg-[#365A7C]/40 hover:text-white' }}">
    <i class="fa-solid fa-calendar-check mr-3 text-lg transition-colors {{ request()->is('dashboard/reservas*') ? 'text-gold' : 'text-sky-200/50 group-hover:text-gold/80' }}"></i>
    Consejería / Reservas
</a>
@endcan

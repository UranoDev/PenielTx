<x-app-layout>
    @section('dashboard-title', 'Consejería / Reservas de Citas')

    <div x-data="{ tab: 'reservations' }" class="space-y-6">
        
        <!-- Tab Navigation Header -->
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button 
                    @click="tab = 'reservations'"
                    :class="tab === 'reservations' ? 'border-navy text-navy border-b-2 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="py-4 px-1 text-sm font-medium whitespace-nowrap cursor-pointer transition-all"
                >
                    <i class="fa-solid fa-calendar-check mr-2"></i> Solicitudes de Consejería
                </button>
                <button 
                    @click="tab = 'slots'"
                    :class="tab === 'slots' ? 'border-navy text-navy border-b-2 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="py-4 px-1 text-sm font-medium whitespace-nowrap cursor-pointer transition-all"
                >
                    <i class="fa-solid fa-clock mr-2"></i> Horarios de Disponibilidad (Plantillas Semanales)
                </button>
            </nav>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-red-50 border border-red-100 rounded-xl text-red-800 text-sm">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                    <span class="font-semibold">Por favor corrige los siguientes errores:</span>
                </div>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- TAB 1: RESERVATIONS SECTION -->
        <div x-show="tab === 'reservations'" class="space-y-6" x-cloak>
            <div class="sm:flex sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-navy">Gestión de Solicitudes</h3>
                    <p class="text-xs text-gray-500">Listado de personas que han solicitado citas de consejería espiritual y el estado de sus reservas.</p>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <form method="GET" action="{{ route('dashboard.reservations.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por solicitante, correo, teléfono o notas..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy bg-white">
                    </div>
                    
                    <div class="w-full sm:w-48">
                        <select name="status" class="block w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy bg-white">
                            <option value="">Todos los estados</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendiente</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Aprobado</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-steel hover:bg-steel/90 text-white font-semibold px-4 py-2 rounded-lg text-sm transition-colors cursor-pointer">
                            Filtrar
                        </button>
                        @if(request('search') || request('status'))
                            <a href="{{ route('dashboard.reservations.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm transition-colors flex items-center">
                                Limpiar
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Reservations Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Solicitante</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha / Horario de Cita</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Preferencia / Notas</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($reservations as $reservation)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-navy">{{ $reservation->name }}</span>
                                            <span class="text-xs text-gray-500 font-mono">{{ $reservation->email }}</span>
                                            @if($reservation->phone)
                                                <span class="text-xs text-gray-400 mt-0.5"><i class="fa-solid fa-phone mr-1 text-[10px]"></i> {{ $reservation->phone }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-semibold text-gray-800">{{ $reservation->date->translatedFormat('l, d \d\e F \d\e Y') }}</span>
                                            <span class="text-xs text-gray-500 mt-0.5 font-mono">
                                                <i class="fa-regular fa-clock mr-1 text-[10px]"></i>
                                                {{ $reservation->counselingSlot ? \Carbon\Carbon::parse($reservation->counselingSlot->start_time)->format('g:i A') . ' - ' . \Carbon\Carbon::parse($reservation->counselingSlot->end_time)->format('g:i A') : 'Horario no definido' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($reservation->status === 'pending')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 shadow-sm">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pendiente
                                            </span>
                                        @elseif($reservation->status === 'approved')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-sm">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aprobada
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-50 text-gray-700 border border-gray-200">
                                                <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span> Cancelada
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <p class="text-xs text-gray-600 line-clamp-2" title="{{ $reservation->notes }}">{{ $reservation->notes ?: '(Sin notas)' }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                        <div class="flex justify-end gap-2">
                                            @if($reservation->status === 'pending')
                                                <form action="{{ route('dashboard.reservations.approve', $reservation) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-emerald-700 hover:text-white hover:bg-emerald-600 bg-emerald-50 border border-emerald-200 px-2.5 py-1.5 rounded-lg text-xs transition-colors cursor-pointer font-semibold flex items-center gap-1">
                                                        <i class="fa-solid fa-check"></i> Aprobar
                                                    </button>
                                                </form>
                                                <form action="{{ route('dashboard.reservations.cancel', $reservation) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-amber-700 hover:text-white hover:bg-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-1.5 rounded-lg text-xs transition-colors cursor-pointer font-semibold flex items-center gap-1">
                                                        <i class="fa-solid fa-xmark"></i> Cancelar
                                                    </button>
                                                </form>
                                            @elseif($reservation->status === 'approved')
                                                <form action="{{ route('dashboard.reservations.cancel', $reservation) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-amber-700 hover:text-white hover:bg-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-1.5 rounded-lg text-xs transition-colors cursor-pointer font-semibold flex items-center gap-1">
                                                        <i class="fa-solid fa-xmark"></i> Cancelar
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form action="{{ route('dashboard.reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar permanentemente esta reserva?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-white hover:bg-red-600 bg-red-50 border border-red-100 p-1.5 rounded-lg transition-colors cursor-pointer" title="Eliminar">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500 text-sm">
                                        <i class="fa-regular fa-calendar-times text-2xl text-gray-300 mb-2 block"></i>
                                        No se encontraron solicitudes de reserva de consejería.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reservations->hasPages())
                    <div class="px-6 py-4 border-t border-gray-150 bg-gray-50">
                        {{ $reservations->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- TAB 2: SLOTS SECTION -->
        <div x-show="tab === 'slots'" class="space-y-6" x-cloak>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Slots Table List -->
                <div class="lg:col-span-8 space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-navy">Horarios Semanales de Disponibilidad</h3>
                        <p class="text-xs text-gray-500">Configura las plantillas semanales de atención pastoral. Estos horarios se repetirán semanalmente para que los creyentes elijan en el calendario.</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Día de la Semana</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Hora Inicio</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Hora Fin</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Capacidad</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @php
                                    $dayTranslations = [
                                        'Monday' => 'Lunes',
                                        'Tuesday' => 'Martes',
                                        'Wednesday' => 'Miércoles',
                                        'Thursday' => 'Jueves',
                                        'Friday' => 'Viernes',
                                        'Saturday' => 'Sábado',
                                        'Sunday' => 'Domingo',
                                    ];
                                @endphp
                                @forelse($slots as $slot)
                                    <tr x-data="{ editing: false, day: '{{ $slot->day_of_week }}', start: '{{ substr($slot->start_time, 0, 5) }}', end: '{{ substr($slot->end_time, 0, 5) }}', capacity: {{ $slot->max_appointments }}, active: {{ $slot->is_active ? 'true' : 'false' }} }">
                                        <!-- Display Row -->
                                        <template x-if="!editing">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-navy">
                                                {{ $dayTranslations[$slot->day_of_week] ?? $slot->day_of_week }}
                                            </td>
                                        </template>
                                        <template x-if="!editing">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-mono">
                                                {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }}
                                            </td>
                                        </template>
                                        <template x-if="!editing">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-mono">
                                                {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                                            </td>
                                        </template>
                                        <template x-if="!editing">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                                {{ $slot->max_appointments }} citas/día
                                            </td>
                                        </template>
                                        <template x-if="!editing">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($slot->is_active)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                        Activo
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-50 text-gray-500 border border-gray-100">
                                                        Inactivo
                                                    </span>
                                                @endif
                                            </td>
                                        </template>
                                        <template x-if="!editing">
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                                <div class="flex justify-end gap-2">
                                                    <button @click="editing = true" class="text-navy hover:text-gold bg-sky/10 p-2 rounded-lg transition-colors cursor-pointer" title="Editar">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <form action="{{ route('dashboard.reservations.destroySlot', $slot) }}" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar este horario semanal? Se eliminarán todas las reservas asociadas.');" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800 bg-red-50 p-2 rounded-lg transition-colors cursor-pointer" title="Eliminar">
                                                            <i class="fa-regular fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </template>

                                        <!-- Edit Row Form inline -->
                                        <template x-if="editing">
                                            <td colspan="6" class="px-4 py-4 bg-gray-50 border-y border-gray-200">
                                                <form action="{{ route('dashboard.reservations.updateSlot', $slot) }}" method="POST" class="space-y-4">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Día:</label>
                                                            <select name="day_of_week" x-model="day" required class="block w-full px-2 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-navy bg-white">
                                                                <option value="Monday">Lunes</option>
                                                                <option value="Tuesday">Martes</option>
                                                                <option value="Wednesday">Miércoles</option>
                                                                <option value="Thursday">Jueves</option>
                                                                <option value="Friday">Viernes</option>
                                                                <option value="Saturday">Sábado</option>
                                                                <option value="Sunday">Domingo</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Hora Inicio:</label>
                                                            <input type="time" name="start_time" x-model="start" required class="block w-full px-2 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-navy bg-white">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Hora Fin:</label>
                                                            <input type="time" name="end_time" x-model="end" required class="block w-full px-2 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-navy bg-white">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Cupo/Día:</label>
                                                            <input type="number" name="max_appointments" x-model="capacity" min="1" required class="block w-full px-2 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-navy bg-white">
                                                        </div>
                                                        <div class="flex items-center gap-2 h-9 pl-1">
                                                            <input type="checkbox" name="is_active" id="active_{{ $slot->id }}" x-model="active" value="1" class="rounded border-gray-300 text-navy focus:ring-navy h-4 w-4">
                                                            <label for="active_{{ $slot->id }}" class="text-xs text-gray-700">Activo</label>
                                                        </div>
                                                    </div>

                                                    <div class="flex justify-end gap-2 text-xs">
                                                        <button type="button" @click="editing = false" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg cursor-pointer transition-colors">
                                                            Cancelar
                                                        </button>
                                                        <button type="submit" class="bg-navy hover:bg-navy/90 text-white px-3 py-1.5 rounded-lg cursor-pointer transition-colors">
                                                            Guardar Cambios
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </template>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-sm">
                                            <i class="fa-solid fa-clock text-2xl text-gray-300 mb-2 block"></i>
                                            No se han definido horarios semanales.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right: Create Slot Card Form -->
                <div class="lg:col-span-4 bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
                    <h3 class="text-sm font-bold text-navy flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar-plus text-gold"></i>
                        Nuevo Horario Semanal
                    </h3>
                    <p class="text-xs text-gray-500">Agrega un nuevo rango horario recurrente para que se visualice en el widget público del sitio.</p>

                    <form action="{{ route('dashboard.reservations.storeSlot') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Día de la semana:</label>
                            <select name="day_of_week" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:border-gold text-xs bg-white">
                                <option value="Monday">Lunes</option>
                                <option value="Tuesday">Martes</option>
                                <option value="Wednesday">Miércoles</option>
                                <option value="Thursday" selected>Jueves</option>
                                <option value="Friday">Viernes</option>
                                <option value="Saturday">Sábado</option>
                                <option value="Sunday">Domingo</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Hora Inicio:</label>
                                <input type="time" name="start_time" value="10:00" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:border-gold text-xs bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Hora Fin:</label>
                                <input type="time" name="end_time" value="11:00" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:border-gold text-xs bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Capacidad Citas/Día (Cupo):</label>
                            <input type="number" name="max_appointments" value="1" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:border-gold text-xs bg-white">
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <input type="checkbox" name="is_active" id="is_active_new" value="1" checked class="rounded border-gray-300 text-navy focus:ring-navy h-4 w-4">
                            <label for="is_active_new" class="text-xs text-gray-700 font-semibold">Publicar inmediatamente</label>
                        </div>

                        <button type="submit" class="w-full bg-navy hover:bg-navy/90 text-white font-bold py-2.5 px-4 rounded-xl text-center text-xs transition-colors cursor-pointer">
                            Crear Horario Recurrente
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>

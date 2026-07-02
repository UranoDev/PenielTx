<x-app-layout>
    @section('dashboard-title', 'Servicios / Reuniones')

    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <p class="text-sm text-gray-500">Administra las reuniones y servicios periódicos de la iglesia, sus horarios por día de la semana y sus sedes asociadas.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('dashboard.services.create') }}" class="inline-flex items-center justify-center bg-navy hover:bg-navy/95 text-white font-semibold px-4 py-2.5 rounded-lg text-sm transition-colors gap-2 shadow-sm hover:shadow-md">
                <i class="fa-solid fa-calendar-plus text-gold"></i> Nuevo Servicio
            </a>
        </div>
    </div>

    <!-- Filters/Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('dashboard.services.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre o descripción..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-steel hover:bg-steel/90 text-white font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
                    Filtrar
                </button>
                @if($search)
                    <a href="{{ route('dashboard.services.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
                        Limpiar
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-500"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Services Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Servicio</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Localidad</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Horario Semanal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Próxima Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($services as $service)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-lg bg-navy/10 overflow-hidden flex items-center justify-center shrink-0 border border-gray-100">
                                        @if($service->image_path)
                                            <img src="{{ $service->image_path }}" alt="{{ $service->name }}" class="h-full w-full object-cover">
                                        @else
                                            <i class="fa-solid fa-church text-navy text-lg"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-sm font-semibold text-navy block leading-tight">{{ $service->name }}</span>
                                        <span class="text-xs text-gray-400 mt-1 max-w-[200px] truncate block" title="{{ $service->description }}">{{ $service->description }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-map-pin text-[#365A7C] text-xs"></i>
                                    {{ $service->location->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($service->schedule_days as $day)
                                            @php
                                                $dayEs = match($day) {
                                                    'Sunday' => 'Dom',
                                                    'Monday' => 'Lun',
                                                    'Tuesday' => 'Mar',
                                                    'Wednesday' => 'Mié',
                                                    'Thursday' => 'Jue',
                                                    'Friday' => 'Vie',
                                                    'Saturday' => 'Sáb',
                                                    default => $day
                                                };
                                            @endphp
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-[#365A7C]/10 text-[#365A7C] border border-[#365A7C]/20">
                                                {{ $dayEs }}
                                            </span>
                                        @endforeach
                                    </div>
                                    <span class="text-xs font-mono text-gray-500 block">
                                        <i class="fa-regular fa-clock text-[10px] mr-0.5"></i>
                                        {{ substr($service->schedule_time, 0, 5) }}
                                        @if($service->schedule_end_time)
                                            - {{ substr($service->schedule_end_time, 0, 5) }}
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $nextOccurrence = $service->getNextOccurrence();
                                @endphp
                                @if($nextOccurrence)
                                    <span class="text-xs font-semibold text-slate-700 bg-slate-100 border border-slate-200 px-2 py-1 rounded inline-flex items-center gap-1">
                                        <i class="fa-solid fa-calendar-day text-gold"></i>
                                        {{ $nextOccurrence->translatedFormat('d-M-Y H:i') }}
                                    </span>
                                @else
                                    <span class="text-xs text-red-400 italic">No calculable</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($service->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span> Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('dashboard.services.edit', $service) }}" class="inline-flex items-center gap-1 text-[#365A7C] hover:text-navy transition-colors font-semibold">
                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 italic">
                                No se encontraron servicios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($services->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

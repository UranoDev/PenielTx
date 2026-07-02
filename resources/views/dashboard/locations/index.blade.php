<x-app-layout>
    @section('dashboard-title', 'Localidades')

    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <p class="text-sm text-gray-500">Administra las localidades de la iglesia (sedes, extensiones, templos) con sus direcciones y coordenadas.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('dashboard.locations.create') }}" class="inline-flex items-center justify-center bg-navy hover:bg-navy/95 text-white font-semibold px-4 py-2.5 rounded-lg text-sm transition-colors gap-2 shadow-sm hover:shadow-md">
                <i class="fa-solid fa-map-pin text-gold"></i> Nueva Localidad
            </a>
        </div>
    </div>

    <!-- Filters/Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('dashboard.locations.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre o dirección..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-steel hover:bg-steel/90 text-white font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
                    Filtrar
                </button>
                @if($search)
                    <a href="{{ route('dashboard.locations.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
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

    <!-- Locations Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dirección</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Coordenadas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($locations as $location)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full bg-navy/10 text-navy font-bold flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-church text-sm"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-navy">{{ $location->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $location->address }}">
                                {{ $location->address }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                @if($location->latitude && $location->longitude)
                                    <span class="inline-flex items-center gap-1 font-mono text-xs text-slate-500 bg-slate-50 px-2 py-1 rounded border border-slate-100">
                                        <i class="fa-solid fa-location-crosshairs text-sky-500"></i>
                                        {{ number_format($location->latitude, 5) }}, {{ number_format($location->longitude, 5) }}
                                    </span>
                                @else
                                    <span class="text-xs text-red-400 italic">
                                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Sin geolocalizar
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($location->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Activa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span> Inactiva
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('dashboard.locations.edit', $location) }}" class="inline-flex items-center gap-1 text-[#365A7C] hover:text-navy transition-colors font-semibold">
                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500 italic">
                                No se encontraron localidades registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($locations->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $locations->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

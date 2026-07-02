<x-app-layout>
    @section('dashboard-title', 'Pastores y Servidores')

    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <p class="text-sm text-gray-500">Administra el equipo de liderazgo de la iglesia, incluyendo pastores, directores de ministerios y servidores públicos.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('dashboard.team.create') }}" class="inline-flex items-center justify-center bg-navy hover:bg-navy/95 text-white font-semibold px-4 py-2.5 rounded-lg text-sm transition-colors gap-2 shadow-sm hover:shadow-md">
                <i class="fa-solid fa-user-plus text-gold"></i> Nuevo Miembro
            </a>
        </div>
    </div>

    <!-- Filters/Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('dashboard.team.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, cargo, biografía o etiqueta..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-steel hover:bg-steel/90 text-white font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
                    Filtrar
                </button>
                @if($search)
                    <a href="{{ route('dashboard.team.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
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

    <!-- Team Members Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Miembro</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Cargo / Rol</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Etiqueta / Badge</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Orden</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($members as $member)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-full bg-navy/10 overflow-hidden flex items-center justify-center shrink-0 border border-gray-100">
                                        @if($member->photo_path)
                                            <img src="{{ $member->photo_path }}" alt="{{ $member->name }}" class="h-full w-full object-cover">
                                        @else
                                            <i class="fa-solid fa-user-tie text-navy text-lg"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-sm font-semibold text-navy block leading-tight">{{ $member->name }}</span>
                                        <span class="text-xs text-gray-400 mt-1 max-w-[250px] truncate block" title="{{ $member->bio }}">{{ $member->bio ?: 'Sin biografía añadida' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                {{ $member->position }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($member->tag)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-[#365A7C] border border-sky-100 uppercase tracking-wide">
                                        {{ $member->tag }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400 italic">Ninguna</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $member->sort_order }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($member->is_active)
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
                                <a href="{{ route('dashboard.team.edit', $member) }}" class="inline-flex items-center gap-1 text-[#365A7C] hover:text-navy transition-colors font-semibold">
                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 italic">
                                No se encontraron miembros registrados en el equipo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($members->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $members->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

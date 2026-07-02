<x-app-layout>
    @section('dashboard-title', 'Mensajes de Contacto')

    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <p class="text-sm text-gray-500">Bandeja de entrada para los mensajes recibidos a través del formulario público de contacto.</p>
        </div>
    </div>

    <!-- Filters/Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('dashboard.contact_messages.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por remitente, correo, asunto o mensaje..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
            </div>
            
            <div class="w-full sm:w-48">
                <select name="status" class="block w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                    <option value="">Todos los mensajes</option>
                    <option value="unread" {{ $status === 'unread' ? 'selected' : '' }}>No leídos</option>
                    <option value="read" {{ $status === 'read' ? 'selected' : '' }}>Leídos</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-steel hover:bg-steel/90 text-white font-semibold px-4 py-2 rounded-lg text-sm transition-colors cursor-pointer">
                    Filtrar
                </button>
                @if($search || $status)
                    <a href="{{ route('dashboard.contact_messages.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
                        Limpiar
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Messages Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Remitente</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Asunto</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($messages as $message)
                        <tr class="{{ is_null($message->read_at) ? 'bg-navy/5 font-semibold' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm text-navy">{{ $message->name }}</span>
                                    <span class="text-xs text-gray-500 font-mono">{{ $message->email }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-900 line-clamp-1">{{ $message->subject }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if(is_null($message->read_at))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span> No leído
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Leído
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $message->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('dashboard.contact_messages.show', $message) }}" class="text-navy hover:text-gold bg-sky/10 p-2 rounded-lg transition-colors" title="Leer mensaje">
                                        <i class="fa-regular fa-envelope-open"></i> Leer
                                    </a>
                                    
                                    <form action="{{ route('dashboard.contact_messages.destroy', $message) }}" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar este mensaje de contacto de forma permanente?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 bg-red-50 p-2 rounded-lg transition-colors cursor-pointer" title="Eliminar">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500 italic">
                                No se encontraron mensajes de contacto.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

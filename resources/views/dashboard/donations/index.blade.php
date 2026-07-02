<x-app-layout>
    @section('dashboard-title', 'Historial de Donaciones')

    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <p class="text-sm text-gray-500">Consulta, filtra y exporta las donaciones y ofrendas realizadas en línea.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('dashboard.donations.export', request()->query()) }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-lg text-sm transition-colors gap-2 shadow-sm hover:shadow-md cursor-pointer">
                <i class="fa-solid fa-file-excel"></i> Exportar a CSV (Excel)
            </a>
        </div>
    </div>

    <!-- Filters/Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('dashboard.donations.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por donante, correo, comentario o id de Stripe..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
            </div>
            
            <div class="w-full sm:w-48">
                <select name="status" class="block w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                    <option value="">Todos los estados</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completadas</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pendientes</option>
                    <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Fallidas</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-steel hover:bg-steel/90 text-white font-semibold px-4 py-2 rounded-lg text-sm transition-colors cursor-pointer">
                    Filtrar
                </button>
                @if($search || $status)
                    <a href="{{ route('dashboard.donations.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm transition-colors">
                        Limpiar
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Donations Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Donante</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Monto</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Comentario / Propósito</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ref. Stripe</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($donations as $donation)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $donation->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-navy">{{ $donation->donor_name }}</span>
                                    <span class="text-xs text-gray-500 font-mono">{{ $donation->donor_email }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-navy">
                                ${{ number_format($donation->amount, 2) }} {{ strtoupper($donation->currency) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($donation->status === 'completed')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Completada
                                    </span>
                                @elseif($donation->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Pendiente
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span> Fallida
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $donation->comment }}">
                                {{ $donation->comment ?: '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-400 font-mono">
                                @if($donation->stripe_session_id)
                                    <span title="{{ $donation->stripe_session_id }}">{{ substr($donation->stripe_session_id, 0, 16) }}...</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 italic">
                                No se encontraron registros de donaciones.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($donations->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $donations->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

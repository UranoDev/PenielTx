<x-app-layout>
    @section('dashboard-title', 'Detalle de Mensaje de Contacto')

    <div class="mb-8">
        <a href="{{ route('dashboard.contact_messages.index') }}" class="inline-flex items-center text-sm font-semibold text-steel hover:text-navy gap-1.5 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Volver a la bandeja de entrada
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Message Card -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-gold">Contenido del Mensaje</span>
                <h3 class="text-xl font-serif font-bold text-navy mt-1">{{ $contactMessage->subject }}</h3>
            </div>

            <!-- Message Body -->
            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 min-h-[150px]">
                <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-wrap font-sans">{{ $contactMessage->message }}</p>
            </div>

            <div class="flex justify-between items-center pt-2">
                <span class="text-xs text-gray-400">Recibido el: {{ $contactMessage->created_at->format('d/m/Y \a \l\a\s H:i:s') }}</span>
                
                <form action="{{ route('dashboard.contact_messages.destroy', $contactMessage) }}" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar este mensaje de contacto de forma permanente?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 font-semibold px-4 py-2 rounded-lg text-sm transition-colors gap-1.5 cursor-pointer">
                        <i class="fa-regular fa-trash-can"></i> Eliminar Mensaje
                    </button>
                </form>
            </div>
        </div>

        <!-- Sender Meta Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-gold">Datos del Remitente</span>
                <h4 class="text-lg font-bold text-navy mt-1">{{ $contactMessage->name }}</h4>
            </div>

            <div class="space-y-4">
                <div>
                    <span class="block text-xs font-bold text-gray-400 uppercase">Correo Electrónico</span>
                    <a href="mailto:{{ $contactMessage->email }}" class="text-sm font-semibold text-steel hover:text-navy transition-colors font-mono mt-0.5 block break-all">
                        {{ $contactMessage->email }}
                    </a>
                </div>

                <div>
                    <span class="block text-xs font-bold text-gray-400 uppercase">Estado de Lectura</span>
                    <div class="mt-1">
                        @if($contactMessage->read_at)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Leído ({{ $contactMessage->read_at->format('d/m/Y H:i') }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span> No leído
                            </span>
                        @endif
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <a href="mailto:{{ $contactMessage->email }}?subject=Re: {{ rawurlencode($contactMessage->subject) }}" class="w-full bg-gold hover:bg-gold/90 text-white font-semibold py-2.5 px-4 rounded-lg text-center flex items-center justify-center gap-2 text-sm shadow-sm hover:shadow-md transition-all">
                        <i class="fa-solid fa-reply"></i> Responder por Correo
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

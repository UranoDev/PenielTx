@extends('layouts.app')

@section('title', '¡Muchas Gracias por tu Ofrenda!')

@section('content')
    <section class="py-20 bg-light flex-grow flex items-center justify-center">
        <div class="max-w-xl w-full mx-auto px-4 sm:px-6">
            <div class="bg-white border border-sky/10 rounded-3xl p-8 sm:p-10 shadow-2xl text-center space-y-6 relative overflow-hidden">
                <!-- Top success banner decoration -->
                <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-amber-400 via-gold to-yellow-500"></div>

                <!-- Checked Shield Icon -->
                <div class="h-20 w-20 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center text-4xl mx-auto border border-emerald-100 shadow-sm animate-bounce">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="space-y-2">
                    <span class="text-xs font-bold tracking-wider text-gold uppercase">Pago Confirmado Exitosamente</span>
                    <h1 class="font-serif text-3xl font-bold text-navy">¡Muchas Gracias!</h1>
                    <p class="text-sm text-gray-500 leading-relaxed max-w-sm mx-auto">
                        Agradecemos profundamente tu generosidad. Tu aportación es fundamental para el sostenimiento y expansión de la obra de Dios en Tequisquiapan.
                    </p>
                </div>

                <!-- Donation Detail Card -->
                @if($donation)
                    <div class="bg-light p-6 rounded-2xl border border-sky/5 text-left space-y-3.5 text-sm">
                        <h3 class="font-serif font-bold text-navy text-center border-b border-sky/10 pb-2.5">Detalles del Aporte</h3>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Monto:</span>
                            <strong class="text-navy text-base font-semibold">${{ number_format($donation->amount, 2) }} {{ strtoupper($donation->currency) }}</strong>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Donante:</span>
                            <span class="text-gray-800 font-medium">{{ $donation->donor_name }}</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Correo:</span>
                            <span class="text-gray-800 font-mono text-xs">{{ $donation->donor_email }}</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Estado:</span>
                            <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 font-bold text-xs uppercase px-2.5 py-1 rounded-full">
                                <i class="fa-solid fa-circle text-[8px] animate-pulse"></i> Completado
                            </span>
                        </div>

                        @if($donation->comment)
                            <div class="border-t border-sky/10 pt-2.5">
                                <span class="text-gray-500 block mb-1">Comentario:</span>
                                <p class="text-xs text-gray-600 italic bg-white p-2.5 rounded-lg border border-sky/5 leading-relaxed">
                                    "{{ $donation->comment }}"
                                </p>
                            </div>
                        @endif

                        <div class="border-t border-sky/10 pt-2.5 text-center text-[10px] text-gray-400 font-mono">
                            Referencia: {{ $donation->stripe_session_id ? substr($donation->stripe_session_id, 0, 24) . '...' : 'N/A' }}
                        </div>
                    </div>
                @else
                    <div class="bg-light p-5 rounded-2xl border border-sky/5 text-center text-sm text-gray-500">
                        <i class="fa-solid fa-circle-info text-gold text-lg mb-1.5 block"></i>
                        Tu donación está siendo procesada de forma segura por Stripe. Recibirás una confirmación por correo electrónico muy pronto.
                    </div>
                @endif

                <p class="text-xs text-gray-500 italic font-serif leading-relaxed">
                    "Y el que da semilla al que siembra, y pan para comer, proveerá y multiplicará vuestra sementera, y aumentará los frutos de vuestra justicia..." — 2 Corintios 9:10
                </p>

                <!-- Navigation buttons -->
                <div class="pt-2 flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ url('/') }}" class="bg-navy hover:bg-navy/95 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition-all text-sm flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-house"></i> Volver al Inicio
                    </a>
                    <a href="{{ url('/donaciones') }}" class="bg-gold hover:bg-gold/90 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition-all text-sm flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-heart"></i> Ofrendar Nuevamente
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

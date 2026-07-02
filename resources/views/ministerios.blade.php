@extends('layouts.app')

@section('title', 'Ministerios y Células')

@section('content')
    <!-- HERO SECTION -->
    <section class="relative bg-navy text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=1600&auto=format&fit=crop" alt="Ministerios" class="w-full h-full object-cover object-center opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-navy/95 to-navy/70"></div>
            <div class="absolute inset-0 bg-black/20"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center drop-shadow-xl">
            <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3 drop-shadow-md">Haciendo vida en comunidad</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold mb-6">Comunidad y Ministerios</h1>
            <p class="text-lg sm:text-xl text-sky-50 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-lg">
                Descubre los diversos espacios diseñados para cultivar la fe, crecer en comunión y poner tus dones al servicio de los demás.
            </p>
        </div>
    </section>

    <!-- MAIN MINISTRIES SECTION -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Nuestras Comunidades</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Ministerios y Grupos de Conexión</h2>
                <p class="text-gray-600">
                    En la Iglesia Peniel, nos organizamos en ministerios y células dinámicas que se reúnen periódicamente para compartir, servir y crecer juntos.
                </p>
            </div>

            <!-- Alternating Layout / List of Ministries -->
            <div class="space-y-24">
                @forelse($ministries as $index => $ministry)
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                        <!-- Image Block: Alternating left/right on desktop -->
                        <div class="lg:col-span-6 {{ $index % 2 === 1 ? 'order-last lg:order-first' : '' }} relative">
                            <div class="absolute -inset-1.5 bg-gradient-to-r {{ $index % 2 === 0 ? 'from-amber-400 to-gold' : 'from-indigo-500 to-steel' }} rounded-3xl blur opacity-20"></div>
                            <div class="relative bg-white p-3 rounded-3xl shadow-xl">
                                @if($ministry->image_path)
                                    <img src="{{ $ministry->image_path }}" alt="{{ $ministry->name }}" class="w-full rounded-2xl object-cover h-[350px]">
                                @else
                                    <div class="w-full rounded-2xl bg-gradient-to-br from-navy to-[#071333] h-[350px] flex flex-col items-center justify-center text-white p-6 text-center">
                                        <div class="h-20 w-20 rounded-full bg-gold/15 text-gold flex items-center justify-center text-4xl mb-4 border border-gold/30">
                                            <i class="fa-solid fa-people-group"></i>
                                        </div>
                                        <span class="font-serif text-2xl font-bold block mb-1">{{ $ministry->name }}</span>
                                        <span class="text-xs text-sky-200/70 font-mono tracking-wider uppercase">Peniel Tequis</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Text Block -->
                        <div class="lg:col-span-6 space-y-6">
                            <span class="inline-flex items-center gap-1.5 {{ $index % 2 === 0 ? 'bg-amber-500/10 text-amber-600 border-amber-500/20' : 'bg-indigo-500/10 text-indigo-600 border-indigo-500/20' }} font-bold text-xs uppercase px-3 py-1 rounded-full border">
                                @if($ministry->location_id)
                                    <i class="fa-solid fa-map-location-dot"></i> {{ $ministry->location->name }}
                                @else
                                    <i class="fa-solid fa-house-chimney"></i> En Hogares / Virtual
                                @endif
                            </span>
                            
                            <h3 class="font-serif text-2xl sm:text-3.5xl font-bold text-navy leading-tight">
                                {{ $ministry->name }}
                            </h3>
                            
                            <p class="text-gray-600 leading-relaxed text-sm sm:text-base">
                                {{ $ministry->description }}
                            </p>

                            <!-- Meta info: Schedule and Next Occurrences -->
                            <div class="bg-light p-6 rounded-2xl border border-sky/10 space-y-3.5 text-sm">
                                <div class="flex items-center gap-2.5 text-gray-700">
                                    <i class="fa-regular fa-clock text-gold text-base shrink-0"></i>
                                    <span><strong>Horario establecido:</strong> {{ $ministry->schedule_text }}</span>
                                </div>
                                
                                @php
                                    $nextOccurrence = $ministry->getNextOccurrence();
                                @endphp
                                @if($nextOccurrence)
                                    <div class="flex items-center gap-2.5 text-emerald-800 bg-emerald-500/10 px-3.5 py-2.5 rounded-xl border border-emerald-500/10 w-fit">
                                        <i class="fa-solid fa-calendar-day text-emerald-600 text-base"></i>
                                        <span class="font-medium text-xs sm:text-sm">
                                            <strong>Próxima reunión:</strong> {{ $nextOccurrence->translatedFormat('l, d \d\e F \a \l\a\s H:i') }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            @if(!$ministry->location_id)
                                <div>
                                    <a href="{{ url('/contacto') }}" class="inline-flex items-center gap-2 text-gold hover:text-navy transition-colors font-semibold text-sm">
                                        <i class="fa-solid fa-handshake-angle"></i> ¿Cómo unirme a este grupo? Escríbenos <i class="fa-solid fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-light rounded-3xl border border-sky/10">
                        <i class="fa-solid fa-circle-info text-sky text-4xl mb-3"></i>
                        <p class="text-gray-500 italic text-sm">Por el momento no se han registrado ministerios. Vuelve pronto.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- JOIN CALL TO ACTION -->
    <section class="py-16 bg-light border-t border-sky/10 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-navy">¿Quieres involucrarte o tienes alguna duda?</h2>
            <p class="text-gray-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Queremos ayudarte a encontrar la comunidad ideal para ti y tu familia. Escríbenos hoy mismo o solicita consejería pastoral.
            </p>
            <div class="flex flex-wrap justify-center gap-4 pt-2">
                <x-cta href="{{ url('/contacto') }}" variant="gold" icon="fa-solid fa-envelope">
                    Contactar Líder
                </x-cta>
                <x-cta href="https://wa.me/{{ preg_replace('/[^0-9]/', '', function_exists('setting') ? setting('whatsapp_number', '52123456789') : '52123456789') }}" target="_blank" variant="whatsapp" icon="fa-brands fa-whatsapp">
                    Enviar WhatsApp
                </x-cta>
            </div>
        </div>
    </section>
@endsection

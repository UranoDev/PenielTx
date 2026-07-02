@extends('layouts.app')

@section('title', 'Recursos Multimedia')

@section('content')
    <!-- HERO SECTION -->
    <section class="relative bg-navy text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1516280440614-37939bbacd6a?q=80&w=1600&auto=format&fit=crop" alt="Recursos" class="w-full h-full object-cover object-center opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-navy/95 to-navy/70"></div>
            <div class="absolute inset-0 bg-black/20"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center drop-shadow-xl">
            <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3 drop-shadow-md">Enseñanza y Edificación Continua</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold mb-6">Recursos y Prédicas</h1>
            <p class="text-lg sm:text-xl text-sky-50 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-lg">
                Profundiza en las Escrituras a través de nuestros mensajes dominicales, series de enseñanza bíblica y recursos multimedia para toda la familia.
            </p>
        </div>
    </section>

    <!-- CONTENT SECTION -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Livestreaming Hero Banner -->
            <div class="bg-gradient-to-r from-red-500/10 via-light to-navy/5 p-6 sm:p-8 rounded-3xl border border-red-500/10 flex flex-col md:flex-row justify-between items-center gap-6 shadow-sm mb-16">
                <div class="flex items-center gap-4 text-center md:text-left flex-col md:flex-row">
                    <div class="h-14 w-14 rounded-full bg-red-600 text-white flex items-center justify-center animate-pulse shadow-lg shadow-red-600/30">
                        <i class="fa-solid fa-tower-broadcast text-2xl"></i>
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-1 bg-red-600 text-white font-bold text-[10px] uppercase px-2 py-0.5 rounded-full mb-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-white inline-block animate-ping"></span> En Vivo
                        </span>
                        <h2 class="font-serif text-xl sm:text-2xl font-bold text-navy">Cultos Dominicales en Tiempo Real</h2>
                        <p class="text-gray-600 text-xs mt-1 leading-relaxed">
                            Todos los domingos a las 11:00 AM. Conéctate a nuestra transmisión híbrida y sé parte de la congregación desde cualquier lugar.
                        </p>
                    </div>
                </div>
                <a href="https://www.youtube.com/watch?v={{ $liveVideoId }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3.5 rounded-full shadow-md hover:shadow-red-600/20 hover:-translate-y-0.5 transition-all flex items-center gap-2 text-sm shrink-0">
                    <i class="fa-brands fa-youtube text-lg"></i> Ver Transmisión en Vivo
                </a>
            </div>

            <!-- Featured Sermon player -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start mb-20">
                <!-- Video embed player frame -->
                <div class="lg:col-span-8 space-y-4">
                    <div class="relative aspect-video rounded-3xl overflow-hidden shadow-xl border border-sky/5 bg-navy">
                        <iframe id="youtube-player" src="https://www.youtube.com/embed/{{ $featuredVideoId }}" class="absolute inset-0 w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>

                <!-- Sermon Meta Information card -->
                <div class="lg:col-span-4 bg-light p-6 sm:p-8 rounded-3xl border border-sky/10 shadow-sm space-y-5">
                    <div>
                        @if($featuredSeries)
                            <span class="inline-block bg-gold/15 text-gold text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-2">
                                Serie: {{ $featuredSeries }}
                            </span>
                        @endif
                        <h3 class="font-serif text-2xl font-bold text-navy leading-tight" id="featured-title">{{ $featuredTitle }}</h3>
                        
                        <div class="flex flex-wrap gap-4 text-xs text-gray-500 mt-3 border-b border-sky/10 pb-4">
                            @if($featuredSpeaker)
                                <span><i class="fa-solid fa-user text-gold mr-1"></i> {{ $featuredSpeaker }}</span>
                            @endif
                            @if($featuredDate)
                                <span><i class="fa-solid fa-calendar-day text-gold mr-1"></i> {{ $featuredDate }}</span>
                            @endif
                            @if($featuredPassage)
                                <span class="font-mono text-navy font-semibold"><i class="fa-solid fa-book text-gold mr-1"></i> {{ $featuredPassage }}</span>
                            @endif
                        </div>
                    </div>

                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed" id="featured-description">
                        {{ $featuredDescription ?: 'Este mensaje forma parte del archivo de enseñanzas de la iglesia Peniel.' }}
                    </p>

                    <!-- Interactive Selector -->
                    <div class="pt-4 border-t border-sky/10">
                        <label for="sermon-selector" class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Seleccionar Prédica / Video</label>
                        <select id="sermon-selector" onchange="window.location.href = '{{ url('/recursos') }}?v=' + this.value" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold text-xs bg-white text-navy font-semibold cursor-pointer shadow-sm">
                            <option value="">-- Elige un mensaje del catálogo --</option>
                            @if($sermons->isNotEmpty())
                                <optgroup label="Últimas Prédicas Dominicales">
                                    @foreach($sermons as $s)
                                        <option value="{{ $s->youtube_video_id }}" {{ $featuredVideoId === $s->youtube_video_id ? 'selected' : '' }}>
                                            {{ $s->title }} {{ $s->passage ? '('.$s->passage.')' : '' }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(count($recentVideos) > 0)
                                <optgroup label="Videos Recientes del Canal">
                                    @foreach($recentVideos as $v)
                                        <option value="{{ $v['video_id'] }}" {{ $featuredVideoId === $v['video_id'] ? 'selected' : '' }}>
                                            {{ $v['title'] }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                        <p class="text-[10px] text-gray-400 mt-1.5">El reproductor se actualizará de forma dinámica al elegir un mensaje diferente.</p>
                    </div>
                </div>
            </div>

            <!-- OTHER SERMONS ARCHIVE GRID -->
            @if($sermons->isNotEmpty())
                <div class="mb-20">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                        <div>
                            <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-1">Catálogo Histórico</span>
                            <h3 class="font-serif text-2xl sm:text-3xl font-bold text-navy">Prédicas Anteriores</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($sermons as $s)
                            <!-- Sermon Card -->
                            <div class="bg-light rounded-3xl border border-sky/10 overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
                                <div class="relative aspect-video shrink-0 bg-navy overflow-hidden">
                                    <img src="https://img.youtube.com/vi/{{ $s->youtube_video_id }}/0.jpg" alt="{{ $s->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                    <a href="{{ url('/recursos?v=' . $s->youtube_video_id) }}" class="absolute inset-0 bg-navy/20 flex items-center justify-center hover:bg-navy/40 transition-colors">
                                        <span class="h-12 w-12 rounded-full bg-white text-navy flex items-center justify-center shadow-lg transform hover:scale-110 transition-transform">
                                            <i class="fa-solid fa-play text-lg pl-1 text-[#001243]"></i>
                                        </span>
                                    </a>
                                </div>
                                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                                    <div class="space-y-2">
                                        @if($s->series)
                                            <span class="text-[10px] font-bold text-gold uppercase tracking-wide bg-gold/10 px-2.5 py-0.5 rounded-full">
                                                {{ $s->series }}
                                            </span>
                                        @endif
                                        <h4 class="font-serif font-bold text-navy text-lg line-clamp-2">
                                            <a href="{{ url('/recursos?v=' . $s->youtube_video_id) }}" class="hover:text-gold transition-colors">{{ $s->title }}</a>
                                        </h4>
                                        <p class="text-gray-600 text-xs leading-relaxed line-clamp-3">
                                            {{ $s->description ?: 'Escucha este valioso mensaje predicado en la congregación Peniel.' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center justify-between text-xs text-gray-500 pt-3 border-t border-sky/5">
                                        <span><i class="fa-solid fa-user text-gold mr-1"></i> {{ $s->speaker ?: 'Pastor Peniel' }}</span>
                                        <span><i class="fa-solid fa-calendar-day text-gold mr-1"></i> {{ $s->preached_at ? $s->preached_at->format('d/m/Y') : '' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- UPCOMING EVENTS/ACTIVITIES SECTION -->
            <div>
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-1">Reuniones Clave</span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-bold text-navy">Próximas Actividades y Servicios</h3>
                    <p class="text-gray-600 text-xs sm:text-sm mt-1">
                        Súmate de manera presencial o híbrida a nuestras próximas reuniones semanales y cultos principales.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-5xl mx-auto">
                    @forelse($upcomingServices as $service)
                        @php
                            $month = $service->next_date ? $service->next_date->translatedFormat('F') : '';
                            $day = $service->next_date ? $service->next_date->format('d') : '';
                            $dayName = $service->next_date ? $service->next_date->translatedFormat('l') : '';
                            $time = $service->schedule_time ? \Carbon\Carbon::createFromFormat('H:i:s', $service->schedule_time)->format('h:i A') : '';
                        @endphp
                        
                        <div class="bg-light p-6 sm:p-8 rounded-3xl border border-sky/10 shadow-sm hover:shadow-md transition-shadow flex flex-col sm:flex-row gap-6">
                            <!-- Date Box -->
                            <div class="h-24 w-24 bg-navy text-white rounded-2xl flex flex-col items-center justify-center shrink-0 border border-white/10 shadow-md self-start sm:self-center">
                                <span class="text-[10px] text-gold uppercase tracking-wider font-bold">{{ substr($month, 0, 4) }}</span>
                                <span class="text-3xl font-bold leading-none mt-1">{{ $day }}</span>
                                <span class="text-[9px] text-sky-200 mt-1 capitalize">{{ substr($dayName, 0, 5) }}</span>
                            </div>
                            
                            <!-- Details -->
                            <div class="space-y-2 flex flex-col justify-between">
                                <div>
                                    @if($service->location)
                                        <span class="inline-block bg-gold/15 text-gold text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full">
                                            {{ $service->location->name }}
                                        </span>
                                    @endif
                                    <h4 class="font-serif text-xl font-bold text-navy mt-2">{{ $service->name }}</h4>
                                    <p class="text-gray-600 text-xs leading-relaxed mt-1">
                                        {{ $service->description }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-4 text-xs text-gray-500 pt-2">
                                    <span><i class="fa-solid fa-clock text-gold mr-1"></i> {{ $time }}</span>
                                    @if($service->location)
                                        <span><i class="fa-solid fa-location-dot text-gold mr-1"></i> {{ $service->location->address }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center text-gray-500 italic py-10">
                            No hay servicios dominicales próximos programados actualmente.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
@endsection

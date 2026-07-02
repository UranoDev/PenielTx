@extends('layouts.app')

@section('title', 'Bienvenido')

@section('content')
    <!-- HERO SECTION (14-01) -->
    <section class="relative bg-navy text-white min-h-[90vh] flex items-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            @if(setting('hero_image'))
                <img src="{{ asset('storage/' . setting('hero_image')) }}" alt="Iglesia Peniel Tequis" class="w-full h-full object-cover object-center opacity-30">
            @else
                <img src="https://images.unsplash.com/photo-1519491050282-cf00c82424b4?q=80&w=1600&auto=format&fit=crop" alt="Iglesia Peniel Tequis" class="w-full h-full object-cover object-center opacity-30">
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/90 to-navy/40"></div>
            <!-- Darker overlay to ensure text contrast -->
            <div class="absolute inset-0 bg-black/20"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="max-w-3xl drop-shadow-xl">
                <!-- Little Tag -->
                <span class="inline-flex items-center gap-2 bg-gold text-navy px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-6 animate-pulse">
                    <i class="fa-solid fa-church"></i> {{ setting('hero_subtitle', 'Iglesia Cristiana Peniel') }}
                </span>
                
                <!-- Main Title -->
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    @php
                        $heroTitle = setting('hero_title', 'Un lugar para conocer a Dios y caminar en comunidad');
                        // Highlight 'comunidad' or similar words if they exist
                        $heroTitleHtml = str_ireplace('comunidad', '<span class="text-gold">comunidad</span>', e($heroTitle));
                    @endphp
                    {!! $heroTitleHtml !!}
                </h1>
                
                <!-- Slogan/Purpose -->
                <p class="text-lg sm:text-xl text-sky-50 font-medium leading-relaxed mb-10 max-w-2xl drop-shadow-lg">
                    {{ setting('hero_description', '"Un lugar para sanar, crecer y compartir el amor de Dios." Somos una congregación en Tequisquiapan, Querétaro, listos para recibirte con los brazos abiertos.') }}
                </p>
                
                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-4">
                    <a href="{{ setting('hero_cta_link', '#horarios-ubicacion') }}" class="bg-gold hover:bg-gold/90 text-navy font-bold px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2">
                        <i class="fa-regular fa-calendar-days"></i> {{ setting('hero_cta_text', 'Planifica tu visita') }}
                    </a>
                    <a href="{{ url('/recursos') }}" class="bg-navy/50 hover:bg-navy border border-white/20 hover:border-white/40 text-white font-medium px-8 py-4 rounded-full backdrop-blur-sm hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2">
                        <i class="fa-brands fa-youtube text-lg text-red-500"></i> Ver prédicas
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- WELCOME SECTION (14-02) -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">
                <!-- Welcome Images Collage (Clean and Modern) -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="relative">
                        <div class="absolute -inset-1.5 bg-gradient-to-r from-gold to-steel rounded-3xl blur opacity-30"></div>
                        <div class="relative bg-white p-3 rounded-3xl shadow-xl">
                            @if(setting('welcome_image'))
                                <img src="{{ asset('storage/' . setting('welcome_image')) }}" alt="Comunidad Peniel" class="w-full rounded-2xl object-cover h-[350px]">
                            @else
                                <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=1200&auto=format&fit=crop" alt="Comunidad Peniel" class="w-full rounded-2xl object-cover h-[350px]">
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Welcome Text -->
                <div class="lg:col-span-7">
                    <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">{{ setting('welcome_tagline', 'Nuestra Esencia') }}</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-6">{{ setting('welcome_title', 'Aquí hay un lugar para ti y tu familia') }}</h2>
                    
                    <div class="space-y-5 text-gray-600 leading-relaxed text-base">
                        @if(setting('welcome_content'))
                            {!! nl2br(e(setting('welcome_content'))) !!}
                        @else
                            <p>
                                Creemos firmemente en que Dios tiene un propósito maravilloso para cada vida. En la <strong>Iglesia Peniel Tequis</strong>, no nos importa de dónde vienes ni en qué etapa de tu camino espiritual te encuentres; nuestro deseo es ser un refugio de amor, sanidad y restauración.
                            </p>
                            <p>
                                Nos reunimos para adorar a Jesús, ser instruidos de manera fiel y práctica en Su Palabra, y construir lazos de comunidad reales y significativos. Queremos caminar a tu lado, apoyándote para que puedas crecer en tu fe y compartir la luz del evangelio con tu entorno.
                            </p>
                        @endif
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ url('/quienes-somos') }}" class="inline-flex items-center gap-2 text-navy hover:text-gold font-semibold transition-colors duration-300 border-b border-navy hover:border-gold pb-1">
                            Conoce más sobre nuestra fe e historia <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SCHEDULES & LOCATION SECTION (14-03 & 14-05) -->
    <section id="horarios-ubicacion" class="py-20 bg-navy text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-radial-gradient from-navy via-navy to-[#03091B] opacity-50 pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Horarios y Ubicación</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold mb-4">Acompáñanos en nuestras reuniones</h2>
                <p class="text-sky-100/70 font-light">
                    Queremos que tu visita sea lo más cómoda posible. Encuéntranos de manera presencial o conéctate en línea a nuestras transmisiones.
                </p>
            </div>

            <!-- Schedules Grid & Map Card -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">
                <!-- Cards Container -->
                <div class="lg:col-span-7 space-y-6 flex flex-col justify-between">
                    <span class="sr-only">Reunión General de Domingo</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @forelse($services as $service)
                            <!-- Dynamic Service Card -->
                            <div class="bg-white/5 border border-white/10 hover:border-gold/40 p-8 rounded-2xl transition-all duration-300 hover:shadow-lg group flex flex-col justify-between">
                                <div>
                                    <div class="h-12 w-12 rounded-xl bg-gold/15 text-gold flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                                        @if(Str::contains(strtolower($service->name), ['estudio', 'biblia', 'enseñanza']))
                                            <i class="fa-solid fa-book-open"></i>
                                        @else
                                            <i class="fa-regular fa-calendar-check"></i>
                                        @endif
                                    </div>
                                    <h3 class="font-serif text-xl font-bold mb-2 text-gold">{{ $service->name }}</h3>
                                    <p class="text-sm text-sky-100/60 uppercase tracking-widest font-semibold mb-3">
                                        @if(is_array($service->schedule_days))
                                            {{ implode(', ', array_map(function($day) {
                                                $days = [
                                                    'Sunday' => 'Domingo', 'Monday' => 'Lunes', 'Tuesday' => 'Martes',
                                                    'Wednesday' => 'Miércoles', 'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado'
                                                ];
                                                return $days[$day] ?? $day;
                                            }, $service->schedule_days)) }}
                                        @else
                                            Servicio
                                        @endif
                                    </p>
                                    <p class="text-xs text-sky-100/75 line-clamp-2 mb-4">{{ $service->description }}</p>
                                    <div class="text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                        <i class="fa-regular fa-clock text-gold"></i> 
                                        {{ \Carbon\Carbon::parse($service->schedule_time)->format('h:i A') }}
                                        @if($service->schedule_end_time)
                                            - {{ \Carbon\Carbon::parse($service->schedule_end_time)->format('h:i A') }}
                                        @endif
                                    </div>
                                </div>
                                
                                @php
                                    $nextOccur = $service->getNextOccurrence();
                                @endphp
                                @if($nextOccur)
                                    <div class="mt-4 pt-4 border-t border-white/10 text-xs text-sky-100/50">
                                        <i class="fa-regular fa-hourglass-half mr-1 text-gold"></i> 
                                        Próxima: {{ $nextOccur->translatedFormat('l d \d\e M, h:i A') }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <!-- Fallback Sunday Service -->
                            <div class="bg-white/5 border border-white/10 hover:border-gold/40 p-8 rounded-2xl transition-all duration-300 hover:shadow-lg group">
                                <div class="h-12 w-12 rounded-xl bg-gold/15 text-gold flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                                    <i class="fa-regular fa-calendar-check"></i>
                                </div>
                                <h3 class="font-serif text-xl font-bold mb-2 text-gold">Domingos</h3>
                                <p class="text-sm text-sky-100/60 uppercase tracking-widest font-semibold mb-3">Reunión General</p>
                                <div class="text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                    <i class="fa-regular fa-clock text-gold"></i> 11:00 AM
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-emerald-500/20 text-emerald-300 px-3 py-1 rounded-full border border-emerald-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Presencial e Híbrido
                                </span>
                                <div class="mt-4 pt-4 border-t border-white/10 text-xs text-sky-100/50">
                                    <i class="fa-regular fa-hourglass-half mr-1 text-gold"></i> Próxima: Domingo 11:00 AM
                                </div>
                            </div>

                            <!-- Fallback Midweek Service -->
                            <div class="bg-white/5 border border-white/10 hover:border-gold/40 p-8 rounded-2xl transition-all duration-300 hover:shadow-lg group">
                                <div class="h-12 w-12 rounded-xl bg-gold/15 text-gold flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-book-open"></i>
                                </div>
                                <h3 class="font-serif text-xl font-bold mb-2 text-gold">Miércoles</h3>
                                <p class="text-sm text-sky-100/60 uppercase tracking-widest font-semibold mb-3">Estudio Bíblico</p>
                                <div class="text-white font-semibold text-lg mb-4 flex items-center gap-2">
                                    <i class="fa-regular fa-clock text-gold"></i> 07:00 PM
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-sky-500/20 text-sky-300 px-3 py-1 rounded-full border border-sky-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span> Presencial
                                </span>
                                <div class="mt-4 pt-4 border-t border-white/10 text-xs text-sky-100/50">
                                    <i class="fa-regular fa-hourglass-half mr-1 text-gold"></i> Próxima: Miércoles 07:00 PM
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Location & Parking Details Card -->
                    <div class="bg-white/5 border border-white/10 p-8 rounded-2xl">
                        <h4 class="font-serif text-lg font-bold text-gold mb-3"><i class="fa-solid fa-circle-info mr-2"></i>Información Adicional</h4>
                        <ul class="space-y-3 text-sky-100/80 text-sm">
                            <li class="flex items-start gap-2.5">
                                <i class="fa-solid fa-square-parking text-gold mt-1"></i>
                                <span><strong>Estacionamiento gratuito:</strong> Contamos con área de estacionamiento seguro en el templo y accesos adaptados para sillas de ruedas.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <i class="fa-solid fa-children text-gold mt-1"></i>
                                <span><strong>Servicio de Cuna y Niños:</strong> Durante el servicio de los domingos a las 11:00 AM, abrimos clases especiales para niños de todas las edades en un ambiente seguro.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Google Maps Card (14-05) -->
                <div class="lg:col-span-5 bg-white/5 border border-white/10 p-6 rounded-2xl flex flex-col justify-between shadow-xl">
                    <div class="mb-4">
                        <div class="flex items-start gap-3">
                            <div class="h-10 w-10 rounded-lg bg-gold/15 text-gold flex items-center justify-center text-lg shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <h3 class="font-serif font-bold text-xl text-white">¿Dónde nos encontramos?</h3>
                                <p class="text-sm text-sky-100/70 mt-1">
                                    {{ $location ? $location->name : 'Iglesia Cristiana Peniel' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Map Iframe Container -->
                    <div class="bg-slate-900 border border-white/10 rounded-xl overflow-hidden h-[240px] relative group my-4">
                        @if($location)
                            <iframe class="absolute inset-0 w-full h-full" frameborder="0" style="border:0" 
                                src="https://maps.google.com/maps?q={{ urlencode($location->address) }}&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                                allowfullscreen>
                            </iframe>
                        @else
                            <div class="absolute inset-0 bg-slate-800 flex flex-col items-center justify-center text-center p-4">
                                <i class="fa-solid fa-map-location-dot text-4xl text-sky/50 mb-3 group-hover:scale-110 transition-transform"></i>
                                <span class="text-sm font-semibold text-sky-200">Calle Colegio Militar #12</span>
                                <span class="text-xs text-sky-100/50 mt-1">Barrio de la Magdalena, Tequisquiapan, Qro.</span>
                            </div>
                        @endif
                    </div>

                    @php
                        $mapAddress = $location ? $location->address : 'Calle Colegio Militar 12, Barrio de la Magdalena, Tequisquiapan, Qro.';
                    @endphp
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapAddress) }}" target="_blank" class="w-full bg-gold hover:bg-gold/90 text-navy font-bold py-3 px-4 rounded-xl text-center flex items-center justify-center gap-2 transition-all duration-300">
                        <i class="fa-solid fa-route"></i> Abrir en Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- WHAT TO EXPECT SECTION (14-04) -->
    <section class="py-20 bg-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">¿Qué Puedes Esperar?</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Tu primera visita con nosotros</h2>
                <p class="text-gray-600">
                    Entendemos que visitar una iglesia por primera vez puede generar dudas. Queremos que te sientas como en casa desde el primer momento.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Praise -->
                <div class="bg-white p-8 rounded-2xl border border-sky/10 shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="h-12 w-12 rounded-xl bg-gold/10 text-gold flex items-center justify-center text-xl mb-6">
                        <i class="fa-solid fa-music"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-navy mb-3">Alabanza Vibrante</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Expresamos nuestro amor a Dios a través de música contemporánea e himnos clásicos enfocados en adorar y glorificar el nombre de Jesús, preparando el corazón para Su Palabra.
                    </p>
                </div>

                <!-- Bible Teaching -->
                <div class="bg-white p-8 rounded-2xl border border-sky/10 shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="h-12 w-12 rounded-xl bg-gold/10 text-gold flex items-center justify-center text-xl mb-6">
                        <i class="fa-solid fa-book-bible"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-navy mb-3">Enseñanza Bíblica</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Nuestras prédicas y sermones son prácticos, inspiradores y centrados fielmente en las Escrituras. Buscamos aplicar las verdades eternas de la Biblia a los desafíos de la vida diaria.
                    </p>
                </div>

                <!-- Community -->
                <div class="bg-white p-8 rounded-2xl border border-sky/10 shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="h-12 w-12 rounded-xl bg-gold/10 text-gold flex items-center justify-center text-xl mb-6">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-navy mb-3">Comunidad de Gracia</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Encontrarás un ambiente de gracia, sin juicio ni legalismo. Somos personas ordinarias, imperfectas, caminando juntas y aprendiendo a experimentar la plenitud del amor divino.
                    </p>
                </div>
            </div>

            <!-- Credos/Doctrina Section (14-04) -->
            @if($creeds->isNotEmpty())
                <div class="mt-20">
                    <div class="text-center max-w-3xl mx-auto mb-12">
                        <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Nuestra Doctrina</span>
                        <h3 class="font-serif text-3xl font-bold text-navy">En qué creemos</h3>
                        <p class="text-gray-600 mt-2">Nuestros credos y fundamentos doctrinales clave sustentados en las Escrituras</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($creeds as $creed)
                            <div class="bg-white p-8 rounded-3xl border border-sky/10 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="h-12 w-12 rounded-xl bg-gold/10 text-gold flex items-center justify-center text-xl mb-6">
                                        <i class="fa-solid fa-cross"></i>
                                    </div>
                                    <h4 class="font-serif text-xl font-bold text-navy mb-3">{{ $creed->name }}</h4>
                                    <p class="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3">
                                        {{ $creed->short_description }}
                                    </p>
                                </div>
                                <a href="{{ route('creeds.show', $creed) }}" class="text-navy hover:text-gold font-bold text-sm inline-flex items-center gap-1.5 transition-colors group">
                                    Leer Declaración de Fe <i class="fa-solid fa-chevron-right text-xs group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Credos/Doctrina Callout Card Fallback -->
                <div class="mt-16 bg-gradient-to-r from-steel to-navy rounded-3xl p-8 sm:p-12 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute right-0 top-0 bottom-0 opacity-10 pointer-events-none hidden lg:block">
                        <i class="fa-solid fa-cross text-[250px] text-white -translate-y-12 translate-x-12"></i>
                    </div>
                    <div class="max-w-2xl relative z-10">
                        <span class="inline-block bg-gold text-white font-bold text-xs uppercase px-3 py-1 rounded-full mb-4">Nuestra Doctrina</span>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold mb-4">¿En qué creemos?</h3>
                        <p class="text-sky-100/90 leading-relaxed text-sm sm:text-base mb-6">
                            La Iglesia Peniel tiene una sólida base teológica de carácter evangélico y protestante. Sostenemos firmemente que la Biblia es nuestra máxima norma de fe y conducta, y que la salvación es solo por gracia a través de la fe en Jesucristo.
                        </p>
                        <a href="{{ url('/quienes-somos#doctrina') }}" class="inline-flex items-center gap-2 bg-gold hover:bg-gold/90 text-navy font-bold px-6 py-3 rounded-full transition-colors">
                            Ver Declaración de Fe <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- LATEST MESSAGE PREACHING SECTION -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <!-- Video Preach iframe / Player -->
                <div class="lg:col-span-7">
                    <div class="relative bg-slate-900 border border-sky/10 rounded-3xl overflow-hidden aspect-video shadow-xl">
                        @if($latestSermon)
                            <iframe src="https://www.youtube.com/embed/{{ $latestSermon->youtube_video_id }}" class="absolute inset-0 w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        @else
                            <!-- Fallback Video Preach Mockup -->
                            <img src="https://images.unsplash.com/photo-1490122417551-6ee9691429d0?q=80&w=1200&auto=format&fit=crop" alt="Prédica Dominical" class="w-full h-full object-cover opacity-60">
                            <div class="absolute inset-0 bg-navy/20 flex items-center justify-center">
                                <a href="https://youtube.com" target="_blank" class="h-20 w-20 rounded-full bg-gold text-white flex items-center justify-center text-3xl shadow-lg hover:scale-110 active:scale-95 transition-all duration-300">
                                    <i class="fa-solid fa-play ml-1"></i>
                                </a>
                            </div>
                            <!-- Bottom Info Overlay -->
                            <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black via-black/80 to-transparent text-white">
                                <span class="text-xs bg-gold text-navy font-bold px-2 py-0.5 rounded uppercase tracking-wider mb-2 inline-block">Último Mensaje</span>
                                <h4 class="font-serif text-lg sm:text-xl font-bold">Caminando con Fe en la Tormenta</h4>
                                <p class="text-xs text-gray-300 mt-1">Serie: Vida Abundante · Pr. Principal</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Info Content -->
                <div class="lg:col-span-5">
                    <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Recursos y Multimedia</span>
                    <h2 class="font-serif text-3xl font-bold text-navy mb-6">
                        @if($latestSermon)
                            {{ $latestSermon->title }}
                        @else
                            Alimento espiritual para tu semana
                        @endif
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        @if($latestSermon)
                            {{ $latestSermon->description }}
                        @else
                            Si no pudiste asistir a nuestra reunión de fin de semana, o deseas repasar y profundizar en la enseñanza que compartimos, ponemos a tu alcance todo nuestro archivo multimedia de prédicas.
                        @endif
                    </p>
                    
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3 text-sm text-gray-700">
                            <i class="fa-brands fa-youtube text-red-600 text-lg mt-0.5 animate-pulse"></i>
                            <span><strong>Transmisión en Vivo:</strong> Conéctate en tiempo real todos los domingos a las 11:00 AM desde nuestro canal de YouTube.</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-700">
                            <i class="fa-solid fa-podcast text-indigo-600 text-lg mt-0.5"></i>
                            <span><strong>Serie Completa de Prédicas:</strong> Mensajes bíblicos organizados por temas y libros, disponibles en audio y video.</span>
                        </li>
                    </ul>

                    <div class="flex flex-wrap gap-4">
                        <a href="{{ url('/recursos') }}" class="bg-navy hover:bg-navy/90 text-white font-semibold px-6 py-3.5 rounded-full shadow-md transition-colors flex items-center gap-2 text-sm">
                            <i class="fa-solid fa-clapperboard"></i> Explorar Archivo
                        </a>
                        <a href="{{ setting('youtube_url', 'https://youtube.com') }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3.5 rounded-full shadow-md transition-colors flex items-center gap-2 text-sm">
                            <i class="fa-brands fa-youtube"></i> Ir a YouTube
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MINISTRIES TEASER SECTION -->
    <section class="py-20 bg-light border-t border-sky/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Vida de Comunidad</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Nuestros Ministerios</h2>
                <p class="text-gray-600">
                    La vida cristiana se vive mejor acompañados. Contamos con ministerios diseñados para conectar con personas en tu misma etapa de vida.
                </p>
            </div>

            <!-- Previews -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($ministries->take(3) as $ministry)
                    <!-- Dynamic Ministry Card -->
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group border border-sky/5 flex flex-col justify-between">
                        <div>
                            <div class="h-48 overflow-hidden relative">
                                @if($ministry->image_path)
                                    <img src="{{ asset('storage/' . $ministry->image_path) }}" alt="{{ $ministry->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=600&auto=format&fit=crop" alt="{{ $ministry->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-navy/35 to-transparent"></div>
                                <span class="absolute bottom-4 left-4 bg-gold text-white font-bold text-xs uppercase px-3 py-1 rounded-full">Ministerio</span>
                            </div>
                            <div class="p-6">
                                <h3 class="font-serif text-xl font-bold text-navy mb-2">{{ $ministry->name }}</h3>
                                <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                                    {{ $ministry->description }}
                                </p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ url('/ministerios#' . Str::slug($ministry->name)) }}" class="text-navy hover:text-gold font-bold text-sm flex items-center gap-1.5 group/link transition-colors">
                                Ver detalles <i class="fa-solid fa-chevron-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Fallback Kids Ministry -->
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group border border-sky/5 flex flex-col justify-between">
                        <div>
                            <div class="h-48 overflow-hidden relative">
                                <img src="https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?q=80&w=600&auto=format&fit=crop" alt="Peniel Kids" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-navy/35 to-transparent"></div>
                                <span class="absolute bottom-4 left-4 bg-gold text-white font-bold text-xs uppercase px-3 py-1 rounded-full">Niños</span>
                            </div>
                            <div class="p-6">
                                <h3 class="font-serif text-xl font-bold text-navy mb-2">Peniel Kids</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    Un espacio interactivo, seguro y lleno de diversión donde los niños de 2 a 11 años aprenden del amor de Dios a través de clases bíblicas adaptadas a su edad.
                                </p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ url('/ministerios#kids') }}" class="text-navy hover:text-gold font-bold text-sm flex items-center gap-1.5 group/link transition-colors">
                                Ver detalles <i class="fa-solid fa-chevron-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Fallback Youth Ministry -->
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group border border-sky/5 flex flex-col justify-between">
                        <div>
                            <div class="h-48 overflow-hidden relative">
                                <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=600&auto=format&fit=crop" alt="Jóvenes Peniel" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-navy/35 to-transparent"></div>
                                <span class="absolute bottom-4 left-4 bg-gold text-white font-bold text-xs uppercase px-3 py-1 rounded-full">Jóvenes</span>
                            </div>
                            <div class="p-6">
                                <h3 class="font-serif text-xl font-bold text-navy mb-2">Jóvenes Peniel</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    Una comunidad activa de adolescentes y jóvenes que se reúnen para estudiar la Palabra, servir juntos, y crecer firmes en su identidad de fe frente a la cultura moderna.
                                </p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ url('/ministerios#jovenes') }}" class="text-navy hover:text-gold font-bold text-sm flex items-center gap-1.5 group/link transition-colors">
                                Ver detalles <i class="fa-solid fa-chevron-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Fallback Home Groups -->
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group border border-sky/5 flex flex-col justify-between">
                        <div>
                            <div class="h-48 overflow-hidden relative">
                                <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=600&auto=format&fit=crop" alt="Grupos Pequeños" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-navy/35 to-transparent"></div>
                                <span class="absolute bottom-4 left-4 bg-gold text-white font-bold text-xs uppercase px-3 py-1 rounded-full">Células</span>
                            </div>
                            <div class="p-6">
                                <h3 class="font-serif text-xl font-bold text-navy mb-2">Grupos Pequeños</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    Reuniones semanales en hogares de Tequisquiapan donde conversamos, estudiamos la Biblia de forma íntima, oramos unos por otros y nos cuidamos mutuamente en comunidad.
                                </p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ url('/ministerios#celulas') }}" class="text-navy hover:text-gold font-bold text-sm flex items-center gap-1.5 group/link transition-colors">
                                Ver detalles <i class="fa-solid fa-chevron-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

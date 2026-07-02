@extends('layouts.app')

@section('title', '¿Quiénes Somos?')

@section('content')
    <!-- SECTION HERO -->
    <section class="relative bg-navy text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1544427920-c49ccfb85579?q=80&w=1600&auto=format&fit=crop" alt="Nosotros" class="w-full h-full object-cover object-center opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-navy/95 to-navy/70"></div>
            <!-- Darker overlay to ensure text contrast -->
            <div class="absolute inset-0 bg-black/20"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center drop-shadow-xl">
            <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3 drop-shadow-md">Conoce nuestra esencia</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold mb-6">¿Quiénes Somos?</h1>
            <p class="text-lg sm:text-xl text-sky-50 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-lg">
                Descubre la historia, el liderazgo, los valores y la teología que fundamentan nuestra congregación en Tequisquiapan.
            </p>
        </div>
    </section>

    <!-- OUR VALUES & MISSION SECTION -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Mission -->
                <div class="bg-light p-10 rounded-3xl border border-sky/5 shadow-sm text-center">
                    <div class="h-14 w-14 rounded-full bg-gold/15 text-gold flex items-center justify-center text-2xl mx-auto mb-6">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-navy mb-4">Nuestra Misión</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        Glorificar a Dios mediante la proclamación fiel del evangelio, edificando a los creyentes para caminar en madurez espiritual, sanidad interior y discipulado activo en Tequisquiapan.
                    </p>
                </div>

                <!-- Vision -->
                <div class="bg-light p-10 rounded-3xl border border-sky/5 shadow-sm text-center">
                    <div class="h-14 w-14 rounded-full bg-gold/15 text-gold flex items-center justify-center text-2xl mx-auto mb-6">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-navy mb-4">Nuestra Visión</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        Ser una iglesia relevante, unida y madura, reconocida como un faro de esperanza y gracia, que transforma familias con principios bíblicos prácticos y forma líderes guiados por el Espíritu.
                    </p>
                </div>

                <!-- Affiliation -->
                <div class="bg-light p-10 rounded-3xl border border-sky/5 shadow-sm text-center">
                    <div class="h-14 w-14 rounded-full bg-gold/15 text-gold flex items-center justify-center text-2xl mx-auto mb-6">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-navy mb-4">Afiliación</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        Somos una iglesia cristiana evangélica de carácter independiente. Sostenemos estrecha comunión y compañerismo con congregaciones afines que comparten los valores de la Reforma Protestante y una sana doctrina bíblica.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- HISTORIA / TIMELINE SECTION -->
    <section class="py-20 bg-light border-t border-sky/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Nuestra Historia</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Cómo Dios ha guiado nuestro camino</h2>
                <p class="text-gray-600">
                    A lo largo de los años, hemos visto la fidelidad del Señor en cada paso. Esta es una breve reseña de cómo nació y creció Peniel.
                </p>
            </div>

            <!-- Timeline Structure -->
            <div class="relative border-l-2 border-sky/30 max-w-3xl mx-auto pl-6 sm:pl-8 space-y-12">
                <!-- Node 1 -->
                <div class="relative">
                    <!-- Icon Indicator -->
                    <div class="absolute -left-[35px] sm:-left-[43px] top-1 h-6 w-6 rounded-full border-4 border-white bg-gold shadow-md"></div>
                    <span class="text-gold font-bold text-lg leading-none block mb-1">2016 · El Inicio</span>
                    <h3 class="font-serif text-xl font-bold text-navy mb-2">Un grupo de oración en casa</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Un pequeño grupo de familias comenzó a reunirse en la sala de un hogar con el único propósito de orar por el pueblo de Tequisquiapan, estudiar las Escrituras y buscar de manera ferviente la dirección de Dios para el inicio de una nueva comunidad.
                    </p>
                </div>

                <!-- Node 2 -->
                <div class="relative">
                    <!-- Icon Indicator -->
                    <div class="absolute -left-[35px] sm:-left-[43px] top-1 h-6 w-6 rounded-full border-4 border-white bg-steel shadow-md"></div>
                    <span class="text-gold font-bold text-lg leading-none block mb-1">2018 · Constitución Oficial</span>
                    <h3 class="font-serif text-xl font-bold text-navy mb-2">Apertura del Templo</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Con el aumento de los asistentes y la consolidación del equipo de liderazgo, formalizamos la identidad legal e instalamos nuestra primera sede pública. Comenzaron formalmente las reuniones generales de los domingos y se estructuró el ministerio infantil.
                    </p>
                </div>

                <!-- Node 3 -->
                <div class="relative">
                    <!-- Icon Indicator -->
                    <div class="absolute -left-[35px] sm:-left-[43px] top-1 h-6 w-6 rounded-full border-4 border-white bg-navy shadow-md"></div>
                    <span class="text-gold font-bold text-lg leading-none block mb-1">2021 · Consolidación</span>
                    <h3 class="font-serif text-xl font-bold text-navy mb-2">Expansión de Ministerios</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Superando los desafíos de los años previos, la congregación se fortaleció en la fe. Lanzamos el ministerio de jóvenes, la red de células en hogares (grupos pequeños de discipulado) y multiplicamos nuestras actividades de ayuda comunitaria local.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- DECLARACIÓN DE FE / CREDOS INTERACTIVOS -->
    <section id="doctrina" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Doctrina y Teología</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Nuestra Declaración de Fe</h2>
                <p class="text-gray-600">
                    Somos transparentes sobre nuestra postura doctrinal. Haz clic sobre cada una de nuestras verdades fundamentales para explorar su sustento bíblico detallado.
                </p>
            </div>

            <!-- Creeds Interactive Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                <!-- Left: Creeds List (Selector) -->
                <div class="space-y-4">
                    @forelse($creeds as $index => $creed)
                        <button onclick="selectCreed({{ $index + 1 }})" id="btn-creed-{{ $index + 1 }}" class="creed-btn w-full text-left {{ $index === 0 ? 'bg-light border-gold' : 'bg-white border-transparent border border-sky/10' }} border-l-4 p-6 rounded-r-2xl transition-all hover:bg-sky/5 shadow-sm flex justify-between items-center group">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-navy group-hover:text-gold transition-colors">{{ $index + 1 }}. {{ $creed->name }}</h3>
                                <p class="text-xs text-gray-500 mt-1">{{ Str::limit($creed->short_description, 100) }}</p>
                            </div>
                            <i class="fa-solid fa-chevron-right {{ $index === 0 ? 'text-gold' : 'text-sky/60' }} group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    @empty
                        <!-- Static Fallback Buttons -->
                        <button onclick="selectCreed(1)" id="btn-creed-1" class="creed-btn w-full text-left bg-light border-l-4 border-gold p-6 rounded-r-2xl transition-all hover:bg-sky/5 shadow-sm flex justify-between items-center group">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-navy group-hover:text-gold transition-colors">1. Las Sagradas Escrituras (La Biblia)</h3>
                                <p class="text-xs text-gray-500 mt-1">Nuestra máxima y suficiente norma de fe y conducta.</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-gold group-hover:translate-x-1 transition-transform"></i>
                        </button>
                        <button onclick="selectCreed(2)" id="btn-creed-2" class="creed-btn w-full text-left bg-white border-l-4 border-transparent p-6 rounded-r-2xl transition-all hover:bg-sky/5 shadow-sm flex justify-between items-center group border border-sky/10">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-navy group-hover:text-gold transition-colors">2. La Trinidad de Dios</h3>
                                <p class="text-xs text-gray-500 mt-1">Un solo Dios manifestado en tres personas eternas.</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-sky/60 group-hover:translate-x-1 transition-transform"></i>
                        </button>
                        <button onclick="selectCreed(3)" id="btn-creed-3" class="creed-btn w-full text-left bg-white border-l-4 border-transparent p-6 rounded-r-2xl transition-all hover:bg-sky/5 shadow-sm flex justify-between items-center group border border-sky/10">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-navy group-hover:text-gold transition-colors">3. Jesucristo y Salvación por Gracia</h3>
                                <p class="text-xs text-gray-500 mt-1">Perdón y reconciliación gratuita sólo mediante la fe.</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-sky/60 group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    @endforelse
                </div>

                <!-- Right: Detailed Viewer Card (High Fidelity) -->
                <div class="bg-light border border-sky/10 rounded-3xl p-8 shadow-xl min-h-[400px] flex flex-col justify-between" id="creed-viewer">
                    <!-- Dynamic Creed Content Container -->
                    <div id="creed-viewer-content">
                        <!-- Loaded dynamically by JS -->
                    </div>

                    <!-- PDF Download call -->
                    <div class="mt-8 pt-4 border-t border-sky/10 flex flex-col sm:flex-row justify-between items-center gap-3">
                        <span class="text-xs text-gray-500">¿Deseas leer toda nuestra teología de forma extendida?</span>
                        <a href="#" class="bg-navy/10 hover:bg-navy text-navy hover:text-white font-bold text-xs px-4 py-2.5 rounded-full transition-colors inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-file-pdf"></i> Descargar PDF Completo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LIDERAZGO Y EQUIPO SECTION -->
    <section class="py-20 bg-light border-t border-sky/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Liderazgo y Equipo</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Pastores y Servidores</h2>
                <p class="text-gray-600">
                    Creemos en un liderazgo cercano, transparente y consagrado al bienestar espiritual de la congregación. Te presentamos a nuestro equipo.
                </p>
            </div>

            <!-- Leadership Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($teamMembers as $member)
                    <!-- Dynamic Team Member Card -->
                    <div class="bg-white p-6 rounded-3xl border border-sky/5 shadow-md flex flex-col items-center text-center">
                        <div class="h-32 w-32 rounded-full overflow-hidden border-4 border-gold shadow-md mb-6 shrink-0">
                            @if($member->photo_path)
                                <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop" alt="{{ $member->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        @if($member->tag)
                            <span class="text-[10px] bg-gold text-navy font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1">{{ $member->tag }}</span>
                        @endif
                        <h3 class="font-serif text-xl font-bold text-navy">{{ $member->name }}</h3>
                        <p class="text-xs text-gray-500 mb-4">{{ $member->position }}</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ $member->bio }}
                        </p>
                    </div>
                @empty
                    <!-- Fallback Pastor Principal -->
                    <div class="bg-white p-6 rounded-3xl border border-sky/5 shadow-md flex flex-col items-center text-center">
                        <div class="h-32 w-32 rounded-full overflow-hidden border-4 border-gold shadow-md mb-6 shrink-0">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop" alt="Pastor Principal" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[10px] bg-gold text-navy font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1">Fundador</span>
                        <h3 class="font-serif text-xl font-bold text-navy">Pr. Esteban Martínez</h3>
                        <p class="text-xs text-gray-500 mb-4">Pastor Principal</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Con más de 15 años de ministerio y un profundo amor por la enseñanza expositiva. Esteban lidera la visión pastoral, consejería y la predicación dominical de la iglesia Peniel.
                        </p>
                    </div>

                    <!-- Fallback Pastor Asociado -->
                    <div class="bg-white p-6 rounded-3xl border border-sky/5 shadow-md flex flex-col items-center text-center">
                        <div class="h-32 w-32 rounded-full overflow-hidden border-4 border-steel shadow-md mb-6 shrink-0">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop" alt="Pastor Asociado" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[10px] bg-steel text-white font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1">Ministerio Familiar</span>
                        <h3 class="font-serif text-xl font-bold text-navy">Pr. Carlos Ortega</h3>
                        <p class="text-xs text-gray-500 mb-4">Pastor de Células y Familias</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Apasionado por el desarrollo de la vida comunitaria en los hogares. Carlos coordina la red de células, capacitaciones bíblicas familiares y el soporte logístico.
                        </p>
                    </div>

                    <!-- Fallback Directora Niños -->
                    <div class="bg-white p-6 rounded-3xl border border-sky/5 shadow-md flex flex-col items-center text-center">
                        <div class="h-32 w-32 rounded-full overflow-hidden border-4 border-steel shadow-md mb-6 shrink-0">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop" alt="Líder Niños" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[10px] bg-steel text-white font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1">Peniel Kids</span>
                        <h3 class="font-serif text-xl font-bold text-navy">Diana de Martínez</h3>
                        <p class="text-xs text-gray-500 mb-4">Directora de Educación Infantil</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Diana dirige al equipo de maestras de Peniel Kids, asegurando que cada niño de la congregación aprenda las historias sagradas en un entorno interactivo y muy seguro.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- INLINE CSS STYLE FOR TOOLTIPS -->
    <style>
        .tooltip .tooltip-text {
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.2s, visibility 0.2s;
        }
        .tooltip:hover .tooltip-text,
        .tooltip:focus .tooltip-text,
        .tooltip:focus-within .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
    </style>

    <!-- INTERACTIVE CREDOS SCRIPT -->
    <script>
        const creeds = {
            @forelse($creeds as $index => $creed)
                {{ $index + 1 }}: {
                    image: "{{ $creed->image_path ? asset('storage/' . $creed->image_path) : 'https://images.unsplash.com/photo-1507434965515-61970f2bd7c6?q=80&w=600&auto=format&fit=crop' }}",
                    title: "{{ e($creed->name) }}",
                    num: "Doctrina {{ $index + 1 }}",
                    text: "{{ e($creed->long_description ?: $creed->short_description) }}",
                    verses: [
                        @foreach($creed->bibleVerses as $verse)
                            { name: "{{ e($verse->book->name) }} {{ $verse->chapter }}:{{ $verse->verse }}", text: "{{ e($verse->text) }}" },
                        @endforeach
                    ]
                },
            @empty
                1: {
                    image: 'https://images.unsplash.com/photo-1507434965515-61970f2bd7c6?q=80&w=600&auto=format&fit=crop',
                    title: 'Las Sagradas Escrituras (La Biblia)',
                    num: 'Doctrina 1',
                    text: 'La Biblia es la revelación escrita de Dios para la humanidad. Creemos que fue inspirada en su totalidad por el Espíritu Santo, escrita por autores humanos sin error en sus manuscritos originales. Es la autoridad suprema, definitiva y suficiente para todo aspecto de la fe y la práctica de la vida cristiana. No añadimos ni quitamos nada de su enseñanza eterna.',
                    verses: [
                        { name: '2 Timoteo 3:16-17', text: '"Toda la Escritura es inspirada por Dios, y útil para enseñar, para redargüir, para corregir, para instruir en justicia, a fin de que el hombre de Dios sea perfecto, enteramente preparado para toda buena obra."' },
                        { name: '2 Pedro 1:20-21', text: '"Entendiendo primero esto, que ninguna profecía de la Escritura es de interpretación privada, porque nunca la profecía fue traída por voluntad humana, sino que los santos hombres de Dios hablaron siendo inspirados por el Espíritu Santo."' },
                        { name: 'Salmo 119:105', text: '"Lámpara es a mis pies tu palabra, y lumbrera a mi camino."' }
                    ]
                },
                2: {
                    image: 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?q=80&w=600&auto=format&fit=crop',
                    title: 'La Trinidad de Dios',
                    num: 'Doctrina 2',
                    text: 'Creemos en un solo Dios verdadero, infinito, eterno, soberano y autoexistente, que coexiste en unidad perfecta e indivisible en tres personas divinas: Dios el Padre, Dios el Hijo (Jesucristo) y Dios el Espíritu Santo. Cada uno tiene exactamente los mismos atributos divinos eternos, poder y majestad, mereciendo la misma adoración, obediencia y entrega por igual.',
                    verses: [
                        { name: 'Mateo 28:19', text: '"Por tanto, id, y haced discípulos a todas las naciones, bautizándolos en el nombre del Padre, y del Hijo, y del Espíritu Santo."' },
                        { name: '2 Corintios 13:14', text: '"La gracia del Señor Jesucristo, el amor de Dios, y la comunión del Espíritu Santo sean con todos vosotros. Amén."' },
                        { name: 'Juan 10:30', text: '"Yo y el Padre uno somos."' }
                    ]
                },
                3: {
                    image: 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?q=80&w=600&auto=format&fit=crop',
                    title: 'Jesucristo y Salvación por Gracia',
                    num: 'Doctrina 3',
                    text: 'Sostenemos que la salvación del ser humano es enteramente un don gratuito de Dios (gracia), otorgado soberanamente a todo aquel que se arrepiente de sus pecados y confía con fe exclusiva en la muerte redentora y resurrección corporal de Jesucristo. La salvación no es por esfuerzos morales, ceremonias sacramentales ni obras de caridad humana; Jesús pagó por completo nuestra deuda en la cruz.',
                    verses: [
                        { name: 'Efesios 2:8-9', text: '"Porque por gracia sois salvos por medio de la fe; y esto no de vosotros, pues es don de Dios; no por obras, para que nadie se gloríe."' },
                        { name: 'Romanos 5:8', text: '"Mas Dios muestra su amor para con nosotros, en que siendo aún pecadores, Cristo murió por nosotros."' },
                        { name: 'Juan 14:6', text: '"Jesús le dijo: Yo soy el camino, y la verdad, y la vida; nadie viene al Padre, sino por mí."' }
                    ]
                }
            @endforelse
        };

        function selectCreed(id) {
            // Remove active classes from all buttons
            document.querySelectorAll('.creed-btn').forEach(btn => {
                btn.classList.remove('bg-light', 'border-gold');
                btn.classList.add('bg-white', 'border-transparent', 'border', 'border-sky/10');
                const btnIcon = btn.querySelector('.fa-chevron-right');
                if (btnIcon) {
                    btnIcon.classList.remove('text-gold');
                    btnIcon.classList.add('text-sky/60');
                }
            });

            // Add active classes to selected button
            const activeBtn = document.getElementById(`btn-creed-${id}`);
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'border-transparent', 'border', 'border-sky/10');
                activeBtn.classList.add('bg-light', 'border-gold');
                const activeIcon = activeBtn.querySelector('.fa-chevron-right');
                if (activeIcon) {
                    activeIcon.classList.remove('text-sky/60');
                    activeIcon.classList.add('text-gold');
                }
            }

            // Load new details into viewer
            const data = creeds[id];
            if (!data) return;
            
            // Build verse string
            let versesHTML = '';
            if (data.verses && data.verses.length > 0) {
                data.verses.forEach(v => {
                    versesHTML += `
                        <button type="button" class="tooltip relative inline-flex items-center gap-1.5 bg-white border border-sky/10 hover:border-gold hover:text-gold focus:border-gold focus:text-gold px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer shadow-sm focus:outline-none focus:ring-2 focus:ring-gold/50">
                            <i class="fa-solid fa-book-bookmark text-[10px]"></i> ${v.name}
                            <span class="tooltip-text absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-72 bg-navy text-white text-xs p-4 rounded-xl shadow-xl z-30 leading-relaxed text-center">
                                ${v.text}
                                <span class="absolute top-full left-1/2 -translate-x-1/2 border-8 border-transparent border-t-navy"></span>
                            </span>
                        </button>
                    `;
                });
            } else {
                versesHTML = `<p class="text-xs text-gray-500 italic">No hay versículos asociados.</p>`;
            }

            const viewerContent = document.getElementById('creed-viewer-content');
            viewerContent.innerHTML = `
                <div class="relative h-48 rounded-2xl overflow-hidden mb-6">
                    <img src="${data.image}" alt="${data.title}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/80 to-transparent"></div>
                    <span class="absolute bottom-4 left-4 text-xs font-bold uppercase tracking-widest text-gold bg-navy/80 px-3 py-1 rounded">${data.num}</span>
                </div>
                
                <h3 class="font-serif text-2xl font-bold text-navy mb-4">${data.title}</h3>
                <p class="text-gray-600 text-sm leading-relaxed mb-6">
                    ${data.text}
                </p>

                <div class="border-t border-sky/20 pt-6">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-steel mb-3">Versículos de Sustento (toca o pasa el cursor):</h4>
                    <div class="flex flex-wrap gap-2.5">
                        ${versesHTML}
                    </div>
                </div>
            `;

            // Accessibility: move focus
            const heading = viewerContent.querySelector('h3');
            if (heading) {
                heading.setAttribute('tabindex', '-1');
                heading.focus({ preventScroll: true });
            }
            if (window.innerWidth < 1024) {
                document.getElementById('creed-viewer').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Select the first creed by default
            selectCreed(1);
        });

        // Accessibility escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && document.activeElement && document.activeElement.classList.contains('tooltip')) {
                document.activeElement.blur();
            }
        });
    </script>
@endsection

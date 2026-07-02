@extends('layouts.app')

@section('title', $creed->name)

@section('content')
    <!-- Hero / Header Section -->
    <x-section bg="navy" title="{{ $creed->name }}" subtitle="Nuestros Fundamentos y Creencias" style="{{ $creed->image_path ? 'background-image: linear-gradient(rgba(0,18,67,0.85), rgba(0,18,67,0.85)), url(' . $creed->image_path . '); background-size: cover; background-position: center;' : '' }}">
        <div class="max-w-3xl mx-auto text-center">
            <p class="text-base sm:text-lg text-sky-100/90 font-light leading-relaxed mb-6">
                {{ $creed->short_description }}
            </p>
            <a href="{{ url('/#que-esperar') }}" class="inline-flex items-center gap-1 text-gold hover:text-white transition-colors text-sm font-semibold">
                <i class="fa-solid fa-chevron-left text-[10px]"></i> Volver a Doctrinas
            </a>
        </div>
    </x-section>

    <!-- Main Content Section -->
    <div class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Left Column: Long Description -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="border-b border-gray-100 pb-5">
                        <h2 class="font-serif font-bold text-3xl text-navy">Declaración Doctrinaria</h2>
                        <p class="text-sm text-gray-500 mt-1">Nuestra posición y creencia fundamentada en las Sagradas Escrituras.</p>
                    </div>

                    <div class="text-gray-700 leading-relaxed space-y-4 font-sans text-base">
                        @foreach(explode("\n", $creed->long_description) as $paragraph)
                            @if(trim($paragraph))
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Right Column: Biblical Foundation -->
                <div class="space-y-6">
                    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 shadow-sm sticky top-6">
                        <h3 class="font-serif font-bold text-xl text-navy mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-scroll text-gold text-lg"></i> Sustento Bíblico
                        </h3>
                        <p class="text-xs text-gray-500 mb-6 font-sans">
                            Pasa el cursor (o presiona si estás en móvil) sobre las citas bíblicas para leer los versículos completos directamente desde nuestra base de datos.
                        </p>

                        <div class="space-y-3.5 font-sans">
                            @php
                                $refs = array_filter(array_map('trim', explode(',', $creed->bible_references)));
                            @endphp

                            @forelse($refs as $ref)
                                <div class="bg-white border border-gray-100 p-4 rounded-xl flex items-center justify-between gap-3 group hover:border-[#365A7C]/20 hover:shadow-sm transition-all">
                                    <span class="text-sm font-semibold text-navy">
                                        <x-bible-tooltip :reference="$ref" />
                                    </span>
                                    <i class="fa-solid fa-book-open text-gold/60 group-hover:text-gold text-xs transition-colors"></i>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 italic py-4 text-center">
                                    No se registraron referencias para este credo.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

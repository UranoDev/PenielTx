@props([
    'id' => null,
    'bg' => 'white', // white, light, navy
    'title' => null,
    'subtitle' => null,
    'align' => 'center' // center, left
])

@php
    $bgClasses = [
        'white' => 'bg-white text-dark',
        'light' => 'bg-light text-dark',
        'navy' => 'bg-navy text-white'
    ];

    $classes = 'py-16 sm:py-24 relative overflow-hidden ' . ($bgClasses[$bg] ?? $bgClasses['white']);
    
    $alignClasses = $align === 'center' ? 'text-center mx-auto' : 'text-left';
@endphp

<section @if($id) id="{{ $id }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header -->
        @if($title || $subtitle)
            <div class="max-w-3xl mb-12 sm:mb-16 {{ $alignClasses }}">
                @if($subtitle)
                    <span class="text-xs sm:text-sm font-bold tracking-widest uppercase text-gold block mb-3">
                        {{ $subtitle }}
                    </span>
                @endif
                
                @if($title)
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight">
                        {{ $title }}
                    </h2>
                @endif
            </div>
        @endif

        <!-- Section Content -->
        {{ $slot }}
    </div>
</section>
@props([
    'href' => '#',
    'variant' => 'gold', // gold, navy, steel, white, outline, whatsapp
    'icon' => null,
    'target' => '_self'
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-semibold px-6 py-3 rounded-full shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 text-sm md:text-base cursor-pointer';
    
    $variants = [
        'gold' => 'bg-gold hover:bg-gold/90 text-white',
        'navy' => 'bg-navy hover:bg-navy/90 text-white',
        'steel' => 'bg-steel hover:bg-steel/90 text-white',
        'white' => 'bg-white hover:bg-gray-100 text-navy',
        'outline' => 'border-2 border-steel/30 text-steel hover:border-navy hover:text-navy hover:bg-sky/5 shadow-none hover:shadow-none hover:-translate-y-0',
        'whatsapp' => 'bg-whatsapp hover:bg-whatsapp/90 text-white shadow-lg hover:shadow-whatsapp/30'
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['gold']);
@endphp

<a href="{{ $href }}" target="{{ $target }}" {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <i class="{{ $icon }} text-lg"></i>
    @endif
    {{ $slot }}
</a>
@props([
    'reference',
    'version' => 'rv60'
])

@php
    $parser = app(\App\Services\BibleReferenceParser::class);
    $parsed = $parser->parse($reference, $version);
@endphp

@if($parsed['success'])
    <span class="relative group inline-block">
        <span class="underline decoration-dotted decoration-gold hover:text-gold cursor-help transition-colors font-medium">
            {{ $reference }}
        </span>
        <!-- Tooltip bubble -->
        <span class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 w-72 bg-[#001243] text-white text-xs rounded-xl p-3.5 shadow-xl opacity-0 group-hover:opacity-100 group-focus:opacity-100 transition-opacity duration-200 pointer-events-none z-50 leading-relaxed">
            <span class="block font-bold text-gold mb-1.5 border-b border-white/10 pb-1">
                <i class="fa-solid fa-book-open mr-1 text-[10px]"></i> {{ $parsed['reference'] }} ({{ strtoupper($version) }})
            </span>
            <span class="italic text-gray-200">"{{ $parsed['full_text'] }}"</span>
            <!-- Down Arrow pointer -->
            <span class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-[#001243]"></span>
        </span>
    </span>
@else
    <span class="relative group inline-block text-red-600 cursor-help underline decoration-dotted decoration-red-400">
        {{ $reference }}
        <!-- Error Tooltip -->
        <span class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 w-56 bg-red-600 text-white text-[11px] rounded-lg p-2 shadow-lg opacity-0 group-hover:opacity-100 group-focus:opacity-100 transition-opacity duration-200 pointer-events-none z-50 leading-normal">
            {{ $parsed['message'] }}
            <span class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-red-600"></span>
        </span>
    </span>
@endif

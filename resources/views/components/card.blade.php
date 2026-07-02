@props([
    'title',
    'description' => null,
    'image' => null,
    'url' => null,
    'urlText' => 'Leer más',
    'tag' => null,
    'date' => null
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-sky/10 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full group']) }}>
    <!-- Card Image -->
    @if($image)
        <div class="relative aspect-video overflow-hidden">
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            @if($tag)
                <span class="absolute top-4 left-4 bg-navy/90 text-gold border border-gold/20 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                    {{ $tag }}
                </span>
            @endif
        </div>
    @endif

    <!-- Card Content -->
    <div class="p-6 flex flex-col flex-grow">
        @if($date)
            <div class="text-xs font-semibold text-gold tracking-widest uppercase mb-2">
                {{ $date }}
            </div>
        @endif

        <h3 class="font-serif text-xl font-bold text-navy mb-3 group-hover:text-gold transition-colors duration-300">
            {{ $title }}
        </h3>

        @if($description || $slot->isNotEmpty())
            <p class="text-sm text-gray-500 leading-relaxed mb-6 flex-grow">
                {{ $description ?? $slot }}
            </p>
        @endif

        <!-- Card Footer Link -->
        @if($url)
            <div class="pt-2 border-t border-sky/5 mt-auto">
                <a href="{{ $url }}" class="text-sm font-bold text-steel hover:text-navy inline-flex items-center gap-1 group/link">
                    {{ $urlText }}
                    <i class="fa-solid fa-arrow-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                </a>
            </div>
        @endif
    </div>
</div>
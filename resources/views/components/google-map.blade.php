@props([
    'locations' => [], // Can be a single Location model or a collection/array of Location models
    'zoom' => null,     // Manual zoom. If null, we'll auto-calculate if multiple, or default to 15 if single.
    'height' => '400px',
    'id' => 'frontend-map-' . uniqid()
])

@php
    $mapsKey = setting('google_maps_api_key', '');
    
    // Normalize locations to a collection/array of items
    $normalizedLocations = [];
    if ($locations) {
        if ($locations instanceof \Illuminate\Database\Eloquent\Collection || is_array($locations)) {
            foreach ($locations as $loc) {
                if ($loc->latitude && $loc->longitude && $loc->is_active) {
                    $normalizedLocations[] = [
                        'name' => $loc->name,
                        'address' => $loc->address,
                        'lat' => (float)$loc->latitude,
                        'lng' => (float)$loc->longitude,
                    ];
                }
            }
        } elseif ($locations instanceof \App\Models\Location) {
            if ($locations->latitude && $locations->longitude && $locations->is_active) {
                $normalizedLocations[] = [
                    'name' => $locations->name,
                    'address' => $locations->address,
                    'lat' => (float)$locations->latitude,
                    'lng' => (float)$locations->longitude,
                ];
            }
        }
    }
@endphp

<div {{ $attributes->merge(['class' => 'w-full overflow-hidden rounded-2xl border border-sky/10 shadow-lg relative bg-slate-50']) }}>
    @if(!empty($mapsKey) && count($normalizedLocations) > 0)
        <!-- Map Canvas -->
        <div id="{{ $id }}" style="height: {{ $height }};" class="w-full"></div>

        @pushOnce('scripts')
            <script src="https://maps.googleapis.com/maps/api/js?key={{ $mapsKey }}"></script>
        @endPushOnce

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const locations = @json($normalizedLocations);
                    if (locations.length === 0) return;

                    const mapContainer = document.getElementById('{{ $id }}');
                    if (!mapContainer) return;

                    let map;
                    
                    if (locations.length === 1) {
                        const loc = locations[0];
                        const centerCoords = { lat: loc.lat, lng: loc.lng };
                        
                        map = new google.maps.Map(mapContainer, {
                            center: centerCoords,
                            zoom: {{ $zoom ?? 15 }},
                            mapTypeControl: false,
                            streetViewControl: true,
                            fullscreenControl: true
                        });

                        const infoWindow = new google.maps.InfoWindow({
                            content: `<div class="p-2"><h4 class="font-serif font-bold text-navy text-sm mb-1">${loc.name}</h4><p class="text-xs text-gray-500">${loc.address}</p></div>`
                        });

                        const marker = new google.maps.Marker({
                            position: centerCoords,
                            map: map,
                            title: loc.name,
                            animation: google.maps.Animation.DROP
                        });

                        marker.addListener('click', function() {
                            infoWindow.open(map, marker);
                        });
                    } else {
                        // Multiple locations - Fit Bounds
                        map = new google.maps.Map(mapContainer, {
                            mapTypeControl: false,
                            streetViewControl: false,
                            fullscreenControl: true
                        });

                        const bounds = new google.maps.LatLngBounds();
                        const infoWindow = new google.maps.InfoWindow();

                        locations.forEach(function(loc) {
                            const position = { lat: loc.lat, lng: loc.lng };
                            bounds.extend(position);

                            const marker = new google.maps.Marker({
                                position: position,
                                map: map,
                                title: loc.name
                            });

                            marker.addListener('click', function() {
                                infoWindow.setContent(`<div class="p-2"><h4 class="font-serif font-bold text-navy text-sm mb-1">${loc.name}</h4><p class="text-xs text-gray-500">${loc.address}</p></div>`);
                                infoWindow.open(map, marker);
                            });
                        });

                        map.fitBounds(bounds);

                        // If map zoom gets too high after fitBounds on very close locations
                        const listener = google.maps.event.addListener(map, "idle", function() {
                            if (map.getZoom() > 16) map.setZoom(16);
                            google.maps.event.removeListener(listener);
                        });
                    }
                });
            </script>
        @endpush
    @else
        <!-- Fallback/Placeholder if No API Key or No Locations -->
        <div style="height: {{ $height }};" class="w-full flex flex-col items-center justify-center p-6 text-center">
            <div class="h-14 w-14 rounded-full bg-sky/5 text-steel flex items-center justify-center text-2xl mb-4 border border-sky/10 shadow-sm">
                <i class="fa-solid fa-map-location-dot text-sky/60"></i>
            </div>
            @if(count($normalizedLocations) === 0)
                <h4 class="text-sm font-bold text-navy mb-1">Ubicación de Iglesia Peniel</h4>
                <p class="text-xs text-gray-500 max-w-sm">Tequisquiapan, Querétaro, México.</p>
                <a href="https://maps.google.com/?q=Tequisquiapan,Querétaro,México" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-1 bg-navy hover:bg-navy/95 text-white font-semibold px-4 py-2 rounded-lg text-xs transition-colors">
                    Ver en Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            @else
                <h4 class="text-sm font-bold text-navy mb-1">{{ $normalizedLocations[0]['name'] }}</h4>
                <p class="text-xs text-gray-500 max-w-sm">{{ $normalizedLocations[0]['address'] }}</p>
                <a href="https://maps.google.com/?q={{ urlencode($normalizedLocations[0]['address']) }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-1 bg-navy hover:bg-navy/95 text-white font-semibold px-4 py-2 rounded-lg text-xs transition-colors">
                    Ver en Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            @endif
        </div>
    @endif
</div>

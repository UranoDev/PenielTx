<x-app-layout>
    @section('dashboard-title', 'Editar Localidad')

    <div class="mb-8">
        <a href="{{ route('dashboard.locations.index') }}" class="text-sm font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Form Block -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
                <form method="POST" action="{{ route('dashboard.locations.update', $location) }}" class="space-y-6" id="location-form">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre de la Localidad</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $location->name) }}" required autofocus placeholder="Ej. Templo Principal, Extensión Tequis" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('name')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-1.5">Dirección Postal Física</label>
                        <div class="flex gap-2">
                            <input type="text" id="address" name="address" value="{{ old('address', $location->address) }}" required placeholder="Ej. Calle Niños Héroes 15, Centro, Tequisquiapan" class="block flex-1 py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            <button type="button" id="geocode-btn" class="bg-steel hover:bg-steel/90 text-white font-semibold px-4 py-2 rounded-lg text-sm transition-all flex items-center gap-1 shrink-0">
                                <i class="fa-solid fa-magnifying-glass-location"></i> Buscar
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1.5">Escribe la dirección y haz clic en "Buscar" para recalcular y validar las coordenadas en el mapa.</p>
                        @error('address')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Coordinates -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-1.5">Latitud</label>
                            <input type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude', $location->latitude) }}" placeholder="Ej. 20.522295" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            @error('latitude')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-1.5">Longitud</label>
                            <input type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude', $location->longitude) }}" placeholder="Ej. -99.889392" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            @error('longitude')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Auto Geocode Option -->
                    <input type="hidden" name="auto_geocode" id="auto_geocode" value="0">

                    <!-- Status Checkbox -->
                    <div>
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $location->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                            <span class="text-sm text-gray-700 font-semibold">Localidad Activa</span>
                        </label>
                        <p class="text-xs text-gray-500 mt-1 ml-6">Las localidades activas se muestran en el sitio web público.</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('dashboard.locations.index') }}" class="px-4 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-sm transition-colors">
                            Cancelar
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-navy hover:bg-navy/95 text-white font-semibold rounded-lg text-sm transition-colors shadow-sm">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Map / Validation Block -->
        <div class="lg:col-span-5 flex flex-col">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex-1 flex flex-col p-6">
                <h3 class="font-serif font-bold text-navy text-lg mb-2">Mapa de Validación</h3>
                <p class="text-xs text-gray-500 mb-4">Verifica la ubicación exacta de la localidad. Puedes arrastrar el marcador para corregir la posición de forma precisa.</p>

                @php
                    $mapsKey = setting('google_maps_api_key', '');
                @endphp

                @if(!empty($mapsKey))
                    <div id="validation-map" class="w-full h-[320px] sm:h-[400px] bg-slate-100 rounded-xl border border-gray-200 shadow-inner overflow-hidden relative"></div>
                @else
                    <div class="w-full h-[320px] sm:h-[400px] bg-slate-50 rounded-xl border border-dashed border-gray-300 flex flex-col items-center justify-center p-6 text-center">
                        <div class="h-12 w-12 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center text-xl mb-3 border border-amber-100 shadow-sm">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-800">Mapa no disponible</h4>
                        <p class="text-xs text-gray-500 max-w-xs mt-1">Configura la clave de Google Maps en los <strong>Ajustes Globales</strong> para habilitar el mapa interactivo de validación.</p>
                        <a href="{{ route('dashboard.settings.index') }}" class="mt-3 text-xs font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1">
                            Configurar ahora <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($mapsKey))
        @push('scripts')
            <script src="https://maps.googleapis.com/maps/api/js?key={{ $mapsKey }}&libraries=places"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    let map;
                    let marker;
                    const defaultLat = 20.522295;
                    const defaultLng = -99.889392;

                    const latInput = document.getElementById('latitude');
                    const lngInput = document.getElementById('longitude');
                    const addressInput = document.getElementById('address');
                    const geocodeBtn = document.getElementById('geocode-btn');
                    const autoGeocodeInput = document.getElementById('auto_geocode');

                    function initMap() {
                        let initLat = parseFloat(latInput.value) || defaultLat;
                        let initLng = parseFloat(lngInput.value) || defaultLng;

                        const initialCoords = { lat: initLat, lng: initLng };

                        map = new google.maps.Map(document.getElementById('validation-map'), {
                            center: initialCoords,
                            zoom: (latInput.value && lngInput.value) ? 16 : 11,
                            mapTypeControl: false,
                            streetViewControl: false,
                        });

                        marker = new google.maps.Marker({
                            position: initialCoords,
                            map: map,
                            draggable: true,
                            animation: google.maps.Animation.DROP
                        });

                        // Marker drag listener
                        google.maps.event.addListener(marker, 'dragend', function() {
                            const position = marker.getPosition();
                            latInput.value = position.lat().toFixed(6);
                            lngInput.value = position.lng().toFixed(6);
                            autoGeocodeInput.value = "0"; // Dragging manually overrides auto-geocoding
                        });

                        // Click on map to place marker
                        google.maps.event.addListener(map, 'click', function(event) {
                            marker.setPosition(event.latLng);
                            latInput.value = event.latLng.lat().toFixed(6);
                            lngInput.value = event.latLng.lng().toFixed(6);
                            autoGeocodeInput.value = "0"; // Clicking manually overrides auto-geocoding
                        });
                    }

                    initMap();

                    // Geocoding function
                    function geocodeAddress() {
                        const address = addressInput.value;
                        if (!address) return;

                        geocodeBtn.disabled = true;
                        geocodeBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Buscando...';

                        const geocoder = new google.maps.Geocoder();
                        geocoder.geocode({ address: address }, function(results, status) {
                            geocodeBtn.disabled = false;
                            geocodeBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass-location"></i> Buscar';

                            if (status === 'OK') {
                                const location = results[0].geometry.location;
                                map.setCenter(location);
                                map.setZoom(16);
                                marker.setPosition(location);

                                latInput.value = location.lat().toFixed(6);
                                lngInput.value = location.lng().toFixed(6);
                                addressInput.value = results[0].formatted_address;
                                autoGeocodeInput.value = "1"; // Confirm geocoding success for request
                            } else {
                                alert('No se pudo encontrar la dirección: ' + status);
                            }
                        });
                    }

                    // Event Listeners
                    geocodeBtn.addEventListener('click', geocodeAddress);
                    addressInput.addEventListener('keypress', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            geocodeAddress();
                        }
                    });

                    // Input listeners to update map
                    function updateMapFromInputs() {
                        const lat = parseFloat(latInput.value);
                        const lng = parseFloat(lngInput.value);

                        if (!isNaN(lat) && !isNaN(lng)) {
                            const coords = { lat: lat, lng: lng };
                            marker.setPosition(coords);
                            map.setCenter(coords);
                        }
                    }

                    latInput.addEventListener('input', updateMapFromInputs);
                    lngInput.addEventListener('input', updateMapFromInputs);
                });
            </script>
        @endpush
    @endif
</x-app-layout>

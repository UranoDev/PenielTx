<x-app-layout>
    @section('dashboard-title', 'Ajustes Globales')

    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <p class="text-sm text-gray-500">Configura la identidad visual, datos de contacto, enlaces de redes sociales, claves API y textos principales de la página web.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-2 text-sm font-semibold">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('dashboard.settings.update') }}" enctype="multipart/form-data" class="space-y-8" x-data="{ activeTab: 'brand' }">
        @csrf
        @method('PUT')

        <!-- Navigation Tabs -->
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-6">
                <button type="button" @click="activeTab = 'brand'" :class="activeTab === 'brand' ? 'border-gold text-navy font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm transition-all focus:outline-none flex items-center gap-2">
                    <i class="fa-solid fa-square-poll-horizontal"></i> Ajustes de Marca
                </button>
                <button type="button" @click="activeTab = 'contact'" :class="activeTab === 'contact' ? 'border-gold text-navy font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm transition-all focus:outline-none flex items-center gap-2">
                    <i class="fa-solid fa-share-nodes"></i> Contacto y Redes
                </button>
                <button type="button" @click="activeTab = 'hero'" :class="activeTab === 'hero' ? 'border-gold text-navy font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm transition-all focus:outline-none flex items-center gap-2">
                    <i class="fa-solid fa-image"></i> Sección Hero
                </button>
                <button type="button" @click="activeTab = 'api'" :class="activeTab === 'api' ? 'border-gold text-navy font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm transition-all focus:outline-none flex items-center gap-2">
                    <i class="fa-solid fa-key"></i> API Keys
                </button>
            </nav>
        </div>

        <!-- TAB BRAND -->
        <div x-show="activeTab === 'brand'" class="space-y-6 bg-white p-6 md:p-8 rounded-xl border border-gray-100 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Site Name -->
                <div class="col-span-1 md:col-span-2">
                    <label for="site_name" class="block text-sm font-semibold text-gray-700 mb-1">Nombre Oficial del Sitio</label>
                    <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $settings['site_name']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('site_name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    <p class="text-[11px] text-gray-400 mt-1">El nombre completo oficial de la iglesia, mostrado en el pie de página y metatítulos SEO.</p>
                </div>

                <!-- Short Name -->
                <div>
                    <label for="site_name_short" class="block text-sm font-semibold text-gray-700 mb-1">Nombre Corto</label>
                    <input type="text" name="site_name_short" id="site_name_short" value="{{ old('site_name_short', $settings['site_name_short']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('site_name_short') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    <p class="text-[11px] text-gray-400 mt-1">Nombre abreviado mostrado en el menú de navegación y textos reducidos.</p>
                </div>

                <!-- Short Location -->
                <div>
                    <label for="site_location_short" class="block text-sm font-semibold text-gray-700 mb-1">Ubicación de Marca</label>
                    <input type="text" name="site_location_short" id="site_location_short" value="{{ old('site_location_short', $settings['site_location_short']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('site_location_short') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    <p class="text-[11px] text-gray-400 mt-1">Sede o ciudad que identifica a la iglesia, mostrada bajo el logotipo.</p>
                </div>

                <!-- Logo Upload -->
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Logotipo de la Iglesia</label>
                    <div class="flex items-center gap-4">
                        @if($settings['site_logo'])
                            <img src="{{ $settings['site_logo'] }}" alt="Logo" class="h-16 w-16 rounded-lg object-cover border border-gray-200 bg-gray-50">
                        @else
                            <div class="h-16 w-16 rounded-lg border border-dashed border-gray-300 bg-gray-50 flex items-center justify-center text-gray-400 text-xs italic font-medium">Sin logo</div>
                        @endif
                        <div class="flex-1">
                            <input type="file" name="site_logo" id="site_logo" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy/5 file:text-navy hover:file:bg-navy/10 file:cursor-pointer">
                            @error('site_logo') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            <p class="text-[11px] text-gray-400 mt-1">Formatos permitidos: JPG, PNG, WEBP. Tamaño máx. 2MB.</p>
                        </div>
                    </div>
                </div>

                <!-- Favicon Upload -->
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Favicon del Sitio</label>
                    <div class="flex items-center gap-4">
                        @if($settings['site_favicon'])
                            <img src="{{ $settings['site_favicon'] }}" alt="Favicon" class="h-12 w-12 rounded object-contain border border-gray-200 bg-gray-50 p-1">
                        @else
                            <div class="h-12 w-12 rounded border border-dashed border-gray-300 bg-gray-50 flex items-center justify-center text-gray-400 text-[10px] italic font-medium">Sin icon</div>
                        @endif
                        <div class="flex-1">
                            <input type="file" name="site_favicon" id="site_favicon" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy/5 file:text-navy hover:file:bg-navy/10 file:cursor-pointer">
                            @error('site_favicon') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            <p class="text-[11px] text-gray-400 mt-1">Icono de pestaña web. Formatos: ICO, PNG. Máx. 1MB.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB CONTACT & SOCIALS -->
        <div x-show="activeTab === 'contact'" style="display: none;" class="space-y-6 bg-white p-6 md:p-8 rounded-xl border border-gray-100 shadow-sm">
            <h3 class="text-sm font-bold text-navy uppercase tracking-wider border-b border-gray-100 pb-2">Información de Contacto Oficinas</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Phone -->
                <div>
                    <label for="office_phone" class="block text-sm font-semibold text-gray-700 mb-1.5">Teléfono de Oficina</label>
                    <input type="text" name="office_phone" id="office_phone" value="{{ old('office_phone', $settings['office_phone']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('office_phone') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="office_email" class="block text-sm font-semibold text-gray-700 mb-1.5">Correo Electrónico Oficial</label>
                    <input type="email" name="office_email" id="office_email" value="{{ old('office_email', $settings['office_email']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('office_email') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- WhatsApp -->
                <div>
                    <label for="whatsapp_number" class="block text-sm font-semibold text-gray-700 mb-1.5">WhatsApp Oficial</label>
                    <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('whatsapp_number') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    <p class="text-[11px] text-gray-400 mt-1">Con código de país, sin espacios ni caracteres adicionales (ej: 525531269267).</p>
                </div>

                <!-- Address -->
                <div class="col-span-1 md:col-span-2">
                    <label for="office_address" class="block text-sm font-semibold text-gray-700 mb-1.5">Dirección Física</label>
                    <textarea name="office_address" id="office_address" rows="2" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">{{ old('office_address', $settings['office_address']) }}</textarea>
                    @error('office_address') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <h3 class="text-sm font-bold text-navy uppercase tracking-wider border-b border-gray-100 pb-2 mt-8">Redes Sociales</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Facebook -->
                <div>
                    <label for="facebook_url" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-brands fa-facebook text-blue-600 mr-1"></i> Facebook URL</label>
                    <input type="url" name="facebook_url" id="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('facebook_url') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Instagram -->
                <div>
                    <label for="instagram_url" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-brands fa-instagram text-pink-600 mr-1"></i> Instagram URL</label>
                    <input type="url" name="instagram_url" id="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('instagram_url') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- YouTube -->
                <div>
                    <label for="youtube_url" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-brands fa-youtube text-red-600 mr-1"></i> YouTube Canal URL</label>
                    <input type="url" name="youtube_url" id="youtube_url" value="{{ old('youtube_url', $settings['youtube_url']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('youtube_url') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- TAB HERO SECTION -->
        <div x-show="activeTab === 'hero'" style="display: none;" class="space-y-6 bg-white p-6 md:p-8 rounded-xl border border-gray-100 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Hero Title -->
                <div class="col-span-1 md:col-span-2">
                    <label for="hero_title" class="block text-sm font-semibold text-gray-700 mb-1.5">Título del Hero (Bienvenida)</label>
                    <input type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('hero_title') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Hero Subtitle -->
                <div class="col-span-1 md:col-span-2">
                    <label for="hero_subtitle" class="block text-sm font-semibold text-gray-700 mb-1.5">Subtítulo del Hero</label>
                    <input type="text" name="hero_subtitle" id="hero_subtitle" value="{{ old('hero_subtitle', $settings['hero_subtitle']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('hero_subtitle') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Hero CTA Text -->
                <div>
                    <label for="hero_cta_text" class="block text-sm font-semibold text-gray-700 mb-1.5">Texto del Botón (CTA)</label>
                    <input type="text" name="hero_cta_text" id="hero_cta_text" value="{{ old('hero_cta_text', $settings['hero_cta_text']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('hero_cta_text') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Hero CTA Link -->
                <div>
                    <label for="hero_cta_link" class="block text-sm font-semibold text-gray-700 mb-1.5">Enlace del Botón (CTA)</label>
                    <input type="text" name="hero_cta_link" id="hero_cta_link" value="{{ old('hero_cta_link', $settings['hero_cta_link']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('hero_cta_link') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Hero Image Upload -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Imagen de Fondo del Hero</label>
                    <div class="flex flex-col sm:flex-row items-start gap-4">
                        @if($settings['hero_image'])
                            <img src="{{ $settings['hero_image'] }}" alt="Hero" class="h-28 w-44 rounded-lg object-cover border border-gray-200 bg-gray-50 shadow-sm">
                        @else
                            <div class="h-28 w-44 rounded-lg border border-dashed border-gray-300 bg-gray-50 flex items-center justify-center text-gray-400 text-xs italic font-medium">Sin imagen</div>
                        @endif
                        <div class="flex-1 w-full">
                            <input type="file" name="hero_image" id="hero_image" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy/5 file:text-navy hover:file:bg-navy/10 file:cursor-pointer">
                            @error('hero_image') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            <p class="text-[11px] text-gray-400 mt-2">Imagen panorámica de alta calidad. Formatos: JPG, PNG, WEBP. Tamaño máx. 2MB.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB API KEYS -->
        <div x-show="activeTab === 'api'" style="display: none;" class="space-y-6 bg-white p-6 md:p-8 rounded-xl border border-gray-100 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Bible API Key -->
                <div class="col-span-1 md:col-span-2">
                    <label for="bible_api_key" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-solid fa-book-bible text-navy mr-1"></i> Bible API Key (api.bible)</label>
                    <input type="password" name="bible_api_key" id="bible_api_key" value="{{ old('bible_api_key', $settings['bible_api_key']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('bible_api_key') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Google Maps -->
                <div>
                    <label for="google_maps_api_key" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-solid fa-map-location text-teal-600 mr-1"></i> Google Maps API Key</label>
                    <input type="password" name="google_maps_api_key" id="google_maps_api_key" value="{{ old('google_maps_api_key', $settings['google_maps_api_key']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('google_maps_api_key') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- YouTube Data API -->
                <div>
                    <label for="youtube_api_key" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-brands fa-youtube text-red-600 mr-1"></i> YouTube Data API Key</label>
                    <input type="password" name="youtube_api_key" id="youtube_api_key" value="{{ old('youtube_api_key', $settings['youtube_api_key']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('youtube_api_key') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- YouTube Channel ID -->
                <div>
                    <label for="youtube_channel_id" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-solid fa-hashtag text-red-600 mr-1"></i> YouTube Channel ID</label>
                    <input type="text" name="youtube_channel_id" id="youtube_channel_id" value="{{ old('youtube_channel_id', $settings['youtube_channel_id'] ?? '') }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('youtube_channel_id') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- YouTube Live Video ID -->
                <div class="col-span-1 md:col-span-2">
                    <label for="youtube_live_video_id" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-solid fa-tower-broadcast text-red-600 mr-1"></i> YouTube Live Video ID</label>
                    <input type="text" name="youtube_live_video_id" id="youtube_live_video_id" value="{{ old('youtube_live_video_id', $settings['youtube_live_video_id'] ?? '') }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('youtube_live_video_id') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Stripe Public -->
                <div>
                    <label for="stripe_public_key" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-brands fa-stripe-s text-indigo-600 mr-1"></i> Stripe Public Key (Publishable)</label>
                    <input type="password" name="stripe_public_key" id="stripe_public_key" value="{{ old('stripe_public_key', $settings['stripe_public_key']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('stripe_public_key') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Stripe Secret -->
                <div>
                    <label for="stripe_secret_key" class="block text-sm font-semibold text-gray-700 mb-1.5"><i class="fa-solid fa-user-shield text-indigo-600 mr-1"></i> Stripe Secret Key (Privada)</label>
                    <input type="password" name="stripe_secret_key" id="stripe_secret_key" value="{{ old('stripe_secret_key', $settings['stripe_secret_key']) }}" class="w-full rounded-lg border-gray-200 focus:border-navy focus:ring-navy text-sm p-3 shadow-sm">
                    @error('stripe_secret_key') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Submit actions -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
            <button type="submit" class="px-6 py-3 bg-[#001243] hover:bg-navy/95 text-white font-semibold rounded-lg text-sm transition-all shadow-sm hover:shadow flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Guardar Todos los Ajustes
            </button>
        </div>
    </form>
</x-app-layout>

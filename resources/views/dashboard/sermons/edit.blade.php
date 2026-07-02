<x-app-layout>
    @section('dashboard-title', 'Editar Prédica')

    <div class="mb-8">
        <a href="{{ route('dashboard.sermons.index') }}" class="text-sm font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8">
            <form method="POST" action="{{ route('dashboard.sermons.update', $sermon) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">Título del Mensaje</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $sermon->title) }}" required autofocus placeholder="Ej. Caminando con Fe en la Tormenta" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                    @error('title')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Speaker & Preached At -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="speaker" class="block text-sm font-semibold text-gray-700 mb-1.5">Predicador / Orador</label>
                        <input type="text" id="speaker" name="speaker" value="{{ old('speaker', $sermon->speaker) }}" placeholder="Ej. Pr. Esteban Martínez" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('speaker')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="preached_at" class="block text-sm font-semibold text-gray-700 mb-1.5">Fecha de la Prédica</label>
                        <input type="date" id="preached_at" name="preached_at" value="{{ old('preached_at', $sermon->preached_at ? $sermon->preached_at->format('Y-m-d') : '') }}" required class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('preached_at')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Youtube Link / ID -->
                <div>
                    <label for="youtube_video_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Enlace o ID del Video de YouTube</label>
                    <input type="text" id="youtube_video_id" name="youtube_video_id" value="{{ old('youtube_video_id', $sermon->youtube_video_id) }}" required placeholder="Ej. dQw4w9WgXcQ o https://www.youtube.com/watch?v=dQw4w9WgXcQ" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                    <p class="text-xs text-gray-400 mt-1.5">Puedes pegar la dirección completa de YouTube o solamente el ID de 11 caracteres del video. El sistema extraerá el ID automáticamente.</p>
                    @error('youtube_video_id')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Series & Passage -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="series" class="block text-sm font-semibold text-gray-700 mb-1.5">Serie del Mensaje (Opcional)</label>
                        <input type="text" id="series" name="series" value="{{ old('series', $sermon->series) }}" placeholder="Ej. Vida Abundante, Doctrinas" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('series')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="passage" class="block text-sm font-semibold text-gray-700 mb-1.5">Pasaje Bíblico Base (Opcional)</label>
                        <input type="text" id="passage" name="passage" value="{{ old('passage', $sermon->passage) }}" placeholder="Ej. Marcos 4:35-41, Juan 3:16" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('passage')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción / Resumen de la Prédica</label>
                    <textarea id="description" name="description" rows="5" placeholder="Resume de forma breve el enfoque y las principales enseñanzas de este mensaje dominical..." class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">{{ old('description', $sermon->description) }}</textarea>
                    @error('description')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status Checkbox -->
                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $sermon->is_active ? '1' : '0') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                        <span class="text-sm text-gray-700 font-semibold">Prédica Activa / Visible</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Las prédicas activas se listarán públicamente en la sección de recursos de la web.</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard.sermons.index') }}" class="px-4 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-sm transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-navy hover:bg-navy/95 text-white font-semibold rounded-lg text-sm transition-colors shadow-sm">
                        Actualizar Prédica
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

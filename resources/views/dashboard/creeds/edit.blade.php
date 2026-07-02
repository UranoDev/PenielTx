<x-app-layout>
    @section('dashboard-title', 'Editar Credo / Doctrina')

    <div class="mb-8">
        <a href="{{ route('dashboard.creeds.index') }}" class="text-sm font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8">
            <form method="POST" action="{{ route('dashboard.creeds.update', $creed) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre de la Doctrina / Credo</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $creed->name) }}" required autofocus placeholder="Ej. Las Sagradas Escrituras (La Biblia)" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                    @error('name')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Short Description -->
                <div>
                    <label for="short_description" class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción Corta (Teaser para tarjetas en la Home)</label>
                    <textarea id="short_description" name="short_description" rows="2" required placeholder="Describe resumidamente la doctrina en 1 o 2 líneas..." class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">{{ old('short_description', $creed->short_description) }}</textarea>
                    @error('short_description')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Long Description -->
                <div>
                    <label for="long_description" class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción Detallada (Página de detalle completo)</label>
                    <textarea id="long_description" name="long_description" rows="5" required placeholder="Redacta la declaración de fe completa o explicación detallada de esta doctrina..." class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">{{ old('long_description', $creed->long_description) }}</textarea>
                    @error('long_description')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Image Upload & Preview -->
                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-1.5">Imagen de Cabecera (Opcional)</label>
                    @if($creed->image_path)
                        <div class="mb-4 flex items-center gap-4 bg-slate-50 p-3 rounded-lg border border-gray-100 max-w-sm">
                            <img src="{{ $creed->image_path }}" alt="Imagen actual" class="h-16 w-16 object-cover rounded-lg border">
                            <div>
                                <span class="text-xs font-semibold text-navy block">Imagen de cabecera actual</span>
                                <span class="text-[10px] text-gray-400 font-sans">Si subes una nueva imagen, se reemplazará la anterior.</span>
                            </div>
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky/5 file:text-steel hover:file:bg-sky/10 transition-colors cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1.5">Sube una foto ilustrativa de alta calidad (JPG, PNG o WebP, Máx 5MB).</p>
                    @error('image')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Bible References -->
                <div class="border-t border-gray-100 pt-6">
                    <h4 class="font-serif font-bold text-navy text-base mb-2">Versículos Bíblicos de Sustento</h4>
                    <p class="text-xs text-gray-500 mb-4 font-sans">Escribe las referencias de la Biblia que respaldan este credo separadas por comas. El sistema las interpretará e indexará dinámicamente.</p>
                    
                    <div>
                        <label for="bible_references" class="block text-sm font-semibold text-gray-700 mb-1.5">Referencias Bíblicas (separadas por comas)</label>
                        <input type="text" id="bible_references" name="bible_references" value="{{ old('bible_references', $creed->bible_references) }}" placeholder="Ej: 2 Timoteo 3:16-17, 2 Pedro 1:20-21, Salmo 119:105" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        <span class="text-[11px] text-[#365A7C] mt-1.5 block leading-relaxed bg-[#365A7C]/5 px-3 py-2 rounded-lg border border-[#365A7C]/10 font-sans">
                            <i class="fa-solid fa-circle-info mr-1"></i>
                            <strong>Notas de Formato:</strong>
                            <br>• Escribe los nombres estándar de los libros (ej: "Juan 3:16", "Efesios 2:8-9").
                            <br>• Separa múltiples citas por comas.
                            <br>• Asegúrate de que las citas existan o estén importadas en el sistema para que se resuelvan exitosamente.
                        </span>
                        @error('bible_references')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Status Checkbox -->
                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $creed->is_active ? '1' : '0') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                        <span class="text-sm text-gray-700 font-semibold">Credo Activo</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Los credos activos se mostrarán públicamente en las páginas del sitio web.</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard.creeds.index') }}" class="px-4 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-sm transition-colors font-sans font-semibold">
                        Cancelar
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-navy hover:bg-navy/95 text-white font-semibold rounded-lg text-sm transition-colors shadow-sm font-sans font-semibold">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

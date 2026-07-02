<x-app-layout>
    @section('dashboard-title', 'Editar Miembro del Equipo')

    <div class="mb-8">
        <a href="{{ route('dashboard.team.index') }}" class="text-sm font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8">
            <form method="POST" action="{{ route('dashboard.team.update', $teamMember) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name & Position -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre Completo</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $teamMember->name) }}" required autofocus placeholder="Ej. Pr. Esteban Martínez" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('name')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="position" class="block text-sm font-semibold text-gray-700 mb-1.5">Cargo / Rol</label>
                        <input type="text" id="position" name="position" value="{{ old('position', $teamMember->position) }}" required placeholder="Ej. Pastor Principal, Líder de Niños" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('position')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Tag & Sort Order -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tag" class="block text-sm font-semibold text-gray-700 mb-1.5">Etiqueta / Badge (Opcional)</label>
                        <input type="text" id="tag" name="tag" value="{{ old('tag', $teamMember->tag) }}" placeholder="Ej. Fundador, Peniel Kids, Diácono" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        <p class="text-xs text-gray-400 mt-1.5">Una etiqueta corta que aparece sobre el nombre en la tarjeta del equipo.</p>
                        @error('tag')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="sort_order" class="block text-sm font-semibold text-gray-700 mb-1.5">Orden de Visualización</label>
                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $teamMember->sort_order) }}" min="0" required class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        <p class="text-xs text-gray-400 mt-1.5">Se ordena ascendentemente (números más bajos aparecen primero; ej: 10, 20, 30...).</p>
                        @error('sort_order')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Biography -->
                <div>
                    <label for="bio" class="block text-sm font-semibold text-gray-700 mb-1.5">Biografía / Descripción corta</label>
                    <textarea id="bio" name="bio" rows="4" placeholder="Describe la trayectoria, el ministerio y el enfoque de este miembro..." class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">{{ old('bio', $teamMember->bio) }}</textarea>
                    @error('bio')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Photo Upload & Preview -->
                <div>
                    <label for="photo" class="block text-sm font-semibold text-gray-700 mb-1.5">Foto del Miembro (Opcional)</label>
                    @if($teamMember->photo_path)
                        <div class="mb-4 flex items-center gap-4 bg-slate-50 p-3 rounded-lg border border-gray-100 max-w-sm">
                            <img src="{{ $teamMember->photo_path }}" alt="Foto actual" class="h-16 w-16 object-cover rounded-full border border-gray-200">
                            <div>
                                <span class="text-xs font-semibold text-navy block">Foto actual vinculada</span>
                                <span class="text-[10px] text-gray-400">Si subes una nueva foto, se reemplazará la anterior.</span>
                            </div>
                        </div>
                    @endif
                    <input type="file" id="photo" name="photo" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky/5 file:text-steel hover:file:bg-sky/10 transition-colors cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1.5">Sube una foto de buena calidad, preferiblemente cuadrada o tipo retrato (JPG, PNG o WebP, Máx 5MB).</p>
                    @error('photo')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status Checkbox -->
                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $teamMember->is_active ? '1' : '0') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                        <span class="text-sm text-gray-700 font-semibold">Miembro Activo</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Los miembros activos se mostrarán públicamente en la página "Quiénes Somos" del sitio web.</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard.team.index') }}" class="px-4 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-sm transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-navy hover:bg-navy/95 text-white font-semibold rounded-lg text-sm transition-colors shadow-sm">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

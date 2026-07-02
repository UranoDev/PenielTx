<x-app-layout>
    @section('dashboard-title', 'Editar Ministerio')

    <div class="mb-8">
        <a href="{{ route('dashboard.ministries.index') }}" class="text-sm font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8">
            <form method="POST" action="{{ route('dashboard.ministries.update', $ministry) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name & Location -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre del Ministerio / Célula</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $ministry->name) }}" required autofocus placeholder="Ej. Peniel Kids (Niños)" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('name')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="location_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Sede / Localidad (Opcional)</label>
                        <select id="location_id" name="location_id" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            <option value="">En Hogares / Virtual / No especificada</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('location_id', $ministry->location_id) == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción o Propósito</label>
                    <textarea id="description" name="description" rows="3" placeholder="Describe brevemente el propósito de este ministerio..." class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">{{ old('description', $ministry->description) }}</textarea>
                    @error('description')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Image Upload & Preview -->
                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-1.5">Imagen del Ministerio (Opcional)</label>
                    @if($ministry->image_path)
                        <div class="mb-4 flex items-center gap-4 bg-slate-50 p-3 rounded-lg border border-gray-100 max-w-sm">
                            <img src="{{ $ministry->image_path }}" alt="Imagen actual" class="h-16 w-16 object-cover rounded-lg border">
                            <div>
                                <span class="text-xs font-semibold text-navy block">Imagen actual vinculada</span>
                                <span class="text-[10px] text-gray-400">Si subes una nueva imagen, se reemplazará la anterior.</span>
                            </div>
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky/5 file:text-steel hover:file:bg-sky/10 transition-colors cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1.5">Sube una foto representativa (JPG, PNG o WebP, Máx 5MB).</p>
                    @error('image')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Schedule Text Input -->
                <div class="border-t border-gray-100 pt-6">
                    <h4 class="font-serif font-bold text-navy text-base mb-2">Programación de Horarios</h4>
                    <p class="text-xs text-gray-500 mb-4">Ingresa el horario de reunión de manera flexible. Nuestro sistema interpretará los días y horas indicados de manera automática.</p>
                    
                    <div>
                        <label for="schedule_text" class="block text-sm font-semibold text-gray-700 mb-1.5">Horario Flexible (en español)</label>
                        <input type="text" id="schedule_text" name="schedule_text" value="{{ old('schedule_text', $ministry->schedule_text) }}" required placeholder="Ej. martes y viernes de 10:00 a 12:00, o todos los sábados a las 17:00" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        <span class="text-[11px] text-[#365A7C] mt-1.5 block leading-relaxed bg-[#365A7C]/5 px-3 py-2 rounded-lg border border-[#365A7C]/10">
                            <i class="fa-solid fa-circle-info mr-1"></i>
                            <strong>Formatos válidos sugeridos:</strong>
                            <br>• "martes y viernes de 10:00 a 12:00" (rango de horas)
                            <br>• "todos los domingos a las 10:00" (una sola hora)
                            <br>• "los sábados a las 17:00"
                        </span>
                        @error('schedule_text')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Status Checkbox -->
                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $ministry->is_active ? '1' : '0') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                        <span class="text-sm text-gray-700 font-semibold">Ministerio Activo</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Los ministerios activos se mostrarán públicamente en las páginas del sitio web.</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard.ministries.index') }}" class="px-4 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-sm transition-colors">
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

<x-app-layout>
    @section('dashboard-title', 'Editar Servicio')

    <div class="mb-8">
        <a href="{{ route('dashboard.services.index') }}" class="text-sm font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8" x-data="{ type: '{{ old('type', $service->type ?? 'presencial') }}' }">
            <form method="POST" action="{{ route('dashboard.services.update', $service) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name & Location -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre del Servicio</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required autofocus placeholder="Ej. Servicio Familiar de Celebración" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('name')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="location_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Sede / Localidad</label>
                        <select id="location_id" name="location_id" required class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            <option value="" disabled>Selecciona una sucursal...</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('location_id', $service->location_id) == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Type & Virtual Link -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-1.5">Modalidad del Servicio</label>
                        <select id="type" name="type" x-model="type" required class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            <option value="presencial">Presencial</option>
                            <option value="virtual">Virtual</option>
                            <option value="hibrido">Híbrido (Presencial y Transmisión)</option>
                        </select>
                        @error('type')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-show="type === 'virtual' || type === 'hibrido'" x-transition>
                        <label for="virtual_link" class="block text-sm font-semibold text-gray-700 mb-1.5">Link de Transmisión</label>
                        <input type="url" id="virtual_link" name="virtual_link" value="{{ old('virtual_link', $service->virtual_link) }}" placeholder="Ej. https://youtube.com/live/..." class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        @error('virtual_link')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción o Propósito</label>
                    <textarea id="description" name="description" rows="3" placeholder="Describe brevemente el propósito de esta reunión..." class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">{{ old('description', $service->description) }}</textarea>
                    @error('description')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Image Upload & Preview -->
                <div class="space-y-3">
                    <label for="image" class="block text-sm font-semibold text-gray-700">Imagen del Servicio (Opcional)</label>
                    
                    @if($service->image_path)
                        <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl border border-gray-100 max-w-md">
                            <div class="h-16 w-16 rounded-lg bg-navy/10 overflow-hidden flex items-center justify-center shrink-0 border border-gray-200">
                                <img src="{{ $service->image_path }}" alt="{{ $service->name }}" class="h-full w-full object-cover">
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-gray-500 block">Imagen actual</span>
                                <span class="text-xs text-gray-400 block break-all">{{ basename($service->image_path) }}</span>
                            </div>
                        </div>
                    @endif

                    <input type="file" id="image" name="image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky/5 file:text-steel hover:file:bg-sky/10 transition-colors cursor-pointer">
                    <p class="text-xs text-gray-400">Sube una nueva foto representativa si deseas cambiarla (JPG, PNG o WebP, Máx 5MB).</p>
                    @error('image')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <h4 class="font-serif font-bold text-navy text-base mb-4">Programación de Horarios</h4>
                    
                    <!-- Days Checkboxes -->
                    <div class="mb-6">
                        <span class="block text-sm font-semibold text-gray-700 mb-2.5">Días de la semana</span>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-xl border border-gray-100">
                            @php
                                $days = [
                                    'Sunday' => 'Domingo',
                                    'Monday' => 'Lunes',
                                    'Tuesday' => 'Martes',
                                    'Wednesday' => 'Miércoles',
                                    'Thursday' => 'Jueves',
                                    'Friday' => 'Viernes',
                                    'Saturday' => 'Sábado'
                                ];
                                $selectedDays = old('schedule_days', $service->schedule_days ?? []);
                            @endphp
                            @foreach($days as $key => $label)
                                <label class="inline-flex items-center gap-2 cursor-pointer py-1">
                                    <input type="checkbox" name="schedule_days[]" value="{{ $key }}" {{ in_array($key, $selectedDays) ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                                    <span class="text-sm text-gray-600 font-medium">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('schedule_days')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Start & End Time -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="schedule_time" class="block text-sm font-semibold text-gray-700 mb-1.5">Hora de Inicio</label>
                            <input type="time" id="schedule_time" name="schedule_time" value="{{ old('schedule_time', substr($service->schedule_time, 0, 5)) }}" required class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            @error('schedule_time')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="schedule_end_time" class="block text-sm font-semibold text-gray-700 mb-1.5">Hora de Cierre (Opcional)</label>
                            <input type="time" id="schedule_end_time" name="schedule_end_time" value="{{ old('schedule_end_time', $service->schedule_end_time ? substr($service->schedule_end_time, 0, 5) : '') }}" class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            @error('schedule_end_time')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Status Checkbox -->
                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ? '1' : '0') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                        <span class="text-sm text-gray-700 font-semibold">Servicio Activo</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Los servicios activos se mostrarán públicamente en las páginas del sitio web.</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard.services.index') }}" class="px-4 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-sm transition-colors">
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

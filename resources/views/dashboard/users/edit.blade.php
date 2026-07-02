<x-app-layout>
    @section('dashboard-title', 'Editar Usuario')

    <div class="mb-8">
        <a href="{{ route('dashboard.users.index') }}" class="text-sm font-semibold text-[#365A7C] hover:text-navy transition-colors inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 md:p-8">
            <form method="POST" action="{{ route('dashboard.users.update', $user) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre Completo</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                    @error('name')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Correo Electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="block w-full py-2.5 px-3.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                    @error('email')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Passwords (Optional) -->
                <div class="bg-gray-50/50 rounded-xl p-4 border border-gray-100 space-y-4">
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Cambiar Contraseña (Opcional)</span>
                    <p class="text-xs text-gray-500">Deja estos campos en blanco si no deseas cambiar la contraseña actual del usuario.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-gray-700 mb-1.5">Nueva Contraseña</label>
                            <input type="password" id="password" name="password" class="block w-full py-2 px-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                            @error('password')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 mb-1.5">Confirmar Nueva Contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="block w-full py-2 px-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-navy focus:border-navy">
                        </div>
                    </div>
                </div>

                <!-- Roles Checkboxes -->
                <div>
                    <span class="block text-sm font-semibold text-gray-700 mb-2.5">Asignar Roles</span>
                    <div class="space-y-2">
                        @foreach($roles as $role)
                            <label class="inline-flex items-center gap-2 mr-6 cursor-pointer">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" {{ is_array(old('roles', $user->roles->pluck('name')->toArray())) && in_array($role->name, old('roles', $user->roles->pluck('name')->toArray())) ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                                <span class="text-sm text-gray-600 font-medium">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('roles')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status Checkbox -->
                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ? '1' : '0') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy">
                        <span class="text-sm text-gray-700 font-semibold">Usuario Activo</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Si se desmarca, el usuario no podrá iniciar sesión en la plataforma.</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard.users.index') }}" class="px-4 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-sm transition-colors">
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

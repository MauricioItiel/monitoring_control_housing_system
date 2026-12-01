<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-6">
        <div class="flex items-center gap-3">
            <flux:button wire:navigate href="{{ route('users.index') }}" variant="ghost" size="sm" class="!p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </flux:button>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Editar Usuario</h2>
                    <flux:avatar 
                        :name="$usuario->name" 
                        :initials="$usuario->initials()"
                        size="sm"
                    />
                </div>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                    {{ $usuario->email }} • Registrado el {{ $usuario->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <flux:toast variant="success" duration="3000">{{ session('success') }}</flux:toast>
    @endif

    @if (session()->has('error'))
        <flux:toast variant="danger" duration="5000">{{ session('error') }}</flux:toast>
    @endif

    <form wire:submit.prevent="update" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- COLUMNA IZQUIERDA: Datos del Usuario -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- Información Personal -->
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Información Personal</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <flux:label>Nombre Completo *</flux:label>
                            <flux:input wire:model="name" type="text" required />
                            @error('name') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <div>
                            <flux:label>Correo Electrónico *</flux:label>
                            <flux:input wire:model="email" type="email" required />
                            @error('email') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Cambiar Contraseña (Opcional) -->
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">Contraseña</h3>
                    </div>
                    
                    <label class="flex items-center gap-3 cursor-pointer mb-4">
                        <input 
                            type="checkbox" 
                            wire:model.live="cambiarPassword" 
                            class="w-5 h-5 rounded border-zinc-300 dark:border-zinc-600 text-blue-600 focus:ring-blue-500"
                        >
                        <div>
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">Cambiar contraseña</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Marcar solo si deseas establecer una nueva contraseña
                            </p>
                        </div>
                    </label>

                    @if($cambiarPassword)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                            <div>
                                <flux:label>Nueva Contraseña *</flux:label>
                                <flux:input wire:model="password" type="password" placeholder="Mínimo 8 caracteres" />
                                @error('password') 
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            <div>
                                <flux:label>Confirmar Contraseña *</flux:label>
                                <flux:input wire:model="password_confirmation" type="password" placeholder="Repite la contraseña" />
                                @error('password_confirmation') 
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3 p-3 bg-zinc-50 dark:bg-zinc-800/50 rounded-lg border border-zinc-200 dark:border-zinc-700">
                            <p class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-2">Requisitos:</p>
                            <ul class="text-[11px] text-zinc-600 dark:text-zinc-400 space-y-1">
                                <li class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Mínimo 8 caracteres
                                </li>
                                <li class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Letras, números y símbolos
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                            <p class="text-xs text-blue-700 dark:text-blue-400">
                                La contraseña actual se mantendrá sin cambios.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Estado del Usuario -->
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Estado</h3>
                    
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input 
                            type="checkbox" 
                            wire:model="activo" 
                            class="w-5 h-5 rounded border-zinc-300 dark:border-zinc-600 text-emerald-600 focus:ring-emerald-500"
                        >
                        <div>
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">Usuario Activo</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Si está desactivado, no podrá iniciar sesión
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- COLUMNA DERECHA: Roles -->
            <div class="lg:col-span-5 lg:sticky lg:top-4 space-y-6">
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
                        Roles Asignados *
                    </h3>
                    
                    @error('selectedRoles')
                        <div class="mb-3 p-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
                            <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        </div>
                    @enderror

                    <div class="space-y-3">
                        @foreach($roles as $rol)
                            @php
                                $color = match($rol->name) {
                                    'Super Admin' => 'red',
                                    'Supervisor' => 'indigo',
                                    'Usuario de Carga' => 'blue',
                                    'Usuario Vista' => 'zinc',
                                    default => 'zinc'
                                };
                                $isSelected = in_array($rol->name, $selectedRoles);
                            @endphp
                            
                            <label 
                                class="flex items-start gap-3 p-3 rounded-lg border-2 cursor-pointer transition-all {{ $isSelected ? 'border-blue-500 dark:border-blue-400 ring-2 ring-blue-100 dark:ring-blue-900/30' : 'border-zinc-200 dark:border-zinc-700 hover:border-zinc-300 dark:hover:border-zinc-600' }}"
                            >
                                <input 
                                    type="checkbox" 
                                    value="{{ $rol->name }}"
                                    wire:model="selectedRoles"
                                    class="mt-0.5 w-4 h-4 rounded border-zinc-300 dark:border-zinc-600 text-blue-600 focus:ring-blue-500"
                                >
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <flux:badge :color="$color" size="sm">{{ $rol->name }}</flux:badge>
                                    </div>
                                    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                        {{ $rolesDescripciones[$rol->name] ?? 'Rol personalizado' }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-4 p-3 bg-amber-50 dark:bg-amber-900/20 rounded-lg border border-amber-200 dark:border-amber-800">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-xs font-semibold text-amber-800 dark:text-amber-300">Importante</p>
                                <p class="text-[11px] text-amber-700 dark:text-amber-400 mt-0.5">
                                    Un usuario puede tener múltiples roles. Los permisos se acumulan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Auditoría -->
                <div class="bg-zinc-50 dark:bg-zinc-900/50 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h4 class="text-sm font-bold text-zinc-700 dark:text-zinc-300 mb-3">Información de Auditoría</h4>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-zinc-500 dark:text-zinc-400">ID:</span>
                            <span class="font-mono text-zinc-700 dark:text-zinc-300">{{ $usuario->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500 dark:text-zinc-400">Creado:</span>
                            <span class="text-zinc-700 dark:text-zinc-300">{{ $usuario->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500 dark:text-zinc-400">Actualizado:</span>
                            <span class="text-zinc-700 dark:text-zinc-300">{{ $usuario->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-800">
            <flux:button type="button" variant="ghost" wire:navigate href="{{ route('users.index') }}">
                Cancelar
            </flux:button>
            <flux:button type="submit" variant="primary" class="px-6">
                <x-slot name="icon">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </x-slot>
                Actualizar Usuario
            </flux:button>
        </div>
    </form>
</div>
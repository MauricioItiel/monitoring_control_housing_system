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
                <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Crear Nuevo Usuario</h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                    Registra un nuevo usuario y asigna sus roles
                </p>
            </div>
        </div>
    </div>

    @if (session()->has('error'))
        <flux:toast variant="danger" duration="5000">{{ session('error') }}</flux:toast>
    @endif

    <form wire:submit.prevent="save" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- COLUMNA IZQUIERDA: Datos del Usuario -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- Información Personal -->
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Información Personal</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <flux:label>Nombre Completo *</flux:label>
                            <flux:input wire:model="name" type="text" placeholder="Ej: Juan Pérez" required />
                            @error('name') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <div>
                            <flux:label>Correo Electrónico *</flux:label>
                            <flux:input wire:model="email" type="email" placeholder="usuario@ejemplo.com" required />
                            @error('email') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <flux:label>Contraseña *</flux:label>
                                <flux:input wire:model="password" type="password" placeholder="Mínimo 8 caracteres" required />
                                @error('password') 
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            <div>
                                <flux:label>Confirmar Contraseña *</flux:label>
                                <flux:input wire:model="password_confirmation" type="password" placeholder="Repite la contraseña" required />
                                @error('password_confirmation') 
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                        </div>

                        <!-- Requisitos de contraseña -->
                        <div class="p-3 bg-zinc-50 dark:bg-zinc-800/50 rounded-lg border border-zinc-200 dark:border-zinc-700">
                            <p class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-2">Requisitos de contraseña:</p>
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
                                    Al menos una letra
                                </li>
                                <li class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Al menos un número
                                </li>
                                <li class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Al menos un símbolo
                                </li>
                            </ul>
                        </div>
                    </div>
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
                                El usuario podrá acceder al sistema inmediatamente
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- COLUMNA DERECHA: Roles -->
            <div class="lg:col-span-5 lg:sticky lg:top-4 space-y-6">
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
                        Asignar Roles *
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
                Crear Usuario
            </flux:button>
        </div>
    </form>
</div>
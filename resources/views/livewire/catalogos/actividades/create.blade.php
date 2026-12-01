<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-6">
        <div class="flex items-center gap-3">
            <flux:button wire:navigate href="{{ route('actividades.index') }}" variant="ghost" size="sm" class="!p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </flux:button>
            <div>
                <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Nueva Actividad</h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                    Registra una nueva actividad dentro de una categoría
                </p>
            </div>
        </div>
    </div>

    @if (session()->has('error'))
        <flux:toast variant="danger" duration="5000">{{ session('error') }}</flux:toast>
    @endif

    <form wire:submit.prevent="save" class="max-w-2xl">
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 space-y-6">
            
            <div>
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Datos de la Actividad</h3>
                
                <div class="space-y-4">
                    <div>
                        <flux:label>Categoría *</flux:label>
                        <flux:select wire:model.live="id_categoria" required>
                            <option value="">Seleccionar categoría...</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nombre_categoria }}</option>
                            @endforeach
                        </flux:select>
                        @error('id_categoria') 
                            <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                        @if($categorias->isEmpty())
                            <p class="text-[11px] text-amber-600 dark:text-amber-400 mt-1">
                                ⚠️ No hay categorías creadas. Primero debes crear una categoría.
                                <a href="{{ route('categorias.create') }}" class="underline font-semibold">Crear categoría</a>
                            </p>
                        @endif
                    </div>

                    <div>
                        <flux:label>Nombre de la Actividad *</flux:label>
                        <flux:input 
                            wire:model="nombre_actividad" 
                            type="text" 
                            placeholder="Ej: Friso de fachada, Instalación de tomas, Reparación de tubería..."
                            required 
                        />
                        @error('nombre_actividad') 
                            <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                        <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">
                            Máximo 255 caracteres. Debe ser único dentro de la categoría seleccionada.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Nota informativa -->
            <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-blue-800 dark:text-blue-300">Consejo</p>
                        <p class="text-[11px] text-blue-700 dark:text-blue-400 mt-0.5 leading-relaxed">
                            Las actividades son tareas específicas dentro de una categoría. Por ejemplo:
                        </p>
                        <ul class="text-[11px] text-blue-700 dark:text-blue-400 mt-1 ml-4 list-disc space-y-0.5">
                            <li><strong>Categoría Albañilería:</strong> Friso de fachada, Repello de paredes, Construcción de pared</li>
                            <li><strong>Categoría Electricidad:</strong> Instalación de tomas, Cambio de cableado, Reparación de tablero</li>
                            <li><strong>Categoría Plomería:</strong> Reparación de tubería, Instalación de lavamanos, Destape de drenaje</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-end gap-3 pt-6">
            <flux:button type="button" variant="ghost" wire:navigate href="{{ route('actividades.index') }}">
                Cancelar
            </flux:button>
            <flux:button type="submit" variant="primary" class="px-6">
                <x-slot name="icon">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </x-slot>
                Crear Actividad
            </flux:button>
        </div>
    </form>
</div>
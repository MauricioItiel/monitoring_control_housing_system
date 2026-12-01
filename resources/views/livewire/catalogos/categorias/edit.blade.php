<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-6">
        <div class="flex items-center gap-3">
            <flux:button wire:navigate href="{{ route('categorias.index') }}" variant="ghost" size="sm" class="!p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </flux:button>
            <div>
                <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Editar Categoría</h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                    Modifica los datos de la categoría existente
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

    <form wire:submit.prevent="update" class="max-w-2xl">
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 space-y-6">
            
            <div>
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Datos de la Categoría</h3>
                
                <div class="space-y-4">
                    <div>
                        <flux:label>Nombre de la Categoría *</flux:label>
                        <flux:input 
                            wire:model="nombre_categoria" 
                            type="text" 
                            required 
                        />
                        @error('nombre_categoria') 
                            <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                        <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">
                            Máximo 150 caracteres. Debe ser único.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Información de Auditoría -->
            <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800">
                <h4 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300 mb-3">Información de Auditoría</h4>
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">ID:</p>
                        <p class="font-mono text-zinc-700 dark:text-zinc-300">{{ $categoria->id }}</p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Creado por:</p>
                        <p class="font-medium text-zinc-700 dark:text-zinc-300">{{ $categoria->usuario->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Creado el:</p>
                        <p class="text-zinc-700 dark:text-zinc-300">{{ $categoria->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Actualizado:</p>
                        <p class="text-zinc-700 dark:text-zinc-300">{{ $categoria->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-end gap-3 pt-6">
            <flux:button type="button" variant="ghost" wire:navigate href="{{ route('categorias.index') }}">
                Cancelar
            </flux:button>
            <flux:button type="submit" variant="primary" class="px-6">
                <x-slot name="icon">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </x-slot>
                Actualizar Categoría
            </flux:button>
        </div>
    </form>
</div>
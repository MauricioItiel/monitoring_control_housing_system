<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <flux:button wire:navigate href="{{ route('dashboard') }}" variant="ghost" size="sm" class="!p-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </flux:button>
                <div>
                    <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Listado de Actividades</h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                        Administra las actividades específicas que se asignan a las obras de cada vivienda
                    </p>
                </div>
            </div>

            <flux:button wire:navigate href="{{ route('actividades.create') }}" variant="primary" size="sm">
                <x-slot name="icon">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </x-slot>
                Nueva Actividad
            </flux:button>
        </div>
    </div>

    @if (session()->has('success'))
        <flux:toast variant="success" duration="3000">{{ session('success') }}</flux:toast>
    @endif

    @if (session()->has('error'))
        <flux:toast variant="danger" duration="5000">{{ session('error') }}</flux:toast>
    @endif

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Total de Actividades</p>
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ $totalActividades }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Total de Categorías</p>
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ $categorias->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="sm:col-span-2">
                <flux:label>Buscar actividad</flux:label>
                <flux:input 
                    wire:model.live.debounce.400ms="search" 
                    type="text" 
                    placeholder="Nombre de la actividad..."
                    icon="magnifying-glass"
                />
            </div>
            <div>
                <flux:label>Filtrar por categoría</flux:label>
                <flux:select wire:model.live="filterCategoria">
                    <option value="">Todas las categorías</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->nombre_categoria }}</option>
                    @endforeach
                </flux:select>
            </div>
            <div class="flex items-end">
                @if($search || $filterCategoria)
                    <flux:button wire:click="limpiarFiltros" variant="ghost" size="sm" class="w-full">
                        <x-slot name="icon">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </x-slot>
                        Limpiar filtros
                    </flux:button>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            Actividad
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            Categoría
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            Obras
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            Creado por
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($actividades as $actividad)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                            {{ $actividad->nombre_actividad }}
                                        </p>
                                        <p class="text-[11px] text-zinc-500 dark:text-zinc-400 font-mono">
                                            ID: {{ $actividad->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge color="indigo" size="sm">
                                    {{ $actividad->categoria->nombre_categoria ?? 'Sin categoría' }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($actividad->obras_count > 0)
                                    <flux:badge color="blue" size="xs">
                                        {{ $actividad->obras_count }} {{ Str::plural('obra', $actividad->obras_count) }}
                                    </flux:badge>
                                @else
                                    <span class="text-xs text-zinc-400 dark:text-zinc-500">Sin uso</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $actividad->usuario->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <flux:button 
                                        wire:navigate 
                                        href="{{ route('actividades.edit', $actividad->id) }}"
                                        variant="ghost" 
                                        size="xs"
                                        title="Editar"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </flux:button>

                                    <flux:button 
                                        wire:click="eliminar({{ $actividad->id }})"
                                        wire:confirm="¿Estás seguro de eliminar la actividad '{{ $actividad->nombre_actividad }}'?"
                                        variant="ghost" 
                                        size="xs"
                                        class="text-red-600 hover:text-red-700"
                                        title="Eliminar"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-zinc-300 dark:text-zinc-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <p class="text-zinc-500 dark:text-zinc-400 mb-2">No se encontraron actividades</p>
                                @if($search || $filterCategoria)
                                    <flux:button wire:click="limpiarFiltros" variant="outline" size="sm">
                                        Limpiar filtros
                                    </flux:button>
                                @else
                                    <flux:button wire:navigate href="{{ route('actividades.create') }}" variant="primary" size="sm">
                                        Crear primera actividad
                                    </flux:button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($actividades->hasPages())
            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                {{ $actividades->links() }}
            </div>
        @endif
    </div>
</div>
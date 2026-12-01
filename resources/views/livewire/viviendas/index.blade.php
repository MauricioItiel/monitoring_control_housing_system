<div class="w-full" x-data="{
    init() {
        // Función para verificar y abrir el modal si la URL lo indica
        const checkAndOpenQrModal = () => {
            const hash = window.location.hash;
            const params = new URLSearchParams(window.location.search);
            
            if (hash === '#qr-labels' || params.has('qr')) {
                // Pequeño delay para asegurar que el componente Livewire ya esté montado
                setTimeout(() => {
                    window.dispatchEvent(new CustomEvent('open-qr-modal'));
                }, 200);
            }
        };

        // Verificar al cargar la página
        checkAndOpenQrModal();

        // Verificar cada vez que Livewire navega (gracias a wire:navigate)
        document.addEventListener('livewire:navigated', () => {
            checkAndOpenQrModal();
        });
    }
}">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Listado de Viviendas</h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                    Gestión y seguimiento de fichas de vivienda registradas.
                </p>
            </div>
            
            {{-- ⭐ Acciones: Super Admin, Supervisor, Usuario de Carga --}}
            @role('Super Admin|Supervisor|Usuario de Carga')
                <div class="flex items-center gap-2">
                    <!-- Botón para Imprimir QR (Incrustado desde el componente) -->
                    <livewire:viviendas.qr-labels />
                    
                    <flux:button wire:navigate href="{{ route('viviendas.create') }}" variant="primary">
                        <x-slot name="icon">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </x-slot>
                        Nueva Vivienda
                    </flux:button>
                </div>
            @endrole
        </div>
    </div>

    @if (session()->has('success'))
        <flux:toast variant="success" duration="3000">{{ session('success') }}</flux:toast>
    @endif

    @if (session()->has('error'))
        <flux:toast variant="danger" duration="5000">{{ session('error') }}</flux:toast>
    @endif

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Total Viviendas</p>
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ $totalViviendas ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- ⭐ NUEVO: Estadística de Viviendas en Intervención --}}
        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-purple-200 dark:border-purple-800/50">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-purple-600 dark:text-purple-400">En Intervención</p>
                    <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $totalEnIntervencion ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Avance Promedio</p>
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($promedioAvance ?? 0, 1) }}%</p>
                </div>
                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Óptimas (Verde)</p>
                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $conteoEtiquetas['verde'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Críticas (Rojo)</p>
                    <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $conteoEtiquetas['rojo'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-4">
            <div class="lg:col-span-2">
                <flux:label>Búsqueda</flux:label>
                <flux:input 
                    wire:model.live.debounce.300ms="search" 
                    type="text" 
                    placeholder="Buscar por código, sector o propietario..."
                >
                    <x-slot name="iconLeading">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </x-slot>
                </flux:input>
            </div>

            <div>
                <flux:label>Etiqueta</flux:label>
                <flux:select wire:model.live="filterEtiqueta">
                    <option value="">Todas</option>
                    <option value="verde">Verde</option>
                    <option value="amarillo">Amarillo</option>
                    <option value="rojo">Rojo</option>
                    <option value="gris">Gris</option>
                    <option value="negro">Negro</option>
                    <option value="azul">Azul</option>
                </flux:select>
            </div>

            {{-- ⭐ NUEVO: Filtro de Intervención --}}
            <div>
                <flux:label>Intervención</flux:label>
                <flux:select wire:model.live="filterIntervencion">
                    <option value="">Todas</option>
                    <option value="si">En intervención</option>
                    <option value="no">Sin intervención</option>
                </flux:select>
            </div>

            {{-- ⭐ NUEVO: Filtro de Grupo de Intervención --}}
            <div>
                <flux:label>Grupo</flux:label>
                <flux:select wire:model.live="filterGrupoIntervencion">
                    <option value="">Todos</option>
                    @foreach($gruposDisponibles ?? [] as $grupo)
                        <option value="{{ $grupo }}">{{ $grupo }}</option>
                    @endforeach
                </flux:select>
            </div>

            <div>
                <flux:label>Avance mín (%)</flux:label>
                <flux:input wire:model.live="filterAvanceMin" type="number" min="0" max="100" placeholder="0" />
            </div>

            <div>
                <flux:label>Avance máx (%)</flux:label>
                <flux:input wire:model.live="filterAvanceMax" type="number" min="0" max="100" placeholder="100" />
            </div>
        </div>

        {{-- ⭐ ACTUALIZADO: Condición para mostrar botón de limpiar filtros --}}
        @if($search || $filterEtiqueta || $filterAvanceMin || $filterAvanceMax || $filterIntervencion || $filterGrupoIntervencion)
            <div class="mt-3 flex justify-end">
                <flux:button wire:click="clearFilters" variant="ghost" size="sm">
                    <x-slot name="icon">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </x-slot>
                    Limpiar filtros
                </flux:button>
            </div>
        @endif
    </div>

    <!-- Tabla de Viviendas -->
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            <button wire:click="sort('codigo_vivienda')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-zinc-100">
                                Código
                                @if($sortBy === 'codigo_vivienda')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            <button wire:click="sort('sector')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-zinc-100">
                                Sector
                                @if($sortBy === 'sector')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Propietario</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Etiqueta</th>
                        {{-- ⭐ NUEVA COLUMNA: Intervención --}}
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Intervención</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            <button wire:click="sort('avance_total')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-zinc-100">
                                Avance
                                @if($sortBy === 'avance_total')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Obras</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Imágenes</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($viviendas as $vivienda)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <flux:badge color="indigo" size="sm">{{ $vivienda->codigo_vivienda }}</flux:badge>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ $vivienda->sector }}</td>
                            <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ $vivienda->propietario }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $etiquetaColor = match($vivienda->etiqueta) {
                                        'verde' => 'emerald',
                                        'amarillo' => 'amber',
                                        'rojo' => 'red',
                                        'gris' => 'zinc',
                                        'negro' => 'zinc',
                                        'azul' => 'blue',
                                        default => 'zinc'
                                    };
                                @endphp
                                <flux:badge :color="$etiquetaColor" size="xs">{{ ucfirst($vivienda->etiqueta) }}</flux:badge>
                            </td>
                            {{-- ⭐ NUEVA CELDA: Intervención --}}
                            <td class="px-4 py-3">
                                @if($vivienda->en_intervencion)
                                    <div class="flex flex-col gap-1">
                                        <flux:badge color="purple" size="xs">
                                            Activa
                                        </flux:badge>
                                         <flux:badge color="purple" size="sm">
                                        @if($vivienda->grupo_intervencion)
                                            <span class="text-[10px] text-purple-600 dark:text-purple-400 font-medium truncate max-w-[100px]" title="{{ $vivienda->grupo_intervencion }}">
                                                {{ Str::limit($vivienda->grupo_intervencion, 20) }}
                                            </span>
                                        @endif
                                        </flux:badge>
                                    </div>
                                @else
                                    <span class="text-xs text-zinc-400 dark:text-zinc-500 italic">No</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                                        <div 
                                            class="h-full bg-blue-600 transition-all duration-300"
                                            style="width: {{ min(100, max(0, $vivienda->avance_total ?? 0)) }}%"
                                        ></div>
                                    </div>
                                    <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400 min-w-[3rem] text-right">
                                        {{ number_format($vivienda->avance_total ?? 0, 1) }}%
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge color="gray" size="xs">{{ $vivienda->obras_count ?? 0 }}</flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge color="gray" size="xs">{{ count(is_array($vivienda->images_path) ? $vivienda->images_path : []) }}</flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- ⭐ Ver detalle: Todos los roles --}}
                                    @role('Super Admin|Supervisor|Usuario de Carga|Usuario Vista')
                                        @if($vivienda->id)
                                            <flux:button 
                                                wire:navigate 
                                                href="{{ route('viviendas.show', ['vivienda' => $vivienda->id]) }}" 
                                                variant="ghost" 
                                                size="xs"
                                                title="Ver detalle"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </flux:button>
                                        @endif
                                    @endrole

                                    {{-- ⭐ Editar: Super Admin, Supervisor, Usuario de Carga --}}
                                    @role('Super Admin|Supervisor|Usuario de Carga')
                                        @if($vivienda->id)
                                            <flux:button 
                                                wire:navigate 
                                                href="{{ route('viviendas.edit', ['vivienda' => $vivienda->id]) }}" 
                                                variant="ghost" 
                                                size="xs"
                                                title="Editar"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </flux:button>
                                        @endif
                                    @endrole

                                    {{-- ⭐ Eliminar: Solo Super Admin --}}
                                    @role('Super Admin')
                                        <flux:button 
                                            wire:click="deleteVivienda('{{ $vivienda->id }}')"
                                            wire:confirm="¿Estás seguro de que deseas eliminar la vivienda {{ $vivienda->codigo_vivienda }}?"
                                            variant="ghost" 
                                            size="xs"
                                            class="text-red-600 hover:text-red-700"
                                            title="Eliminar"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </flux:button>
                                    @endrole
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            {{-- ⭐ ACTUALIZADO: colspan de 8 a 9 por la nueva columna --}}
                            <td colspan="9" class="px-4 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-zinc-300 dark:text-zinc-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-zinc-500 dark:text-zinc-400 text-sm">No se encontraron viviendas</p>
                                <p class="text-zinc-400 dark:text-zinc-500 text-xs mt-1">
                                    @if($search || $filterEtiqueta || $filterAvanceMin || $filterAvanceMax || $filterIntervencion || $filterGrupoIntervencion)
                                        Intenta ajustar los filtros de búsqueda
                                    @else
                                        Comienza registrando una nueva vivienda
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($viviendas) && $viviendas->hasPages())
            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                {{ $viviendas->links() }}
            </div>
        @endif
    </div>
</div>
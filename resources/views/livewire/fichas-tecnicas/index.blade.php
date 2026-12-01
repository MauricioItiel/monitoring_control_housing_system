<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Historial de Fichas Técnicas</h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                    Listado completo de todas las fichas técnicas generadas en el sistema.
                </p>
            </div>
            <flux:button wire:navigate href="{{ route('viviendas.index') }}" variant="outline" size="sm">
                <x-slot name="icon">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </x-slot>
                Volver a Viviendas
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
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Total Generadas</p>
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ $totalFichas }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-emerald-200 dark:border-emerald-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400">Fichas Válidas</p>
                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $fichasValidas }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-red-200 dark:border-red-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-red-600 dark:text-red-400">Fichas Alteradas</p>
                    <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $fichasAlteradas }}</p>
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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="lg:col-span-2">
                <flux:label>Búsqueda</flux:label>
                <flux:input 
                    wire:model.live.debounce.300ms="search" 
                    type="text" 
                    placeholder="Código de ficha, vivienda o propietario..."
                >
                    <x-slot name="iconLeading">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </x-slot>
                </flux:input>
            </div>

            <div>
                <flux:label>Desde</flux:label>
                <flux:input wire:model.live="fechaDesde" type="date" />
            </div>

            <div>
                <flux:label>Hasta</flux:label>
                <flux:input wire:model.live="fechaHasta" type="date" />
            </div>

            <div>
                <flux:label>Validez</flux:label>
                <flux:select wire:model.live="filterValidez">
                    <option value="">Todas</option>
                    <option value="validas">Solo Válidas</option>
                    <option value="alteradas">Solo Alteradas</option>
                </flux:select>
            </div>
        </div>

        @if($search || $fechaDesde || $fechaHasta || $filterValidez)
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

    <!-- Tabla -->
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            <button wire:click="sort('codigo_ficha')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-zinc-100">
                                Código Ficha
                                @if($sortBy === 'codigo_ficha')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Vivienda</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Propietario</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Avance</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">
                            <button wire:click="sort('fecha_generacion')" class="flex items-center gap-1 hover:text-zinc-900 dark:hover:text-zinc-100">
                                Fecha
                                @if($sortBy === 'fecha_generacion')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Generado por</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Estado</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($fichas as $ficha)
                        @php
                            $esValida = $ficha->esValida();
                            $datosVivienda = $ficha->datos_snapshot['vivienda'] ?? [];
                        @endphp
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs font-semibold text-zinc-800 dark:text-zinc-100">
                                    {{ $ficha->codigo_ficha }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge color="indigo" size="sm">
                                    {{ $datosVivienda['codigo_vivienda'] ?? 'N/A' }}
                                </flux:badge>
                                <p class="text-xs text-zinc-500 mt-1">{{ $datosVivienda['sector'] ?? '' }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $datosVivienda['propietario'] ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden w-16">
                                        <div class="h-full bg-blue-600" style="width: {{ min(100, $datosVivienda['avance_total'] ?? 0) }}%"></div>
                                    </div>
                                    <span class="text-xs font-medium">
                                        {{ number_format($datosVivienda['avance_total'] ?? 0, 1) }}%
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-zinc-600 dark:text-zinc-400">
                                {{ $ficha->fecha_generacion?->format('d/m/Y H:i') ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-zinc-600 dark:text-zinc-400">
                                {{ $ficha->user->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($esValida)
                                    <flux:badge color="emerald" size="xs">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Válida
                                        </span>
                                    </flux:badge>
                                @else
                                    <flux:badge color="red" size="xs">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            Alterada
                                        </span>
                                    </flux:badge>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <flux:button 
                                        wire:navigate 
                                        href="{{ route('fichas-tecnicas.show', ['ficha' => $ficha->id]) }}" 
                                        variant="ghost" 
                                        size="xs"
                                        title="Ver detalle"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </flux:button>

                                    <a 
                                        href="{{ $ficha->urlDescarga() }}" 
                                        target="_blank"
                                        wire:ignore
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-md text-zinc-600 hover:text-blue-600 dark:text-zinc-400 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors"
                                        title="Descargar PDF"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </a>

                                    <a 
                                        href="{{ $ficha->urlPublica() }}" 
                                        target="_blank"
                                        wire:ignore
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-md text-zinc-600 hover:text-emerald-600 dark:text-zinc-400 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors"
                                        title="Ver validación pública"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/>
                                        </svg>
                                    </a>

                                    @role('Super Admin')
                                        <flux:button 
                                            wire:click="deleteFicha({{ $ficha->id }})"
                                            wire:confirm="¿Estás seguro de eliminar la ficha {{ $ficha->codigo_ficha }}? Esta acción no se puede deshacer."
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
                            <td colspan="8" class="px-4 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-zinc-300 dark:text-zinc-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-zinc-500 dark:text-zinc-400 text-sm">No se encontraron fichas técnicas</p>
                                @if($search || $fechaDesde || $fechaHasta || $filterValidez)
                                    <flux:button wire:click="clearFilters" variant="outline" size="sm" class="mt-3">
                                        Limpiar filtros
                                    </flux:button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fichas->hasPages())
            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                {{ $fichas->links() }}
            </div>
        @endif
    </div>
</div>
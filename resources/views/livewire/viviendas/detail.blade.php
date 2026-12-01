<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <flux:button wire:navigate href="{{ route('viviendas.index') }}" variant="ghost" size="sm" class="!p-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </flux:button>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">
                            {{ $vivienda->codigo_vivienda }}
                        </h2>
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
                        <flux:badge :color="$etiquetaColor" size="sm">
                            {{ ucfirst($vivienda->etiqueta) }}
                        </flux:badge>
                        {{-- ⭐ Badge de Intervención en el header --}}
                        @if($estadisticasIntervencion['en_intervencion'] ?? false)
                            <flux:badge color="purple" size="sm">
                                En Intervención
                            </flux:badge>
                        @endif
                        {{-- ⭐ NUEVO: Badge de Observación en el header (solo si tiene) --}}
                        @if($vivienda->tieneObservacion())
                            <flux:badge color="amber" size="sm">
                                <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                                </svg>
                                Con Observación
                            </flux:badge>
                        @endif
                    </div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                        {{ $vivienda->sector }} • {{ $vivienda->numero_familias }} {{ Str::plural('familia', $vivienda->numero_familias) }}
                        @if(($estadisticasIntervencion['en_intervencion'] ?? false) && ($estadisticasIntervencion['grupo_intervencion'] ?? null))
                            • <span class="text-purple-600 dark:text-purple-400 font-medium">{{ $estadisticasIntervencion['grupo_intervencion'] }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                @if($vivienda->id)
                    @role('Super Admin|Supervisor|Usuario de Carga')
                        <flux:button wire:navigate href="{{ route('viviendas.edit', ['vivienda' => $vivienda->id]) }}" variant="primary" size="sm">
                            <x-slot name="icon">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </x-slot>
                            Editar
                        </flux:button>
                    @endrole
                @endif

                @role('Super Admin|Supervisor|Usuario de Carga')
                    <flux:button 
                        wire:click="generateFichaTecnica" 
                        variant="outline" 
                        size="sm"
                        wire:loading.attr="disabled"
                        wire:target="generateFichaTecnica"
                    >
                        <x-slot name="icon">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                            </svg>
                        </x-slot>
                        <span wire:loading.remove wire:target="generateFichaTecnica">
                            Generar Ficha Histórica
                        </span>
                        <span wire:loading wire:target="generateFichaTecnica">
                            Generando...
                        </span>
                    </flux:button>
                @endrole

                {{-- ⭐ QR PERMANENTE: Siempre visible porque la vivienda siempre tiene qr_token --}}
                <flux:button wire:click="toggleQrModal" variant="outline" size="sm">
                    <x-slot name="icon">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </x-slot>
                    QR
                </flux:button>

                @role('Super Admin')
                    <flux:button 
                        wire:click="deleteVivienda"
                        wire:confirm="¿Estás seguro de que deseas eliminar esta vivienda?"
                        variant="danger" 
                        size="sm"
                    >
                        <x-slot name="icon">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </x-slot>
                        Eliminar
                    </flux:button>
                @endrole
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <flux:toast variant="success" duration="4000">{{ session('success') }}</flux:toast>
    @endif

    @if (session()->has('error'))
        <flux:toast variant="danger" duration="5000">{{ session('error') }}</flux:toast>
    @endif

    @if (session()->has('warning'))
        <flux:toast variant="warning" duration="4000">{{ session('warning') }}</flux:toast>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- COLUMNA IZQUIERDA: Información Principal -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Avance Total -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 p-6 rounded-xl border border-blue-200 dark:border-blue-800">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">Avance Total de esta Vivienda</h3>
                    <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                        {{ number_format($vivienda->avance_total ?? 0, 1) }}%
                    </span>
                </div>
                <div class="h-4 bg-white dark:bg-zinc-900 rounded-full overflow-hidden shadow-inner">
                    <div 
                        class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 transition-all duration-500"
                        style="width: {{ min(100, max(0, $vivienda->avance_total ?? 0)) }}%"
                    ></div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════════ --}}
            {{-- ⭐ SECCIÓN: ESTADO DE INTERVENCIÓN (solo si aplica)            --}}
            {{-- ═══════════════════════════════════════════════════════════════ --}}
            @if($estadisticasIntervencion['en_intervencion'] ?? false)
                <div class="bg-gradient-to-br from-purple-50 to-fuchsia-50 dark:from-purple-900/20 dark:to-fuchsia-900/20 p-6 rounded-xl border border-purple-200 dark:border-purple-800">
                    {{-- Header de la sección --}}
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">
                                Estado de Intervención
                            </h3>
                        </div>
                    </div>

                    {{-- Nombre del grupo --}}
                    @if($estadisticasIntervencion['grupo_intervencion'])
                        <div class="bg-white dark:bg-zinc-900 p-3 rounded-lg border border-purple-200 dark:border-purple-800/50 mb-4">
                            <p class="text-[10px] uppercase tracking-wider text-zinc-500 dark:text-zinc-400 font-semibold mb-0.5">
                                Grupo de Intervención
                            </p>
                            <p class="text-sm font-bold text-zinc-800 dark:text-zinc-100">
                                {{ $estadisticasIntervencion['grupo_intervencion'] }}
                            </p>
                        </div>

                        {{-- Estadísticas del grupo --}}
                        @if($estadisticasIntervencion['promedio_grupo'] !== null)
                            @php
                                $avanceVivienda = $vivienda->avance_total ?? 0;
                                $promedioGrupo = $estadisticasIntervencion['promedio_grupo'];
                                $diferencia = $estadisticasIntervencion['diferencia_con_grupo'] ?? 0;
                                
                                if ($diferencia > 0.5) {
                                    $diferenciaClass = 'text-emerald-600 dark:text-emerald-400';
                                    $diferenciaBg = 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-800/50';
                                    $diferenciaIcon = '▲';
                                    $diferenciaTexto = '+' . number_format($diferencia, 1) . '% sobre el grupo';
                                } elseif ($diferencia < -0.5) {
                                    $diferenciaClass = 'text-red-600 dark:text-red-400';
                                    $diferenciaBg = 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800/50';
                                    $diferenciaIcon = '▼';
                                    $diferenciaTexto = number_format($diferencia, 1) . '% bajo el grupo';
                                } else {
                                    $diferenciaClass = 'text-amber-600 dark:text-amber-400';
                                    $diferenciaBg = 'bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800/50';
                                    $diferenciaIcon = '=';
                                    $diferenciaTexto = 'Igual al promedio';
                                }
                            @endphp

                            {{-- Grid de estadísticas --}}
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div class="bg-white dark:bg-zinc-900 p-3 rounded-lg border border-purple-200 dark:border-purple-800/50 text-center">
                                    <p class="text-[10px] uppercase tracking-wider text-zinc-500 dark:text-zinc-400 font-semibold mb-1">
                                        Promedio Grupo
                                    </p>
                                    <p class="text-xl font-bold text-purple-600 dark:text-purple-400">
                                        {{ number_format($promedioGrupo, 1) }}%
                                    </p>
                                </div>
                                <div class="bg-white dark:bg-zinc-900 p-3 rounded-lg border border-purple-200 dark:border-purple-800/50 text-center">
                                    <p class="text-[10px] uppercase tracking-wider text-zinc-500 dark:text-zinc-400 font-semibold mb-1">
                                        Viviendas Grupo
                                    </p>
                                    <p class="text-xl font-bold text-zinc-700 dark:text-zinc-300">
                                        {{ $estadisticasIntervencion['total_viviendas_grupo'] }}
                                    </p>
                                </div>
                            </div>
                        @else
                            {{-- Mensaje cuando no hay datos suficientes del grupo --}}
                            <div class="bg-white dark:bg-zinc-900 p-3 rounded-lg border border-purple-200 dark:border-purple-800/50 text-center">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                    No hay suficientes datos para calcular estadísticas del grupo.
                                </p>
                            </div>
                        @endif
                    @else
                        {{-- Mensaje cuando no tiene grupo asignado --}}
                        <div class="bg-white dark:bg-zinc-900 p-3 rounded-lg border border-purple-200 dark:border-purple-800/50 flex items-start gap-2">
                            <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs text-zinc-600 dark:text-zinc-400">
                                Esta vivienda está en intervención pero aún no tiene un grupo asignado. 
                                <a href="{{ route('viviendas.edit', ['vivienda' => $vivienda->id]) }}" 
                                   wire:navigate
                                   class="text-purple-600 dark:text-purple-400 hover:underline font-medium">
                                    Asignar grupo
                                </a>
                            </p>
                        </div>
                    @endif
                </div>
            @endif

            {{-- ═══════════════════════════════════════════════════════════════ --}}
            {{-- ⭐ NUEVA SECCIÓN: OBSERVACIONES (solo si tiene contenido)      --}}
            {{-- ═══════════════════════════════════════════════════════════════ --}}
            @if($vivienda->tieneObservacion())
                <div 
                    class="bg-amber-50/50 dark:bg-amber-900/10 rounded-xl border border-amber-200/60 dark:border-amber-800/50 overflow-hidden"
                    x-data="{ 
                        expanded: false,
                        text: @js($vivienda->observacion),
                        threshold: 300,
                        get isLong() { return this.text.length > this.threshold; },
                        get displayText() { 
                            return this.expanded || !this.isLong 
                                ? this.text 
                                : this.text.substring(0, this.threshold) + '...'; 
                        }
                    }"
                > 
                    <div class="p-5">
                        {{-- Header --}}
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-bold text-zinc-800 dark:text-zinc-100">
                                    Observación
                                </h3>
                            </div>
                        </div>

                        {{-- Texto de la observación (preserva saltos de línea) --}}
                        <div class="bg-white dark:bg-zinc-900 p-4 rounded-lg border border-amber-200/60 dark:border-amber-800/40">
                            <p 
                                class="text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed whitespace-pre-line"
                                x-text="displayText"
                            ></p>
                        </div>

                        {{-- Botón expandir/colapsar (solo si el texto es largo) --}}
                        <div class="mt-3 flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-[10px] text-zinc-500 dark:text-zinc-400">
                                <span>
                                    Registradas por 
                                    <strong>{{ $vivienda->usuario->name ?? 'el sistema' }}</strong>
                                </span>
                            </div>

                            <template x-if="isLong">
                                <button 
                                    @click="expanded = !expanded"
                                    type="button"
                                    class="text-xs font-medium text-amber-700 dark:text-amber-400 hover:text-amber-800 dark:hover:text-amber-300 transition-colors flex items-center gap-1"
                                >
                                    <span x-text="expanded ? 'Ver menos' : 'Ver más'"></span>
                                    <svg 
                                        class="w-3.5 h-3.5 transition-transform duration-200" 
                                        :class="{ 'rotate-180': expanded }"
                                        fill="none" 
                                        stroke="currentColor" 
                                        viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Datos Generales -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Datos Generales</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Código de Vivienda</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $vivienda->codigo_vivienda }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Sector</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $vivienda->sector }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Propietario(s)</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $vivienda->propietario }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Número de Familias</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $vivienda->numero_familias }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Registrado por</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $vivienda->usuario->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Galería de Imágenes -->
            @if(count($images) > 0)
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
                        Fotografías 
                        <span class="text-sm font-normal text-zinc-500">({{ count($images) }})</span>
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                        @foreach($images as $index => $path)
                            <button 
                                wire:click="openLightbox({{ $index }})"
                                class="aspect-square rounded-lg overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-400 transition-colors group"
                            >
                                <img 
                                    src="{{ Storage::disk('public')->url($path) }}" 
                                    alt="Imagen {{ $index + 1 }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                                >
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Obras -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">
                        Obras 
                        <span class="text-sm font-normal text-zinc-500">({{ $obras->count() }})</span>
                    </h3>
                    @role('Super Admin|Supervisor|Usuario de Carga')
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            Editar el % de avance directamente
                        </p>
                    @endrole
                </div>

                @if($obras->isEmpty())
                    <div class="text-center py-8 text-zinc-400">
                        <svg class="w-16 h-16 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-sm">No hay obras registradas para esta vivienda</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($obrasPorCategoria as $categoriaId => $obrasCategoria)
                            @php
                                $categoria = $obrasCategoria->first()->categoria;
                            @endphp
                            
                            <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                                <div class="bg-zinc-50 dark:bg-zinc-800/50 px-4 py-2 border-b border-zinc-200 dark:border-zinc-700">
                                    <h4 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">
                                        {{ $categoria->nombre_categoria ?? 'Sin categoría' }}
                                    </h4>
                                </div>

                                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                                    @foreach($obrasCategoria as $obra)
                                        <div class="p-4" wire:key="obra-{{ $obra->id }}">
                                            <div class="flex items-start justify-between gap-4 mb-3">
                                                <div class="flex-1">
                                                    <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100 mb-1">
                                                        {{ $obra->actividad->nombre_actividad ?? 'Sin actividad' }}
                                                    </p>
                                                    @if($obra->observacion)
                                                        <p class="text-xs text-zinc-600 dark:text-zinc-400">
                                                            {{ $obra->observacion }}
                                                        </p>
                                                    @endif
                                                </div>
                                                @php
                                                    $estatusColor = match($obra->estatus) {
                                                        'por_iniciar' => 'red',
                                                        'en_desarrollo' => 'amber',
                                                        'culminado' => 'emerald',
                                                        'n_a' => 'zinc',
                                                        default => 'zinc'
                                                    };
                                                    $estatusLabel = match($obra->estatus) {
                                                        'por_iniciar' => 'Por iniciar',
                                                        'en_desarrollo' => 'En desarrollo',
                                                        'culminado' => 'Culminado',
                                                        'n_a' => 'N/A',
                                                        default => 'Desconocido'
                                                    };
                                                @endphp
                                                <flux:badge :color="$estatusColor" size="xs" class="flex-shrink-0">
                                                    {{ $estatusLabel }}
                                                </flux:badge>
                                            </div>

                                            @if($obra->estatus !== 'n_a')
                                                <div class="flex items-center gap-3">
                                                    {{-- Barra de progreso visual --}}
                                                    <div class="flex-1 h-2 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                                                        <div 
                                                            class="h-full transition-all duration-300 {{ 
                                                                $obra->porcentaje_avance >= 100 ? 'bg-green-500' : 
                                                                ($obra->porcentaje_avance >= 50 ? 'bg-yellow-500' : 'bg-red-500')
                                                            }}"
                                                            style="width: {{ min(100, max(0, $obra->porcentaje_avance)) }}%"
                                                        ></div>
                                                    </div>

                                                    {{-- ⭐ INPUT EDITABLE DE AVANCE --}}
                                                    @role('Super Admin|Supervisor|Usuario de Carga')
                                                        <div class="relative flex items-center gap-1">
                                                            <input 
                                                                type="number" 
                                                                min="0" 
                                                                max="100" 
                                                                step="1"
                                                                value="{{ $obra->porcentaje_avance }}"
                                                                wire:change="updateAvanceObra({{ $obra->id }}, $event.target.value)"
                                                                wire:loading.attr="disabled"
                                                                wire:target="updateAvanceObra"
                                                                class="w-17 px-2 py-1 text-xs font-semibold text-right bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                                            >
                                                            <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400">%</span>

                                                            {{-- Indicador de loading individual --}}
                                                            <div wire:loading wire:target="updateAvanceObra({{ $obra->id }})" class="absolute -right-6">
                                                                <svg class="w-4 h-4 text-blue-500 animate-spin" fill="none" viewBox="0 0 24 24">
                                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                                </svg>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400 min-w-[3rem] text-right">
                                                            {{ number_format($obra->porcentaje_avance, 1) }}%
                                                        </span>
                                                    @endrole
                                                </div>
                                            @else
                                                <div class="flex items-center justify-end">
                                                    <span class="text-xs text-zinc-400">Obra no aplica</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- COLUMNA DERECHA: Información Complementaria -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- ⭐ QR Permanente de la Vivienda (destacado) -->
            <div class="bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-indigo-900/20 dark:to-blue-900/20 p-4 rounded-xl border border-indigo-200 dark:border-indigo-800">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    QR Permanente
                </h3>
                <p class="text-[11px] text-zinc-600 dark:text-zinc-400 mb-3">
                    Este QR <strong>nunca cambia</strong> y muestra los datos en vivo de la vivienda.
                    Ideal para imprimir y pegar físicamente.
                </p>
                <button 
                    wire:click="toggleQrModal"
                    class="flex items-center justify-center gap-2 w-full px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Ver / Imprimir QR
                </button>
            </div>

            {{-- ⭐ Resumen rápido de intervención en columna derecha (si aplica) --}}
            @if($estadisticasIntervencion['en_intervencion'] ?? false)
                <div class="bg-gradient-to-br from-purple-50 to-fuchsia-50 dark:from-purple-900/20 dark:to-fuchsia-900/20 p-4 rounded-xl border border-purple-200 dark:border-purple-800">
                    <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Intervención
                    </h3>
                    
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-zinc-600 dark:text-zinc-400">Estado:</span>
                            <flux:badge color="purple" size="xs">
                                Activa
                            </flux:badge>
                        </div>
                        
                        @if($estadisticasIntervencion['grupo_intervencion'])
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-zinc-600 dark:text-zinc-400">Grupo:</span>
                                <span class="text-xs font-semibold text-zinc-800 dark:text-zinc-100 truncate max-w-[60%]" 
                                      title="{{ $estadisticasIntervencion['grupo_intervencion'] }}">
                                    {{ Str::limit($estadisticasIntervencion['grupo_intervencion'], 25) }}
                                </span>
                            </div>
                        @endif

                        @if($estadisticasIntervencion['promedio_grupo'] !== null)
                            <div class="pt-2 border-t border-purple-200 dark:border-purple-800/50">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-zinc-600 dark:text-zinc-400">Promedio grupo:</span>
                                    <span class="text-xs font-bold text-purple-600 dark:text-purple-400">
                                        {{ number_format($estadisticasIntervencion['promedio_grupo'], 1) }}%
                                    </span>
                                </div>
                                <div class="flex items-center justify-between mt-1">
                                    <span class="text-xs text-zinc-600 dark:text-zinc-400">Viviendas grupo:</span>
                                    <span class="text-xs font-semibold text-zinc-800 dark:text-zinc-100">
                                        {{ $estadisticasIntervencion['total_viviendas_grupo'] }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Fichas Técnicas Históricas (snapshots opcionales) -->
            @if($totalFichas > 0)
                <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-2">Fichas Históricas</h3>
                    <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mb-3">
                        Snapshots congelados del estado de la vivienda en momentos específicos.
                    </p>
                    
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-zinc-600 dark:text-zinc-400">Total generadas:</span>
                            <flux:badge color="indigo" size="sm">{{ $totalFichas }}</flux:badge>
                        </div>

                        @if($ultimaFicha)
                            <div class="pt-2 border-t border-zinc-200 dark:border-zinc-700">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Última ficha:</p>
                                <p class="text-xs font-mono font-semibold text-zinc-800 dark:text-zinc-100 mb-2">
                                    {{ $ultimaFicha->codigo_ficha }}
                                </p>
                                <p class="text-[10px] text-zinc-500 dark:text-zinc-400">
                                    Generada: {{ $ultimaFicha->fecha_generacion?->format('d/m/Y') ?? 'N/A' }}
                                </p>
                                @if($ultimaFicha->esValida())
                                    <flux:badge color="emerald" size="xs" class="mt-2">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Válida
                                    </flux:badge>
                                @else
                                    <flux:badge color="red" size="xs" class="mt-2">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        Alterada
                                    </flux:badge>
                                @endif

                                @role('Super Admin|Supervisor|Usuario de Carga|Usuario Vista')
                                    <a 
                                        href="{{ $ultimaFicha->urlDescarga() }}" 
                                        target="_blank"
                                        wire:ignore
                                        class="flex items-center justify-center gap-2 w-full mt-3 px-3 py-2 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 text-xs font-medium rounded-lg transition-colors border border-zinc-200 dark:border-zinc-700"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        Descargar PDF
                                    </a>
                                @endrole
                            </div>
                        @endif

                        @if($vivienda->id)
                            <a 
                                href="{{ route('viviendas.fichas-tecnicas.historial', ['vivienda' => $vivienda->id]) }}" 
                                wire:navigate
                                class="flex items-center justify-center gap-2 w-full mt-3 px-4 py-2 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 text-sm font-medium rounded-lg transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                                </svg>
                                Ver Historial Completo
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-zinc-50 dark:bg-zinc-900/50 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-2">Fichas Históricas</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-3">
                        Genera snapshots del estado actual de la vivienda para auditoría o entregas oficiales.
                    </p>
                    @role('Super Admin|Supervisor|Usuario de Carga')
                        <flux:button 
                            wire:click="generateFichaTecnica" 
                            variant="outline" 
                            size="sm"
                            class="w-full"
                            wire:loading.attr="disabled"
                            wire:target="generateFichaTecnica"
                        >
                            <x-slot name="icon">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </x-slot>
                            <span wire:loading.remove wire:target="generateFichaTecnica">
                                Generar Primera Ficha
                            </span>
                            <span wire:loading wire:target="generateFichaTecnica">
                                Generando...
                            </span>
                        </flux:button>
                    @endrole
                </div>
            @endif

            <!-- Auditoría -->
            <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-3">Información de Auditoría</h3>
                
                <div class="space-y-3 text-xs">
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Creado</p>
                        <p class="font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $vivienda->created_at?->format('d/m/Y H:i') ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Última actualización</p>
                        <p class="font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $vivienda->updated_at?->format('d/m/Y H:i') ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">ID</p>
                        <p class="font-mono text-[10px] text-zinc-600 dark:text-zinc-400 break-all">
                            {{ $vivienda->id }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Accesos Rápidos -->
            <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-3">Accesos Rápidos</h3>
                
                <div class="space-y-2">
                    {{-- ⭐ Ver página pública (dinámica, en tiempo real) --}}
                    <a 
                        href="{{ $urlPublica }}" 
                        target="_blank"
                        wire:ignore
                        class="flex items-center gap-2 p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors text-sm text-zinc-700 dark:text-zinc-300"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span class="flex-1">Ver página pública</span>
                        <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>

                    {{-- ⭐ Ver código QR --}}
                    <button 
                        wire:click="toggleQrModal"
                        class="flex items-center gap-2 p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors text-sm text-zinc-700 dark:text-zinc-300 w-full text-left"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                        Ver / Imprimir QR
                    </button>

                    {{-- ⭐ Historial de Fichas --}}
                    @if($vivienda->id)
                        <a 
                            href="{{ route('viviendas.fichas-tecnicas.historial', ['vivienda' => $vivienda->id]) }}" 
                            wire:navigate
                            class="flex items-center gap-2 p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors text-sm text-zinc-700 dark:text-zinc-300"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                            </svg>
                            Historial de Fichas
                            @if($totalFichas > 0)
                                <flux:badge color="indigo" size="xs" class="ml-auto">{{ $totalFichas }}</flux:badge>
                            @endif
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal QR PERMANENTE -->
    @if($showQrModal && $qrImage)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" wire:click="toggleQrModal">
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 max-w-sm w-full" wire:click.stop>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">QR Permanente</h3>
                    <button wire:click="toggleQrModal" class="text-zinc-400 hover:text-zinc-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="text-center">
                    <img src="{{ $qrImage }}" alt="QR Code" class="mx-auto mb-4">
                    
                    <div class="bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg p-3 mb-3">
                        <p class="text-xs text-indigo-800 dark:text-indigo-200 leading-relaxed">
                            <strong>Este QR nunca cambia</strong>. Al escanearlo muestra los datos 
                            <strong>en tiempo real</strong> de la vivienda: avance actual, obras e imágenes actualizadas.
                        </p>
                    </div>

                    <div class="bg-zinc-50 dark:bg-zinc-800 p-3 rounded-lg mb-3 text-left">
                        <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mb-1">Vivienda:</p>
                        <p class="text-xs font-semibold text-zinc-800 dark:text-zinc-100">
                            {{ $vivienda->codigo_vivienda }}
                        </p>
                        <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-2 mb-1">Avance actual:</p>
                        <p class="text-sm font-bold text-blue-600 dark:text-blue-400">
                            {{ number_format($vivienda->avance_total ?? 0, 1) }}%
                        </p>
                    </div>
                    
                    <p class="text-[10px] font-mono text-zinc-400 dark:text-zinc-500 break-all mb-4">
                        {{ $urlPublica }}
                    </p>

                    <div class="flex gap-2 justify-center">
                        <a 
                            href="{{ $urlPublica }}" 
                            target="_blank"
                            wire:ignore
                            class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Ver página pública
                        </a>
                        <button 
                            onclick="window.print()"
                            class="flex items-center gap-2 px-4 py-2 bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 text-xs font-medium rounded-lg transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Imprimir
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Lightbox de Imágenes -->
    @if($showLightbox && count($images) > 0)
        <div class="fixed inset-0 bg-black/90 flex items-center justify-center z-50" wire:click="closeLightbox">
            <button class="absolute top-4 right-4 text-white hover:text-zinc-300" wire:click="closeLightbox">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            @if(count($images) > 1)
                <button 
                    class="absolute left-4 text-white hover:text-zinc-300" 
                    wire:click.stop="previousImage"
                >
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <button 
                    class="absolute right-4 text-white hover:text-zinc-300" 
                    wire:click.stop="nextImage"
                >
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            @endif

            <div class="max-w-5xl max-h-[90vh] p-4" wire:click.stop>
                <img 
                    src="{{ Storage::disk('public')->url($images[$selectedImageIndex]) }}" 
                    alt="Imagen {{ $selectedImageIndex + 1 }}"
                    class="max-w-full max-h-full object-contain rounded-lg"
                >
                <p class="text-center text-white text-sm mt-4">
                    Imagen {{ $selectedImageIndex + 1 }} de {{ count($images) }}
                </p>
            </div>
        </div>
    @endif
</div>
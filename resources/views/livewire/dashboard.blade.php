<div class="w-full">
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- HEADER: Saludo y fecha                                         -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="mb-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">
                    Bienvenido(a), {{ $user->name }}
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                    {{ now()->translatedFormat('l, d \d\e F \d\e Y') }}
                </p>
            </div>
            @if($user->hasRole('Super Admin'))
                <flux:text class="truncate text-red-600 dark:text-red-400 text-[11px]">
                    Super Administrador
                </flux:text>
            @elseif($user->hasRole('Supervisor'))
                <flux:text class="truncate text-indigo-600 dark:text-indigo-400 text-[11px]">
                    Supervisor
                </flux:text>
            @elseif($user->hasRole('Usuario de Carga'))
                <flux:text class="truncate text-blue-600 dark:text-blue-400 text-[11px]">
                    Usuario de Carga
                </flux:text>
            @elseif($user->hasRole('Usuario Vista'))
                <flux:text class="truncate text-zinc-600 dark:text-zinc-400 text-[11px]">
                    Usuario Vista
                </flux:text>
            @endif
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- AVANCE PROMEDIO GENERAL DEL SISTEMA                            -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 p-6 rounded-xl border border-blue-200 dark:border-blue-800 mb-4">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">
                    Avance Promedio del Sistema
                </h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400">
                    Promedio de avance de todas las viviendas registradas ({{ $totalViviendas }} total)
                </p>
            </div>
            <span class="text-4xl font-bold text-blue-600 dark:text-blue-400">
                {{ number_format($avancePromedio ?? 0, 1) }}%
            </span>
        </div>
        <div class="h-4 bg-white dark:bg-zinc-900 rounded-full overflow-hidden shadow-inner">
            <div 
                class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 transition-all duration-500"
                style="width: {{ min(100, max(0, $avancePromedio ?? 0)) }}%"
            ></div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- ⭐ NUEVA SECCIÓN: ESTADÍSTICAS DE INTERVENCIÓN                -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="bg-gradient-to-br from-purple-50 to-fuchsia-50 dark:from-purple-900/20 dark:to-fuchsia-900/20 p-6 rounded-xl border border-purple-200 dark:border-purple-800 mb-6">
        <div class="flex items-center gap-2 mb-4">
            <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">
                Viviendas en Intervención
            </h3>
        </div>

        @if(($totalEnIntervencion ?? 0) > 0)
            {{-- Tarjeta principal: Avance promedio de intervención --}}
            <div class="mb-5">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">
                            Avance Promedio en Intervención
                        </p>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400">
                            Basado en {{ $totalEnIntervencion }} vivienda{{ $totalEnIntervencion !== 1 ? 's' : '' }} activa{{ $totalEnIntervencion !== 1 ? 's' : '' }}
                        </p>
                    </div>
                    <span class="text-3xl font-bold text-purple-600 dark:text-purple-400">
                        {{ number_format($avancePromedioIntervencion ?? 0, 1) }}%
                    </span>
                </div>
                <div class="h-3 bg-white dark:bg-zinc-900 rounded-full overflow-hidden shadow-inner">
                    <div 
                        class="h-full bg-gradient-to-r from-purple-500 to-fuchsia-600 transition-all duration-500"
                        style="width: {{ min(100, max(0, $avancePromedioIntervencion ?? 0)) }}%"
                    ></div>
                </div>
            </div>

            {{-- Desglose por Grupo de Intervención --}}
            @if(count($avancePorGrupo ?? []) > 0)
                <div class="border-t border-purple-200 dark:border-purple-800/60 pt-4">
                    <p class="text-xs font-semibold text-zinc-600 dark:text-zinc-400 uppercase tracking-wider mb-3">
                        Avance por Grupo de Intervención
                    </p>
                    <div class="space-y-3">
                        @foreach($avancePorGrupo as $grupo)
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-purple-500 flex-shrink-0"></span>
                                        <span class="text-sm font-medium text-zinc-800 dark:text-zinc-100">
                                            {{ $grupo['grupo'] }}
                                        </span>
                                        <flux:badge color="purple" size="xs">
                                            {{ $grupo['total'] }} viv.
                                        </flux:badge>
                                    </div>
                                    <span class="text-sm font-bold text-purple-700 dark:text-purple-300">
                                        {{ number_format($grupo['promedio'], 1) }}%
                                    </span>
                                </div>
                                <div class="h-2 bg-white dark:bg-zinc-900 rounded-full overflow-hidden shadow-inner">
                                    <div 
                                        class="h-full bg-gradient-to-r from-purple-400 to-fuchsia-500 transition-all duration-500"
                                        style="width: {{ min(100, max(0, $grupo['promedio'])) }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="border-t border-purple-200 dark:border-purple-800/60 pt-4 text-center py-4">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 italic">
                        Las viviendas en intervención aún no tienen asignado un grupo
                    </p>
                </div>
            @endif
        @else
            {{-- Estado vacío: No hay viviendas en intervención --}}
            <div class="flex items-center gap-3 py-3">
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                        No hay viviendas en intervención actualmente
                    </p>
                    <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-0.5">
                        Marca viviendas como "en intervención" desde el formulario de creación o edición para ver estadísticas aquí.
                    </p>
                </div>
            </div>
        @endif
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- ACCESOS RÁPIDOS (Mobile-first: botones grandes)                -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 mb-6">
        <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
            Accesos Rápidos
        </h3>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            
            <!-- Listado de Viviendas -->
            <a 
                wire:navigate 
                href="{{ route('viviendas.index') }}" 
                class="h-24 flex flex-col items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
            >
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span class="text-xs font-semibold">Ver Viviendas</span>
            </a>

            <!-- Registrar Nueva Vivienda -->
            @role('Super Admin|Supervisor|Usuario de Carga')
                <a 
                    wire:navigate 
                    href="{{ route('viviendas.create') }}" 
                    class="h-24 flex flex-col items-center justify-center gap-2 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 border border-zinc-300 dark:border-zinc-600 rounded-lg transition-colors"
                >
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="text-xs font-semibold">Nueva Vivienda</span>
                </a>
            @else
                <div class="h-24 flex flex-col items-center justify-center gap-2 bg-zinc-100 dark:bg-zinc-800 rounded-lg opacity-40 cursor-not-allowed">
                    <svg class="w-7 h-7 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="text-xs font-semibold text-zinc-400">Nueva Vivienda</span>
                    <span class="text-[9px] text-zinc-400">Sin permiso</span>
                </div>
            @endrole

            <!-- Historial de Fichas -->
            <a 
                wire:navigate 
                href="{{ route('fichas-tecnicas.index') }}" 
                class="h-24 flex flex-col items-center justify-center gap-2 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 border border-zinc-300 dark:border-zinc-600 rounded-lg transition-colors"
            >
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-xs font-semibold">Historial Fichas</span>
            </a>

            <!-- Gestionar Categorías -->
            @role('Super Admin|Supervisor')
                <a 
                    wire:navigate 
                    href="{{ route('categorias.index') }}" 
                    class="h-24 flex flex-col items-center justify-center gap-2 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 border border-zinc-300 dark:border-zinc-600 rounded-lg transition-colors"
                >
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span class="text-xs font-semibold">Categorías</span>
                </a>
            @else
                <div class="h-24 flex flex-col items-center justify-center gap-2 bg-zinc-100 dark:bg-zinc-800 rounded-lg opacity-40 cursor-not-allowed">
                    <svg class="w-7 h-7 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span class="text-xs font-semibold text-zinc-400">Categorías</span>
                    <span class="text-[9px] text-zinc-400">Sin permiso</span>
                </div>
            @endrole

            <!-- Gestionar Actividades -->
            @role('Super Admin|Supervisor')
                <a 
                    wire:navigate 
                    href="{{ route('actividades.index') }}" 
                    class="h-24 flex flex-col items-center justify-center gap-2 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 border border-zinc-300 dark:border-zinc-600 rounded-lg transition-colors"
                >
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span class="text-xs font-semibold">Actividades</span>
                </a>
            @else
                <div class="h-24 flex flex-col items-center justify-center gap-2 bg-zinc-100 dark:bg-zinc-800 rounded-lg opacity-40 cursor-not-allowed">
                    <svg class="w-7 h-7 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span class="text-xs font-semibold text-zinc-400">Actividades</span>
                    <span class="text-[9px] text-zinc-400">Sin permiso</span>
                </div>
            @endrole
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- TARJETAS ESTADÍSTICAS PRINCIPALES                              -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="flex flex-wrap gap-3 w-full mb-6">
        
        <!-- Total Viviendas -->
        <div class="flex-1 min-w-[160px] rounded-xl border border-blue-200 dark:border-blue-800 bg-white dark:bg-zinc-900 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                        Total Viviendas
                    </p>
                    <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                        {{ $totalViviendas }}
                    </p>
                    <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">
                        Registradas en el sistema
                    </p>
                </div>
                <div class="rounded-full bg-blue-100 dark:bg-blue-900/30 p-2.5 flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- ⭐ NUEVO: En Intervención -->
        <div class="flex-1 min-w-[160px] rounded-xl border border-purple-200 dark:border-purple-800/50 bg-white dark:bg-zinc-900 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-purple-600 dark:text-purple-400 uppercase tracking-wider">
                        En Intervención
                    </p>
                    <p class="text-3xl font-bold text-purple-600 dark:text-purple-400 mt-2">
                        {{ $totalEnIntervencion ?? 0 }}
                    </p>
                    <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">
                        @if($totalViviendas > 0)
                            {{ number_format((($totalEnIntervencion ?? 0) / $totalViviendas) * 100, 1) }}% del total
                        @else
                            0% del total
                        @endif
                    </p>
                </div>
                <div class="rounded-full bg-purple-100 dark:bg-purple-900/30 p-2.5 flex-shrink-0">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Por Iniciar -->
        <div class="flex-1 min-w-[160px] rounded-xl border border-red-200 dark:border-red-800/50 bg-white dark:bg-zinc-900 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-red-600 dark:text-red-400 uppercase tracking-wider">
                        Por Iniciar
                    </p>
                    <p class="text-3xl font-bold text-red-600 dark:text-red-400 mt-2">
                        {{ $viviendasPorIniciar }}
                    </p>
                    <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">
                        @if($totalViviendas > 0)
                            {{ number_format(($viviendasPorIniciar / $totalViviendas) * 100, 1) }}% del total
                        @else
                            0% del total
                        @endif
                    </p>
                </div>
                <div class="rounded-full bg-red-100 dark:bg-red-900/30 p-2.5 flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- En Desarrollo -->
        <div class="flex-1 min-w-[160px] rounded-xl border border-amber-200 dark:border-amber-800/50 bg-white dark:bg-zinc-900 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-amber-600 dark:text-amber-400 uppercase tracking-wider">
                        En Desarrollo
                    </p>
                    <p class="text-3xl font-bold text-amber-600 dark:text-amber-400 mt-2">
                        {{ $viviendasEnDesarrollo }}
                    </p>
                    <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">
                        @if($totalViviendas > 0)
                            {{ number_format(($viviendasEnDesarrollo / $totalViviendas) * 100, 1) }}% del total
                        @else
                            0% del total
                        @endif
                    </p>
                </div>
                <div class="rounded-full bg-amber-100 dark:bg-amber-900/30 p-2.5 flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Culminadas -->
        <div class="flex-1 min-w-[160px] rounded-xl border border-emerald-200 dark:border-emerald-800/50 bg-white dark:bg-zinc-900 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">
                        Culminadas
                    </p>
                    <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">
                        {{ $viviendasCulminadas }}
                    </p>
                    <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mt-1">
                        @if($totalViviendas > 0)
                            {{ number_format(($viviendasCulminadas / $totalViviendas) * 100, 1) }}% del total
                        @else
                            0% del total
                        @endif
                    </p>
                </div>
                <div class="rounded-full bg-emerald-100 dark:bg-emerald-900/30 p-2.5 flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- GRID: DISTRIBUCIÓN POR ETIQUETA + FICHAS TÉCNICAS              -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <!-- Distribución por Etiqueta -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
                Clasificación por Etiqueta
            </h3>
            
            <div class="space-y-3">
                @foreach($viviendasPorEtiqueta as $etiqueta => $cantidad)
                    @php
                        $color = match($etiqueta) {
                            'verde' => 'emerald',
                            'amarillo' => 'amber',
                            'rojo' => 'red',
                            'azul' => 'blue',
                            'gris' => 'zinc',
                            'negro' => 'zinc',
                            default => 'zinc'
                        };
                        $porcentaje = $totalViviendas > 0 
                            ? ($cantidad / $totalViviendas) * 100 
                            : 0;
                    @endphp
                    
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <flux:badge :color="$color" size="xs">
                                    {{ ucfirst($etiqueta) }}
                                </flux:badge>
                                <span class="text-xs text-zinc-500 dark:text-zinc-400">
                                    {{ $cantidad }} vivienda{{ $cantidad !== 1 ? 's' : '' }}
                                </span>
                            </div>
                            <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                                {{ number_format($porcentaje, 1) }}%
                            </span>
                        </div>
                        <div class="h-2 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-{{ $color }}-500 transition-all duration-300"
                                style="width: {{ $porcentaje }}%"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Estadísticas de Fichas Técnicas -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
                Fichas Técnicas
            </h3>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                    <p class="text-xs text-blue-600 dark:text-blue-400 font-semibold uppercase">Total</p>
                    <p class="text-2xl font-bold text-blue-700 dark:text-blue-300 mt-1">
                        {{ $totalFichas }}
                    </p>
                </div>
                <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg border border-emerald-200 dark:border-emerald-800">
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold uppercase">Válidas</p>
                    <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300 mt-1">
                        {{ $fichasValidas }}
                    </p>
                </div>
                <div class="p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800">
                    <p class="text-xs text-red-600 dark:text-red-400 font-semibold uppercase">Alteradas</p>
                    <p class="text-2xl font-bold text-red-700 dark:text-red-300 mt-1">
                        {{ $fichasAlteradas }}
                    </p>
                </div>
                <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200 dark:border-indigo-800">
                    <p class="text-xs text-indigo-600 dark:text-indigo-400 font-semibold uppercase">Viviendas</p>
                    <p class="text-2xl font-bold text-indigo-700 dark:text-indigo-300 mt-1">
                        {{ $viviendasConFicha }}
                    </p>
                    <p class="text-[10px] text-indigo-500 mt-1">
                        Con al menos 1 ficha
                    </p>
                </div>
            </div>

            @if($viviendasSinFicha > 0)
                <div class="p-3 bg-amber-50 dark:bg-amber-900/20 rounded-lg border border-amber-200 dark:border-amber-800">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <p class="text-xs text-amber-800 dark:text-amber-300">
                            <strong>{{ $viviendasSinFicha }}</strong> vivienda{{ $viviendasSinFicha !== 1 ? 's' : '' }} aún sin ficha técnica
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- ACTIVIDAD RECIENTE (Grid de 2 columnas)                        -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Últimas Fichas Técnicas -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">
                    Últimas Fichas Técnicas
                </h3>
                @if($totalFichas > 0)
                    <a 
                        wire:navigate 
                        href="{{ route('fichas-tecnicas.index') }}" 
                        class="text-xs text-blue-600 dark:text-blue-400 hover:underline"
                    >
                        Ver todas
                    </a>
                @endif
            </div>
            
            @if($ultimasFichas->isEmpty())
                <div class="text-center py-8 text-zinc-400">
                    <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-sm">No hay fichas técnicas generadas</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($ultimasFichas as $ficha)
                        @php
                            $esValida = $ficha->esValida();
                            $vivienda = $ficha->datos_snapshot['vivienda'] ?? [];
                        @endphp
                        <a 
                            href="{{ route('fichas-tecnicas.show', ['ficha' => $ficha->id]) }}"
                            wire:navigate
                            class="flex items-start gap-3 p-3 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors border border-zinc-100 dark:border-zinc-800"
                        >
                            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="text-xs font-mono font-semibold text-zinc-800 dark:text-zinc-100 truncate">
                                        {{ $ficha->codigo_ficha }}
                                    </p>
                                    @if($esValida)
                                        <flux:badge color="emerald" size="xs">Válida</flux:badge>
                                    @else
                                        <flux:badge color="red" size="xs">Alterada</flux:badge>
                                    @endif
                                </div>
                                <p class="text-xs text-zinc-600 dark:text-zinc-400 truncate">
                                    {{ $vivienda['codigo_vivienda'] ?? 'N/A' }} · {{ $vivienda['propietario'] ?? 'N/A' }}
                                </p>
                                <p class="text-[10px] text-zinc-500 dark:text-zinc-500 mt-0.5">
                                    {{ $ficha->fecha_generacion->diffForHumans() }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Viviendas Recientes -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">
                    Viviendas Recientes
                </h3>
                @if($totalViviendas > 0)
                    <a 
                        wire:navigate 
                        href="{{ route('viviendas.index') }}" 
                        class="text-xs text-blue-600 dark:text-blue-400 hover:underline"
                    >
                        Ver todas
                    </a>
                @endif
            </div>
            
            @if($viviendasRecientes->isEmpty())
                <div class="text-center py-8 text-zinc-400">
                    <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <p class="text-sm">No hay viviendas registradas</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($viviendasRecientes as $vivienda)
                        @php
                            $etiquetaColor = match($vivienda->etiqueta) {
                                'verde' => 'emerald',
                                'amarillo' => 'amber',
                                'rojo' => 'red',
                                'azul' => 'blue',
                                'gris' => 'zinc',
                                'negro' => 'zinc',
                                default => 'zinc'
                            };
                        @endphp
                        <a 
                            href="{{ route('viviendas.show', ['vivienda' => $vivienda->id]) }}"
                            wire:navigate
                            class="flex items-start gap-3 p-3 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors border border-zinc-100 dark:border-zinc-800"
                        >
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="text-xs font-mono font-semibold text-zinc-800 dark:text-zinc-100 truncate">
                                        {{ $vivienda->codigo_vivienda }}
                                    </p>
                                    <flux:badge :color="$etiquetaColor" size="xs">
                                        {{ ucfirst($vivienda->etiqueta) }}
                                    </flux:badge>
                                </div>
                                <p class="text-xs text-zinc-600 dark:text-zinc-400 truncate">
                                    {{ $vivienda->propietario }}
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <div class="flex-1 h-1.5 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                                        <div 
                                            class="h-full bg-blue-500"
                                            style="width: {{ min(100, max(0, $vivienda->avance_total ?? 0)) }}%"
                                        ></div>
                                    </div>
                                    <span class="text-[10px] font-semibold text-zinc-600 dark:text-zinc-400">
                                        {{ number_format($vivienda->avance_total ?? 0, 0) }}%
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
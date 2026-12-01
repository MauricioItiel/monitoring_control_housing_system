<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <flux:button wire:navigate href="{{ route('fichas-tecnicas.index') }}" variant="ghost" size="sm" class="!p-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </flux:button>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Ficha Técnica</h2>
                        <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                            {{ $ficha->codigo_ficha }}
                        </span>
                        @if($esValida)
                            <flux:badge color="emerald" size="sm">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Válida
                                </span>
                            </flux:badge>
                        @else
                            <flux:badge color="red" size="sm">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    Alterada
                                </span>
                            </flux:badge>
                        @endif
                    </div>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                        Generada el {{ $ficha->fecha_generacion?->format('d/m/Y \a \l\a\s H:i') ?? 'N/A' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a 
                    href="{{ $ficha->urlDescarga() }}" 
                    target="_blank"
                    wire:ignore
                    class="inline-flex items-center gap-2 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Descargar PDF
                </a>

                <flux:button wire:click="toggleQrModal" variant="outline" size="sm">
                    <x-slot name="icon">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </x-slot>
                    Ver QR
                </flux:button>

                @if($ficha->vivienda)
                    <flux:button wire:navigate href="{{ route('viviendas.show', ['vivienda' => $ficha->vivienda->id]) }}" variant="outline" size="sm">
                        <x-slot name="icon">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </x-slot>
                        Ver Vivienda
                    </flux:button>
                @endif

                @role('Super Admin')
                    <flux:button 
                        wire:click="deleteFicha"
                        wire:confirm="¿Eliminar definitivamente la ficha {{ $ficha->codigo_ficha }}?"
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
        <flux:toast variant="success" duration="3000">{{ session('success') }}</flux:toast>
    @endif

    @if (session()->has('error'))
        <flux:toast variant="danger" duration="5000">{{ session('error') }}</flux:toast>
    @endif

    @if(!$esValida)
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <h4 class="text-sm font-bold text-red-800 dark:text-red-300 mb-1">
                        ⚠️ Ficha técnica con integridad comprometida
                    </h4>
                    <p class="text-xs text-red-700 dark:text-red-400 leading-relaxed">
                        El hash de validación no coincide con los datos actuales. Esto indica que la ficha o sus datos
                        han sido modificados después de su generación. La información mostrada debe considerarse
                        <strong>no confiable</strong> para efectos oficiales.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- COLUMNA IZQUIERDA -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Datos de la Vivienda (Snapshot) -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Datos de la Vivienda (al momento de la ficha)</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Código de Vivienda</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $viviendaData['codigo_vivienda'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Sector</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $viviendaData['sector'] ?? 'N/A' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Propietario(s)</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $viviendaData['propietario'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Número de Familias</p>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $viviendaData['numero_familias'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Clasificación</p>
                        @php
                            $etiqueta = $viviendaData['etiqueta'] ?? 'gris';
                            $etiquetaColor = match($etiqueta) {
                                'verde' => 'emerald',
                                'amarillo' => 'amber',
                                'rojo' => 'red',
                                'gris' => 'zinc',
                                'negro' => 'zinc',
                                'azul' => 'blue',
                                default => 'zinc'
                            };
                        @endphp
                        <flux:badge :color="$etiquetaColor" size="sm">{{ ucfirst($etiqueta) }}</flux:badge>
                    </div>
                </div>

                <!-- Avance Total -->
                <div class="mt-6 p-4 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">Avance Total Registrado</span>
                        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                            {{ number_format($viviendaData['avance_total'] ?? 0, 1) }}%
                        </span>
                    </div>
                    <div class="h-3 bg-white dark:bg-zinc-900 rounded-full overflow-hidden">
                        <div 
                            class="h-full bg-gradient-to-r from-blue-500 to-indigo-600"
                            style="width: {{ min(100, max(0, $viviendaData['avance_total'] ?? 0)) }}%"
                        ></div>
                    </div>
                </div>
            </div>

            <!-- Obras (Snapshot) -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
                    Obras Registradas 
                    <span class="text-sm font-normal text-zinc-500">
                        ({{ collect($obrasPorCategoria)->flatten(1)->count() }})
                    </span>
                </h3>

                @if($obrasPorCategoria->isEmpty())
                    <div class="text-center py-8 text-zinc-400">
                        <svg class="w-16 h-16 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-sm">No hay obras registradas en esta ficha</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($obrasPorCategoria as $categoriaNombre => $obrasCategoria)
                            <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                                <div class="bg-zinc-50 dark:bg-zinc-800/50 px-4 py-2 border-b border-zinc-200 dark:border-zinc-700">
                                    <h4 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">
                                        {{ $categoriaNombre }}
                                    </h4>
                                </div>

                                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                                    @foreach($obrasCategoria as $obra)
                                        <div class="p-4">
                                            <div class="flex items-start justify-between gap-4 mb-2">
                                                <div class="flex-1">
                                                    <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100 mb-1">
                                                        {{ $obra['actividad'] ?? 'Sin actividad' }}
                                                    </p>
                                                    @if(!empty($obra['observacion']))
                                                        <p class="text-xs text-zinc-600 dark:text-zinc-400">
                                                            {{ $obra['observacion'] }}
                                                        </p>
                                                    @endif
                                                </div>
                                                @php
                                                    $estatus = $obra['estatus'] ?? 'n_a';
                                                    $estatusColor = match($estatus) {
                                                        'por_iniciar' => 'red',
                                                        'en_desarrollo' => 'amber',
                                                        'culminado' => 'emerald',
                                                        'n_a' => 'zinc',
                                                        default => 'zinc'
                                                    };
                                                    $estatusLabel = match($estatus) {
                                                        'por_iniciar' => 'Por iniciar',
                                                        'en_desarrollo' => 'En desarrollo',
                                                        'culminado' => 'Culminado',
                                                        'n_a' => 'N/A',
                                                        default => 'Desconocido'
                                                    };
                                                @endphp
                                                <flux:badge :color="$estatusColor" size="xs">{{ $estatusLabel }}</flux:badge>
                                            </div>

                                            @if($estatus !== 'n_a')
                                                <div class="flex items-center gap-3">
                                                    <div class="flex-1 h-2 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                                                        <div 
                                                            class="h-full transition-all duration-300 {{ 
                                                                ($obra['porcentaje_avance'] ?? 0) >= 100 ? 'bg-green-500' : 
                                                                (($obra['porcentaje_avance'] ?? 0) >= 50 ? 'bg-yellow-500' : 'bg-red-500')
                                                            }}"
                                                            style="width: {{ min(100, max(0, $obra['porcentaje_avance'] ?? 0)) }}%"
                                                        ></div>
                                                    </div>
                                                    <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400 min-w-[3rem] text-right">
                                                        {{ number_format($obra['porcentaje_avance'] ?? 0, 1) }}%
                                                    </span>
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

            <!-- Imágenes (Snapshot) -->
            @if(!empty($viviendaData['images_path']) && count($viviendaData['images_path']) > 0)
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">
                        Registro Fotográfico
                        <span class="text-sm font-normal text-zinc-500">({{ count($viviendaData['images_path']) }})</span>
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                        @foreach($viviendaData['images_path'] as $index => $path)
                            @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($path))
                                <div class="aspect-square rounded-lg overflow-hidden border-2 border-zinc-200 dark:border-zinc-700">
                                    <img 
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($path) }}" 
                                        alt="Imagen {{ $index + 1 }}"
                                        class="w-full h-full object-cover"
                                    >
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Estado de Validación -->
            <div class="{{ $esValida ? 'bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 border-emerald-200 dark:border-emerald-800' : 'bg-gradient-to-br from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border-red-200 dark:border-red-800' }} p-4 rounded-xl border">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-3">Estado de Validación</h3>
                
                <div class="space-y-3">
                    @if($esValida)
                        <div class="flex items-center gap-2 p-3 bg-white dark:bg-zinc-900 rounded-lg">
                            <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="text-sm font-bold text-emerald-700 dark:text-emerald-300">Auténtica</p>
                                <p class="text-[11px] text-emerald-600/80 dark:text-emerald-400/80">Integridad verificada</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2 p-3 bg-white dark:bg-zinc-900 rounded-lg">
                            <svg class="w-8 h-8 text-red-600 dark:text-red-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="text-sm font-bold text-red-700 dark:text-red-300">Alterada</p>
                                <p class="text-[11px] text-red-600/80 dark:text-red-400/80">Hash no coincide</p>
                            </div>
                        </div>
                    @endif

                    <div class="pt-2">
                        <p class="text-[10px] text-zinc-500 dark:text-zinc-400 mb-1 uppercase font-semibold">Hash de Validación</p>
                        <p class="font-mono text-[9px] text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-900 p-2 rounded border border-zinc-200 dark:border-zinc-700 break-all">
                            {{ $ficha->hash_validacion }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Información de Auditoría -->
            <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-3">Auditoría</h3>
                
                <div class="space-y-3 text-xs">
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Vivienda registrada</p>
                        <p class="font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $auditoria['fecha_creacion'] ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Última actualización vivienda</p>
                        <p class="font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $auditoria['ultima_actualizacion'] ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Vivienda creada por</p>
                        <p class="font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $auditoria['creado_por'] ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="pt-2 border-t border-zinc-200 dark:border-zinc-700">
                        <p class="text-zinc-500 dark:text-zinc-400">Ficha generada por</p>
                        <p class="font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $ficha->user->name ?? 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-zinc-500 dark:text-zinc-400">Fecha de generación</p>
                        <p class="font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $ficha->fecha_generacion?->format('d/m/Y H:i:s') ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Accesos Rápidos -->
            <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-800 dark:text-zinc-100 mb-3">Accesos Rápidos</h3>
                
                <div class="space-y-2">
                    <a 
                        href="{{ $ficha->urlPublica() }}" 
                        target="_blank"
                        class="flex items-center gap-2 p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors text-sm text-zinc-700 dark:text-zinc-300"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Página pública de validación
                    </a>

                    <a 
                        href="{{ $ficha->urlDescarga() }}" 
                        target="_blank"
                        wire:ignore
                        class="flex items-center gap-2 p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors text-sm text-zinc-700 dark:text-zinc-300"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Descargar PDF
                    </a>

                    @if($ficha->vivienda)
                        <a 
                            href="{{ route('viviendas.show', ['vivienda' => $ficha->vivienda->id]) }}" 
                            wire:navigate
                            class="flex items-center gap-2 p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors text-sm text-zinc-700 dark:text-zinc-300"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            Ver vivienda actual
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal QR -->
    @if($showQrModal && $qrImage)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" wire:click="toggleQrModal">
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 max-w-sm w-full" wire:click.stop>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">QR de Validación</h3>
                    <button wire:click="toggleQrModal" class="text-zinc-400 hover:text-zinc-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="text-center">
                    <img src="{{ $qrImage }}" alt="QR Code" class="mx-auto mb-4">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-2">
                        Escanea este código para validar la ficha
                    </p>
                    <p class="text-[10px] font-mono text-zinc-400 break-all">
                        {{ $ficha->urlPublica() }}
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>
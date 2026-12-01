<div class="w-full">
    <!-- Header -->
    <div class="border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
        <div class="flex items-center gap-3">
            <flux:button wire:navigate href="{{ route('viviendas.show', ['vivienda' => $vivienda->id]) }}" variant="ghost" size="sm" class="!p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </flux:button>
            <div class="flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Editar Vivienda</h2>
                    <flux:badge color="indigo" size="sm">
                        {{ $vivienda->codigo_vivienda }}
                    </flux:badge>
                </div>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">
                    Actualice los datos generales, clasificación y fotografías de la vivienda.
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

    @if (session()->has('warning'))
        <flux:toast variant="warning" duration="4000">{{ session('warning') }}</flux:toast>
    @endif

    {{-- Helper para generar URLs de imágenes de forma segura --}}
    @php
        $getImageUrl = function($path) {
            if (empty($path)) return null;
            
            if (str_starts_with($path, 'http')) {
                return $path;
            }
            
            if (str_starts_with($path, '/storage/') || str_starts_with($path, 'storage/')) {
                return asset(ltrim($path, '/'));
            }
            
            return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        };
        
        $imageExists = function($path) {
            if (empty($path)) return false;
            $cleanPath = str_starts_with($path, 'storage/') 
                ? substr($path, 8) 
                : (str_starts_with($path, '/storage/') ? substr($path, 9) : $path);
            
            return \Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath);
        };

        // ⭐ Calcular total actual para uso en múltiples lugares
        $totalImagesActual = count($existingImages) + count($newImages);
    @endphp

    <form wire:submit.prevent="update" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- COLUMNA IZQUIERDA: Formularios -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- Sección 1: Datos Generales -->
                <div class="bg-zinc-50 dark:bg-zinc-900/50 p-4 rounded-xl border border-zinc-200/60 dark:border-zinc-800/50">
                    <div class="flex items-center gap-2 mb-3">
                        <svg class="w-4 h-4 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">Datos Generales</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <flux:label>Código de Vivienda *</flux:label>
                            <flux:input wire:model="codigo_vivienda" type="text" required />
                            @error('codigo_vivienda') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                        <div>
                            <flux:label>Sector *</flux:label>
                            <flux:input wire:model="sector" type="text" required />
                            @error('sector') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <flux:label>Propietario(s) *</flux:label>
                            <flux:input wire:model="propietario" type="text" required />
                            @error('propietario') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                        <div>
                            <flux:label>Número de Familias *</flux:label>
                            <flux:input wire:model="numero_familias" type="number" min="1" max="99" required />
                            @error('numero_familias') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        {{-- ═══════════════════════════════════════════════════════════════ --}}
                        {{-- ⭐ NUEVO: Campo Observación (textarea con contador)            --}}
                        {{-- ═══════════════════════════════════════════════════════════════ --}}
                        <div class="sm:col-span-2" x-data="{ 
                            maxLength: 5000,
                            get currentLength() {
                                return ($wire.observacion || '').length;
                            },
                            get percentUsed() {
                                return (this.currentLength / this.maxLength) * 100;
                            },
                            get colorClass() {
                                if (this.percentUsed >= 100) return 'text-red-600 dark:text-red-400';
                                if (this.percentUsed >= 90) return 'text-amber-600 dark:text-amber-400';
                                return 'text-zinc-500 dark:text-zinc-400';
                            }
                        }">
                            <div class="flex items-center justify-between mb-1">
                                <flux:label>
                                    Observaciones
                                    <span class="text-xs font-normal text-zinc-500">(opcional)</span>
                                </flux:label>
                                <span class="text-[10px] font-mono" :class="colorClass">
                                    <span x-text="currentLength"></span> / <span x-text="maxLength"></span> caracteres
                                </span>
                            </div>
                            <flux:textarea 
                                wire:model.live.debounce.500ms="observacion" 
                                rows="4"
                                maxlength="5000"
                                placeholder="Notas generales sobre la vivienda: condiciones especiales, restricciones de acceso, observaciones de campo, instrucciones particulares, etc."
                            />
                            @error('observacion') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                            <p class="text-[10px] text-zinc-400 dark:text-zinc-500 mt-1 flex items-start gap-1">
                                <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>
                                    Campo de texto libre para registrar información adicional relevante sobre la vivienda.
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sección 2: Clasificación Visual -->
                <div class="bg-gradient-to-br from-slate-50 to-zinc-50 dark:from-slate-900/30 dark:to-zinc-900/50 p-4 rounded-xl border border-slate-200/60 dark:border-slate-800/50">
                    <div class="flex items-center gap-2 mb-3">
                        <svg class="w-4 h-4 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <h3 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">Clasificación Visual</h3>
                    </div>

                    <div>
                        <flux:label>Etiqueta de Color *</flux:label>
                        <flux:select wire:model.live="etiqueta" required>
                            <option value="verde">Verde - Óptimo</option>
                            <option value="amarillo">Amarillo - En proceso</option>
                            <option value="rojo">Rojo - Crítico</option>
                            <option value="gris">Gris - Sin evaluar</option>
                            <option value="negro">Negro - Descartado</option>
                            <option value="azul">Azul - En revisión</option>
                        </flux:select>
                        @error('etiqueta') 
                            <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                    </div>

                    @php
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
                    <div class="mt-3">
                        <div class="flex items-center gap-2 p-2.5 rounded-lg bg-white/60 dark:bg-zinc-950/40 border border-slate-200/60 dark:border-slate-800/40">
                            <span class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Vista previa:</span>
                            <flux:badge :color="$etiquetaColor" size="sm">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-current mr-1 animate-pulse"></span>
                                {{ ucfirst($etiqueta) }}
                            </flux:badge>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-fuchsia-50 dark:from-purple-900/10 dark:to-fuchsia-900/10 p-4 rounded-xl border border-purple-200/60 dark:border-purple-800/50">
                    <div class="flex items-center gap-2 mb-3">
                        <h3 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">Estado de Intervención</h3>
                    </div>

                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-3">
                        Indicar si esta vivienda forma parte de un grupo de intervención activo.
                    </p>

                    <!-- Checkbox: En Intervención -->
                    <label class="flex items-start gap-3 p-3 rounded-lg bg-white/60 dark:bg-zinc-950/40 border border-purple-200/60 dark:border-purple-800/40 cursor-pointer hover:bg-white/80 dark:hover:bg-zinc-950/60 transition-colors">
                        <input 
                            type="checkbox" 
                            wire:model.live="en_intervencion"
                            class="mt-0.5 w-4 h-4 rounded border-purple-300 text-purple-600 focus:ring-purple-500 cursor-pointer">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                Marcar como vivienda en intervención
                            </p>
                            <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">
                                Se incluirá en las estadísticas de avance de intervención del dashboard.
                            </p>
                        </div>
                 
                        @if($en_intervencion)
                            <flux:badge color="purple" size="xs" class="flex-shrink-0">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-current mr-1 animate-pulse"></span>
                                Activa
                            </flux:badge>
                        @endif
                    </label>

                    <!-- Campo de Grupo (solo si está en intervención) -->
                    @if($en_intervencion)
                        <div class="mt-3 animate-fade-in">
                            <flux:label>
                                Grupo de Intervención
                                <span class="text-xs font-normal text-zinc-500">(opcional)</span>
                            </flux:label>
                            <flux:input 
                                wire:model.live.debounce.500ms="grupo_intervencion" 
                                type="text" 
                                list="grupos-sugeridos"
                                placeholder="Ej: Barrio Adentro, Gran Misión Vivienda..."
                                maxlength="100" />
                            
                            {{-- Datalist con sugerencias de grupos existentes --}}
                            <datalist id="grupos-sugeridos">
                                @foreach($gruposExistentes ?? [] as $grupo)
                                    <option value="{{ $grupo }}">
                                @endforeach
                            </datalist>

                            @error('grupo_intervencion') 
                                <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror

                            <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1.5 flex items-start gap-1">
                                <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>
                                    Puede seleccionar un grupo existente o escribir uno nuevo. 
                                    @if(count($gruposExistentes ?? []) > 0)
                                        Hay <strong>{{ count($gruposExistentes) }}</strong> grupo(s) registrado(s).
                                    @endif
                                </span>
                            </p>
                        </div>
                    @endif
                </div>

                <div class="bg-zinc-50 dark:bg-zinc-900/50 p-4 rounded-xl border border-zinc-200/60 dark:border-zinc-800/50">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <h3 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">
                                Fotografías 
                              
                                <span class="text-xs font-normal text-zinc-500">
                                    ({{ $totalImagesActual }}/{{ $maxImages }})
                                </span>
                            </h3>
                        </div>
                   
                        <flux:button 
                            type="button" 
                            wire:click="addNewImage" 
                            variant="primary" 
                            size="sm"
                            :disabled="$totalImagesActual >= $maxImages"
                        >
                            <x-slot name="icon">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </x-slot>
                            Agregar Foto
                        </flux:button>
                    </div>

                    @if($totalImagesActual > 0)
                        <div class="mb-3 flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                                <div 
                                    class="h-full transition-all duration-300 {{ $totalImagesActual >= $maxImages ? 'bg-amber-500' : 'bg-blue-500' }}"
                                    style="width: {{ ($totalImagesActual / $maxImages) * 100 }}%"
                                ></div>
                            </div>
                            <span class="text-xs font-semibold {{ $totalImagesActual >= $maxImages ? 'text-amber-600 dark:text-amber-400' : 'text-zinc-600 dark:text-zinc-400' }}">
                                {{ $totalImagesActual }}/{{ $maxImages }}
                            </span>
                        </div>
                    @endif

                    <!-- Imágenes Existentes -->
                    @if(count($existingImages) > 0)
                        <div class="mb-4">
                            <p class="text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-2">Imágenes actuales:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                                @foreach($existingImages as $index => $path)
                                    <div class="relative group">
                                        <div class="aspect-square rounded-lg border-2 border-zinc-300 dark:border-zinc-600 overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                                            @php
                                                $imageUrl = $getImageUrl($path);
                                                $exists = $imageExists($path);
                                            @endphp
                                            
                                            @if($imageUrl && $exists)
                                                <img src="{{ $imageUrl }}" 
                                                     class="w-full h-full object-cover" 
                                                     alt="Imagen existente"
                                                     title="{{ $path }}"
                                                     onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex flex-col items-center justify-center text-zinc-400 p-2\'><svg class=\'w-8 h-8 mb-1\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\'/></svg><span class=\'text-[9px] text-center\'>Error al cargar</span></div>';">
                                            @else
                                               
                                                <div class="w-full h-full flex flex-col items-center justify-center text-zinc-400 p-2">
                                                    <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                    </svg>
                                                    <span class="text-[9px] text-center">Archivo no encontrado</span>
                                                    <span class="text-[8px] font-mono mt-1 opacity-60">{{ basename($path) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" 
                                                wire:click="markImageForDeletion({{ $index }})"
                                                class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-md">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Nuevas Imágenes -->
                    @if(count($newImages) > 0)
                        <div>
                            <p class="text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-2">Nuevas imágenes:</p>
                        
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                                @foreach($newImages as $index => $image)
                                    <div class="relative group">
                                        <div class="aspect-square rounded-lg border-2 border-dashed border-blue-300 dark:border-blue-600 overflow-hidden bg-blue-50 dark:bg-blue-900/20">
                                            @if($newImagesPreview[$index] ?? null)
                                                <img src="{{ $newImagesPreview[$index] }}" class="w-full h-full object-cover" alt="Preview">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <input type="file" 
                                               wire:model="newImages.{{ $index }}" 
                                               accept="image/jpeg,image/png,image/webp"
                                               class="absolute inset-0 opacity-0 cursor-pointer">
                                        <button type="button" 
                                                wire:click="removeNewImage({{ $index }})"
                                                class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-md">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                        <div wire:loading wire:target="newImages.{{ $index }}" class="absolute inset-0 bg-black/50 flex items-center justify-center rounded-lg">
                                            <svg class="w-8 h-8 text-white animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                        </div>
                                    </div>
                                    @error("newImages.{$index}") 
                                        <span class="text-red-600 text-xs col-span-4">{{ $message }}</span> 
                                    @enderror
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(count($existingImages) === 0 && count($newImages) === 0)
                        <div class="text-center py-8 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
                            <svg class="w-12 h-12 mx-auto text-zinc-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">No hay imágenes registradas</p>
                            <p class="text-xs text-zinc-400 mt-1">Haz clic en "Agregar Foto" para subir imágenes</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- COLUMNA DERECHA: Obras -->
            <div class="lg:col-span-5 lg:sticky lg:top-4 space-y-3">
                <div class="bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <h3 class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">
                                Obras 
                                <span class="text-xs font-normal text-zinc-500">({{ count($obras) }})</span>
                            </h3>
                        </div>
                    </div>

                    <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                        @foreach($obras as $index => $obra)
                            <div class="p-3 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-semibold text-zinc-600 dark:text-zinc-400">
                                        Obra #{{ $index + 1 }}
                                        @if($obra['id'])
                                            <flux:badge color="green" size="xs">Existente</flux:badge>
                                        @else
                                            <flux:badge color="blue" size="xs">Nueva</flux:badge>
                                        @endif
                                    </span>
                                    <button type="button" 
                                            wire:click="removeObra({{ $index }})"
                                            class="text-red-500 hover:text-red-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="space-y-2">
                                    <div>
                                        <flux:label class="text-xs">Categoría</flux:label>
                                        <flux:select wire:model.live="obras.{{ $index }}.id_categoria" class="text-sm">
                                            <option value="">Seleccionar...</option>
                                            @foreach($categorias as $categoria)
                                                <option value="{{ $categoria->id }}">{{ $categoria->nombre_categoria }}</option>
                                            @endforeach
                                        </flux:select>
                                    </div>

                                    <div>
                                        <flux:label class="text-xs">Actividad</flux:label>
                                        <flux:select wire:model="obras.{{ $index }}.id_actividad" class="text-sm">
                                            <option value="">Seleccionar...</option>
                                            @if(isset($actividades[$index]))
                                                @foreach($actividades[$index] as $actividad)
                                                    <option value="{{ $actividad->id }}">{{ $actividad->nombre_actividad }}</option>
                                                @endforeach
                                            @endif
                                        </flux:select>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <flux:label class="text-xs">Estatus</flux:label>
                                            <flux:select wire:model="obras.{{ $index }}.estatus" class="text-sm">
                                                <option value="por_iniciar">Por iniciar</option>
                                                <option value="en_desarrollo">En desarrollo</option>
                                                <option value="culminado">Culminado</option>
                                                <option value="n_a">N/A</option>
                                            </flux:select>
                                        </div>
                                        <div>
                                            <flux:label class="text-xs">% Avance</flux:label>
                                            <flux:input wire:model="obras.{{ $index }}.porcentaje_avance" 
                                                       type="number" 
                                                       min="0" 
                                                       max="100" 
                                                       step="0.01"
                                                       class="text-sm" />
                                        </div>
                                    </div>

                                    <div>
                                        <flux:label class="text-xs">Observación</flux:label>
                                        <flux:textarea wire:model="obras.{{ $index }}.observacion" 
                                                      rows="2" 
                                                      class="text-sm" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <flux:button type="button" wire:click="addObra" variant="outline" size="sm" class="w-full mt-3">
                        <x-slot name="icon">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </x-slot>
                        Agregar Obra
                    </flux:button>
                </div>

                <!-- Resumen -->
                <div class="p-3 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-xs shadow-sm">
                    <h4 class="font-semibold text-zinc-600 dark:text-zinc-400 mb-2">Resumen</h4>
                    <div class="space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Imágenes actuales:</span>
                            <span class="font-medium">{{ count($existingImages) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Nuevas imágenes:</span>
                            <span class="font-medium">{{ count($newImages) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Total:</span>
                            
                            <span class="font-medium {{ $totalImagesActual >= $maxImages ? 'text-amber-600 dark:text-amber-400' : '' }}">
                                {{ $totalImagesActual }}/{{ $maxImages }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Obras:</span>
                            <span class="font-medium">{{ count($obras) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Avance actual:</span>
                            <span class="font-medium">{{ number_format($vivienda->avance_total, 2) }}%</span>
                        </div>
                        {{-- ⭐ NUEVO: Indicador de observación en el resumen --}}
                        <div class="flex justify-between items-center">
                            <span class="text-zinc-500">Observación:</span>
                            @if(!empty(trim($observacion ?? '')))
                                <flux:badge color="blue" size="xs">
                                    <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Registrada
                                </flux:badge>
                            @else
                                <span class="text-zinc-400 italic">Sin registrar</span>
                            @endif
                        </div>
                        
                        <div class="flex justify-between items-center pt-1.5 border-t border-zinc-200 dark:border-zinc-800">
                            <span class="text-zinc-500">Intervención:</span>
                            @if($en_intervencion)
                                <flux:badge color="purple" size="xs">
                                    {{ $grupo_intervencion ? \Illuminate\Support\Str::limit($grupo_intervencion, 15) : 'Sin grupo' }}
                                </flux:badge>
                            @else
                                <span class="text-zinc-400 italic">No activa</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-800">
            <flux:button type="button" variant="ghost" wire:navigate href="{{ route('viviendas.show', ['vivienda' => $vivienda->id]) }}">
                Cancelar
            </flux:button>
            <flux:button type="submit" variant="primary" class="px-6">
                <x-slot name="icon">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </x-slot>
                Actualizar Vivienda
            </flux:button>
        </div>
    </form>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.25s ease-out;
    }
</style>
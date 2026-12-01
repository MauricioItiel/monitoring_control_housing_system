<div>
    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- BOTÓN PARA ABRIR EL SELECTOR                           --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    <flux:button variant="primary" wire:click="openModal" size="sm">
        <x-slot name="icon">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
            </svg>
        </x-slot>
        Imprimir Etiquetas QR
    </flux:button>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- FORMULARIO TEMPORAL PARA POST (Se llena con JS)        --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    <form id="qr-pdf-form" action="{{ route('qr.generate') }}" method="POST" class="hidden">
        @csrf
        {{-- Los inputs se agregan dinámicamente con JavaScript --}}
    </form>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- MODAL DE SELECCIÓN                                     --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeModal"></div>

            {{-- Contenido del Modal --}}
            <div class="relative bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col border border-zinc-200 dark:border-zinc-700 z-10">
                
                {{-- Header --}}
                <div class="flex items-center justify-between p-5 border-b border-zinc-200 dark:border-zinc-800">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">Seleccionar Viviendas para Etiquetas QR</h2>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                            Selecciona las viviendas · 4 etiquetas por página · Formato horizontal
                        </p>
                    </div>
                    <button wire:click="closeModal" class="p-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                        <svg class="w-5 h-5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Buscador y Acciones --}}
                <div class="p-4 border-b border-zinc-200 dark:border-zinc-800 space-y-3">
                    <flux:input 
                        wire:model.live.debounce.300ms="search" 
                        type="text" 
                        placeholder="Buscar por código, sector o propietario..." 
                        icon="magnifying-glass"
                    />
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" 
                                   wire:click="toggleSelectAll" 
                                   @if($this->isCurrentPageFullySelected()) checked @endif
                                   class="w-4 h-4 rounded border-zinc-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                            <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400 cursor-pointer">
                                Seleccionar todos en esta página
                            </span>
                        </label>
                        <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">
                            {{ count($selectedViviendas) }} seleccionada(s) en total
                        </span>
                    </div>
                </div>

                {{-- Lista de Viviendas --}}
                <div class="flex-1 overflow-y-auto p-4">
                    @if($viviendas->isEmpty())
                        <div class="text-center py-12 text-zinc-400">
                            <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <p class="text-sm">No se encontraron viviendas</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($viviendas as $vivienda)
                                @php
                                    // Aseguramos comparación estricta de strings
                                    $isSelected = in_array((string) $vivienda->id, $selectedViviendas, true);
                                    $etiquetaColor = match($vivienda->etiqueta) {
                                        'verde' => 'bg-emerald-500', 'amarillo' => 'bg-amber-500', 'rojo' => 'bg-red-500',
                                        'azul' => 'bg-blue-500', 'gris' => 'bg-zinc-500', 'negro' => 'bg-zinc-800', default => 'bg-zinc-500'
                                    };
                                @endphp
                                
                                {{-- ⭐ CORRECCIÓN CLAVE: wire:key fuerza a Livewire a renderizar un nodo nuevo y limpio --}}
                                <label class="flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition-colors
                                    {{ $isSelected 
                                        ? 'bg-blue-50 dark:bg-blue-900/20 border-blue-300 dark:border-blue-700' 
                                        : 'bg-white dark:bg-zinc-800/50 border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800' }}"
                                    wire:key="vivienda-item-{{ $vivienda->id }}">
                                    
                                    <input type="checkbox" 
                                           wire:click="toggleVivienda('{{ $vivienda->id }}')"
                                           @if($isSelected) checked @endif
                                           class="w-4 h-4 rounded border-zinc-300 text-blue-600 focus:ring-blue-500 flex-shrink-0 cursor-pointer">
                                           
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full {{ $etiquetaColor }} flex-shrink-0"></span>
                                            <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-100 truncate">
                                                {{ $vivienda->codigo_vivienda }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-zinc-500 dark:text-zinc-400 truncate mt-0.5">
                                            {{ $vivienda->propietario }} · {{ $vivienda->sector }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        {{-- Paginación --}}
                        <div class="mt-4">
                            {{ $viviendas->links() }}
                        </div>
                    @endif
                </div>

                {{-- Footer: Botones de Acción --}}
                <div class="flex items-center justify-between p-5 border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 rounded-b-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        @php
                            $paginasNecesarias = ceil(count($selectedViviendas) / 4);
                        @endphp
                        @if(count($selectedViviendas) > 0)
                            Se generarán <strong>{{ $paginasNecesarias }}</strong> página(s) con <strong>{{ count($selectedViviendas) }}</strong> etiqueta(s)
                        @else
                            Selecciona al menos 1 vivienda
                        @endif
                    </p>
                    <div class="flex gap-2">
                        <flux:button variant="ghost" wire:click="closeModal">Cancelar</flux:button>
                        <flux:button 
                            variant="primary" 
                            wire:click="generatePdf" 
                            :disabled="empty($selectedViviendas)"
                            wire:loading.attr="disabled">
                            <x-slot name="icon">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                </svg>
                            </x-slot>
                            <span wire:loading.remove wire:target="generatePdf">
                                Generar PDF ({{ count($selectedViviendas) }})
                            </span>
                            <span wire:loading wire:target="generatePdf" class="flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                Generando...
                            </span>
                        </flux:button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- SCRIPT: Manejar el envío del formulario POST                   --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
@script
<script>
    $wire.on('submit-qr-form', (data) => {
        const ids = data.ids || data;
        
        const form = document.getElementById('qr-pdf-form');
        if (!form) {
            console.error('[QR Labels] ❌ Formulario con id "qr-pdf-form" no encontrado en el DOM');
            return;
        }
        
        form.innerHTML = '@csrf';
        
        if (Array.isArray(ids)) {
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'vivienda_ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            setTimeout(() => {
                form.submit();
            }, 100);
        } else {
            console.error('[QR Labels] ❌ Los IDs no son un array válido:', ids);
        }
    });
</script>
@endscript
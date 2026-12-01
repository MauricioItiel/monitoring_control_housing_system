<?php

namespace App\Livewire\Viviendas;

use App\Models\FichaTecnicaVivienda;
use App\Models\TablaObra;
use App\Models\Vivienda;
use App\Services\QrService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Detail extends Component
{
    // ═══════════════════════════════════════════════════════════════
    // MODELO DE VIVIENDA
    // ═══════════════════════════════════════════════════════════════
    public Vivienda $vivienda;

    // ═══════════════════════════════════════════════════════════════
    // ESTADO DE LA VISTA
    // ═══════════════════════════════════════════════════════════════
    public bool $showQrModal = false;
    public int $selectedImageIndex = 0;
    public bool $showLightbox = false;
    public bool $generandoFicha = false;

    // ═══════════════════════════════════════════════════════════════
    // DATOS REACTIVOS DE FICHAS TÉCNICAS Y QR
    // ⭐ Se actualizan automáticamente al generar una nueva ficha
    // ═══════════════════════════════════════════════════════════════
    public int $totalFichas = 0;
    public ?FichaTecnicaVivienda $ultimaFicha = null;
    
    // ⭐ NUEVA ARQUITECTURA: URL pública DINÁMICA y PERMANENTE
    // Apunta a la vivienda misma (no a fichas), SIEMPRE existe
    public string $urlPublica = '';
    public string $qrImage = '';

    // ═══════════════════════════════════════════════════════════════
    // ⭐ DATOS DE INTERVENCIÓN (reactivos)
    // ═══════════════════════════════════════════════════════════════
    public array $estadisticasIntervencion = [];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Cargar datos y verificar permisos
    // ═══════════════════════════════════════════════════════════════
    public function mount(Vivienda $vivienda)
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Solo roles autorizados pueden ver el detalle
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            abort(403, 'No tienes permiso para ver esta vivienda.');
        }

        $this->vivienda = $vivienda->load([
            'obras.categoria',
            'obras.actividad',
            'obras.usuario',
            'usuario',
        ]);

        // ⭐ Cargar datos iniciales de fichas técnicas y QR
        $this->cargarDatosFichas();

        // ⭐ Cargar estadísticas de intervención
        $this->estadisticasIntervencion = $this->calcularEstadisticasIntervencion();
    }

    // ═══════════════════════════════════════════════════════════════
    // MÉTODO AUXILIAR: Cargar datos de fichas técnicas y QR
    // ⭐ Se llama en mount y después de generar una nueva ficha
    //
    // NUEVA ARQUITECTURA:
    // - El QR apunta a la VIVIENDA misma (dinámico, permanente)
    // - Las fichas técnicas son snapshots históricos opcionales
    // - El QR siempre se genera porque la vivienda siempre tiene qr_token
    // ═══════════════════════════════════════════════════════════════
    private function cargarDatosFichas(): void
    {
        $qrService = app(QrService::class);

        // Contar fichas técnicas de esta vivienda (histórico)
        $this->totalFichas = FichaTecnicaVivienda::deVivienda($this->vivienda->id)->count();

        // Obtener última ficha técnica generada (opcional, para descarga de PDF histórico)
        $this->ultimaFicha = FichaTecnicaVivienda::deVivienda($this->vivienda->id)
            ->recientes()
            ->first();

        // ⭐ NUEVA ARQUITECTURA: URL pública SIEMPRE apunta a la vivienda (dinámica)
        // No depende de si hay fichas técnicas o no
        $this->urlPublica = $this->vivienda->urlPublica();

        // ⭐ NUEVA ARQUITECTURA: El QR SIEMPRE se genera (permanente)
        // Apunta a la vista pública dinámica de la vivienda
        try {
            $this->qrImage = $qrService->generateDataUri($this->urlPublica);
        } catch (\Exception $e) {
            Log::warning('Error generando QR de vivienda: ' . $e->getMessage());
            $this->qrImage = '';
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // ⭐ Calcular estadísticas de intervención
    // ═══════════════════════════════════════════════════════════════
    private function calcularEstadisticasIntervencion(): array
    {
        $data = [
            'en_intervencion' => (bool) $this->vivienda->en_intervencion,
            'grupo_intervencion' => $this->vivienda->grupo_intervencion,
            'promedio_grupo' => null,
            'total_viviendas_grupo' => 0,
            'diferencia_con_grupo' => null,
        ];

        // Si no está en intervención o no tiene grupo, retornar datos básicos
        if (!$this->vivienda->en_intervencion || empty($this->vivienda->grupo_intervencion)) {
            return $data;
        }

        // Calcular promedio del grupo de intervención
        $grupoStats = Vivienda::where('en_intervencion', true)
            ->where('grupo_intervencion', $this->vivienda->grupo_intervencion)
            ->select(
                DB::raw('ROUND(AVG(avance_total), 2) as promedio'),
                DB::raw('COUNT(*) as total')
            )
            ->first();

        if ($grupoStats) {
            $data['promedio_grupo'] = (float) $grupoStats->promedio;
            $data['total_viviendas_grupo'] = (int) $grupoStats->total;
            
            // Calcular diferencia entre el avance de esta vivienda y el promedio del grupo
            $data['diferencia_con_grupo'] = round(
                ($this->vivienda->avance_total ?? 0) - $data['promedio_grupo'], 
                2
            );
        }

        return $data;
    }

    // ═══════════════════════════════════════════════════════════════
    // NAVEGACIÓN DE IMÁGENES (LIGHTBOX)
    // ═══════════════════════════════════════════════════════════════
    public function openLightbox(int $index)
    {
        $this->selectedImageIndex = $index;
        $this->showLightbox = true;
    }

    public function closeLightbox()
    {
        $this->showLightbox = false;
    }

    public function nextImage()
    {
        $total = count($this->vivienda->images_path ?? []);
        
        if ($total > 0) {
            $this->selectedImageIndex = ($this->selectedImageIndex + 1) % $total;
        }
    }

    public function previousImage()
    {
        $total = count($this->vivienda->images_path ?? []);
        
        if ($total > 0) {
            $this->selectedImageIndex = ($this->selectedImageIndex - 1 + $total) % $total;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // MODAL QR
    // ═══════════════════════════════════════════════════════════════
    public function toggleQrModal()
    {
        $this->showQrModal = !$this->showQrModal;
    }

    // ═══════════════════════════════════════════════════════════════
    // ELIMINAR VIVIENDA
    // ═══════════════════════════════════════════════════════════════
    public function deleteVivienda()
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Solo Super Admin puede eliminar viviendas
        if (!$user->hasRole('Super Admin')) {
            session()->flash('error', 'No tienes permiso para eliminar esta vivienda.');
            return;
        }

        try {
            $codigo = $this->vivienda->codigo_vivienda;
            $this->vivienda->delete();

            session()->flash('success', "Vivienda {$codigo} eliminada correctamente.");

            return redirect()->route('viviendas.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la vivienda: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // DESCARGAR PDF HISTÓRICO (snapshot de un momento específico)
    // ═══════════════════════════════════════════════════════════════
    public function downloadPdf()
    {
        $user = Auth::user();

        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            session()->flash('error', 'No tienes permiso para descargar el PDF.');
            return;
        }

        // Redirigir a la última ficha si existe (snapshot histórico)
        $ultimaFicha = FichaTecnicaVivienda::deVivienda($this->vivienda->id)
            ->recientes()
            ->first();

        if ($ultimaFicha) {
            return redirect()->route('fichas-tecnicas.download', $ultimaFicha->id);
        }

        session()->flash('error', 'No hay fichas técnicas históricas para descargar. El QR de la vivienda muestra los datos en vivo.');
    }

    // ═══════════════════════════════════════════════════════════════
    // GENERAR FICHA TÉCNICA (snapshot histórico opcional)
    // ⭐ Ya no es obligatorio para el QR, sirve para auditoría/entregas
    // ═══════════════════════════════════════════════════════════════
    public function generateFichaTecnica()
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Solo roles con permisos de escritura pueden generar fichas
        // Usuario Vista NO puede generar, solo descargar
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            session()->flash('error', 'No tienes permiso para generar fichas técnicas.');
            return;
        }

        $this->generandoFicha = true;

        try {
            $ficha = FichaTecnicaVivienda::generarDesdeVivienda($this->vivienda, $user);

            // ⭐ Recargar datos de fichas para que la vista se actualice reactivamente
            $this->cargarDatosFichas();

            session()->flash('success', "Ficha histórica {$ficha->codigo_ficha} generada correctamente. Puedes descargarla desde el botón 'Descargar PDF'.");

            Log::info('Ficha técnica histórica generada desde detalle', [
                'ficha_id' => $ficha->id,
                'codigo' => $ficha->codigo_ficha,
                'vivienda_id' => $this->vivienda->id,
                'user_id' => $user->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Error generando ficha técnica', [
                'vivienda_id' => $this->vivienda->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            session()->flash('error', 'Error al generar la ficha técnica: ' . $e->getMessage());
        } finally {
            $this->generandoFicha = false;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // ⭐ ACTUALIZAR AVANCE DE OBRA
    // Lógica automática de estatus según el porcentaje:
    //   - 0%        → por_iniciar
    //   - 1-99%     → en_desarrollo
    //   - 100%      → culminado
    //   - n_a       → no modificable
    //
    // NOTA: No es necesario regenerar el QR porque apunta a la vivienda
    // y muestra datos en tiempo real
    // ═══════════════════════════════════════════════════════════════
    public function updateAvanceObra(int $obraId, $porcentaje): void
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            session()->flash('error', 'No tienes permiso para modificar obras.');
            return;
        }

        // ⭐ Validar y normalizar el porcentaje (0 a 100)
        $porcentaje = (float) $porcentaje;
        $porcentaje = max(0, min(100, $porcentaje));

        // Buscar la obra verificando que pertenece a esta vivienda
        $obra = TablaObra::where('id', $obraId)
            ->where('id_vivienda', $this->vivienda->id)
            ->first();

        if (!$obra) {
            session()->flash('error', 'Obra no encontrada.');
            return;
        }

        // ⭐ Si la obra está marcada como N/A, no se puede modificar el avance
        if ($obra->estatus === 'n_a') {
            session()->flash('warning', 'No se puede modificar el avance de una obra marcada como N/A.');
            return;
        }

        // ⭐ LÓGICA AUTOMÁTICA DE ESTATUS
        $nuevoEstatus = match(true) {
            $porcentaje <= 0 => 'por_iniciar',
            $porcentaje >= 100 => 'culminado',
            default => 'en_desarrollo',
        };

        try {
            // Actualizar la obra
            $obra->update([
                'porcentaje_avance' => $porcentaje,
                'estatus' => $nuevoEstatus,
            ]);

            // ⭐ Recalcular avance total de la vivienda
            $this->vivienda->recalcularAvanceTotal();

            // ⭐ Recargar vivienda con relaciones frescas para actualizar la vista
            $this->vivienda->refresh();
            $this->vivienda->load([
                'obras.categoria',
                'obras.actividad',
                'obras.usuario',
                'usuario',
            ]);

            // ⭐ Recalcular estadísticas de intervención
            // porque el avance de la vivienda cambió y afecta la comparativa
            $this->estadisticasIntervencion = $this->calcularEstadisticasIntervencion();

            session()->flash('success', "Avance actualizado a {$porcentaje}% ({$nuevoEstatus}).");

            Log::info('Avance de obra actualizado', [
                'obra_id' => $obraId,
                'vivienda_id' => $this->vivienda->id,
                'nuevo_avance' => $porcentaje,
                'nuevo_estatus' => $nuevoEstatus,
                'user_id' => $user->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Error actualizando avance de obra', [
                'obra_id' => $obraId,
                'vivienda_id' => $this->vivienda->id,
                'error' => $e->getMessage(),
            ]);
            session()->flash('error', 'Error al actualizar el avance: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ⭐ Los datos de fichas son propiedades reactivas
    // ⭐ El campo `observacion` está disponible vía $this->vivienda->observacion
    //   (se carga automáticamente con el modelo, no requiere propiedad adicional)
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $images = $this->vivienda->images_path ?? [];
        $obras = $this->vivienda->obras->sortBy('orden');

        // Agrupar obras por categoría
        $obrasPorCategoria = $obras->groupBy('id_categoria');

        return view('livewire.viviendas.detail', [
            'images' => $images,
            'obras' => $obras,
            'obrasPorCategoria' => $obrasPorCategoria,
        ]);
    }
}
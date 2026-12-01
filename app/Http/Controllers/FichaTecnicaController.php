<?php

namespace App\Http\Controllers;

use App\Models\FichaTecnicaVivienda;
use App\Models\Vivienda;
use App\Services\FichaTecnicaPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FichaTecnicaController extends Controller
{
    public function __construct(
        protected FichaTecnicaPdfService $pdfService
    ) {
    }

    // ═══════════════════════════════════════════════════════════════
    // GENERAR NUEVA FICHA TÉCNICA
    // ⭐ Ahora es OPCIONAL: sirve para generar snapshots históricos
    // El QR de la vivienda NO depende de esto
    // ═══════════════════════════════════════════════════════════════
    public function generate(Vivienda $vivienda)
    {
        $user = Auth::user();

        // ⭐ Validación por roles: Solo roles con permisos de escritura
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            return back()->with('error', 'No tienes permiso para generar fichas técnicas.');
        }

        try {
            $ficha = FichaTecnicaVivienda::generarDesdeVivienda($vivienda, $user);

            Log::info('Ficha técnica generada desde controlador', [
                'ficha_id' => $ficha->id,
                'codigo' => $ficha->codigo_ficha,
                'vivienda_id' => $vivienda->id,
                'user_id' => $user->id,
            ]);

            return $this->pdfService->download($ficha);
        } catch (\Exception $e) {
            Log::error('Error generando ficha técnica', [
                'vivienda_id' => $vivienda->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Error al generar la ficha técnica: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // DESCARGAR FICHA TÉCNICA EXISTENTE
    // ═══════════════════════════════════════════════════════════════
    public function download(FichaTecnicaVivienda $ficha)
    {
        $user = Auth::user();

        // ⭐ Validación por roles: Todos los roles de vivienda pueden descargar
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            return back()->with('error', 'No tienes permiso para descargar fichas técnicas.');
        }

        try {
            return $this->pdfService->download($ficha);
        } catch (\Exception $e) {
            Log::error('Error descargando ficha técnica', [
                'ficha_id' => $ficha->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Error al descargar la ficha: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // VER FICHA TÉCNICA PÚBLICA (DESDE QR DE LA FICHA)
    // Muestra el snapshot CONGELADO de un momento específico
    // ═══════════════════════════════════════════════════════════════
    public function showPublic(string $qrToken)
    {
        $ficha = FichaTecnicaVivienda::with('vivienda')
            ->where('qr_token', $qrToken)
            ->firstOrFail();

        // Validar integridad del hash (snapshot no alterado)
        if (!$ficha->esValida()) {
            abort(410, 'Esta ficha técnica no es válida o ha sido alterada.');
        }

        // ⭐ NUEVO: Obtener datos de intervención del snapshot
        $datosVivienda = $ficha->datos_snapshot['vivienda'] ?? [];
        $intervencionData = [
            'en_intervencion' => $datosVivienda['en_intervencion'] ?? false,
            'grupo_intervencion' => $datosVivienda['grupo_intervencion'] ?? null,
        ];

        return view('public.ficha-tecnica-validacion', compact('ficha', 'intervencionData'));
    }

    // ═══════════════════════════════════════════════════════════════
    // ⭐ VER VIVIENDA PÚBLICA (DESDE QR PERMANENTE DE LA VIVIENDA)
    //
    // Este es el endpoint PRINCIPAL del QR físico pegado en la vivienda
    // Muestra datos DINÁMICOS en tiempo real (avance actual, obras actuales)
    // El QR NUNCA cambia porque usa el qr_token de la vivienda
    // ═══════════════════════════════════════════════════════════════
    public function showViviendaPublic(string $qrToken)
    {
        try {
            // Buscar vivienda por qr_token, incluyendo soft-deletes por si acaso
            $vivienda = Vivienda::where('qr_token', $qrToken)
                ->with([
                    'obras.categoria',
                    'obras.actividad',
                    'usuario',
                ])
                ->firstOrFail();

            // Si la vivienda fue soft-deleted, no mostrarla
            if ($vivienda->trashed()) {
                abort(404, 'Esta vivienda ya no se encuentra registrada en el sistema.');
            }

            // Obtener última ficha técnica histórica (si existe)
            // Solo para mostrar opción de descarga opcional
            $ultimaFicha = FichaTecnicaVivienda::deVivienda($vivienda->id)
                ->recientes()
                ->first();

            // Calcular estadísticas de obras en vivo
            $obras = $vivienda->obras;
            $totalObras = $obras->count();
            $obrasCulminadas = $obras->where('estatus', 'culminado')->count();
            $obrasEnDesarrollo = $obras->where('estatus', 'en_desarrollo')->count();
            $obrasPorIniciar = $obras->where('estatus', 'por_iniciar')->count();

            // Calcular avance actual (recién calculado, no depende de snapshot)
            $avanceActual = $vivienda->avance_total ?? 0;

            // ⭐ NUEVO: Calcular estadísticas de intervención
            $intervencionData = $this->calcularEstadisticasIntervencion($vivienda);

            Log::info('Vivienda pública consultada vía QR', [
                'vivienda_id' => $vivienda->id,
                'codigo_vivienda' => $vivienda->codigo_vivienda,
                'en_intervencion' => $vivienda->en_intervencion,
                'grupo_intervencion' => $vivienda->grupo_intervencion,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return view('public.vivienda-detalle', [
                'vivienda' => $vivienda,
                'ultimaFicha' => $ultimaFicha,
                'stats' => [
                    'totalObras' => $totalObras,
                    'obrasCulminadas' => $obrasCulminadas,
                    'obrasEnDesarrollo' => $obrasEnDesarrollo,
                    'obrasPorIniciar' => $obrasPorIniciar,
                    'avanceActual' => $avanceActual,
                ],
                'intervencion' => $intervencionData, // ⭐ NUEVO
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('QR de vivienda no encontrado', [
                'qr_token' => $qrToken,
                'ip' => request()->ip(),
            ]);
            abort(404, 'El código QR escaneado no corresponde a ninguna vivienda registrada.');
        } catch (\Exception $e) {
            Log::error('Error mostrando vivienda pública', [
                'qr_token' => $qrToken,
                'error' => $e->getMessage(),
            ]);
            abort(500, 'Error al cargar la información de la vivienda.');
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // ⭐ NUEVO: Calcular estadísticas de intervención para vista pública
    // ═══════════════════════════════════════════════════════════════
    private function calcularEstadisticasIntervencion(Vivienda $vivienda): array
    {
        $data = [
            'en_intervencion' => (bool) $vivienda->en_intervencion,
            'grupo_intervencion' => $vivienda->grupo_intervencion,
            'promedio_grupo' => null,
            'total_viviendas_grupo' => 0,
            'diferencia_con_grupo' => null,
        ];

        // Si no está en intervención o no tiene grupo, retornar datos básicos
        if (!$vivienda->en_intervencion || empty($vivienda->grupo_intervencion)) {
            return $data;
        }

        // Calcular promedio del grupo de intervención
        $grupoStats = Vivienda::where('en_intervencion', true)
            ->where('grupo_intervencion', $vivienda->grupo_intervencion)
            ->select(
                DB::raw('ROUND(AVG(avance_total), 2) as promedio'),
                DB::raw('COUNT(*) as total')
            )
            ->first();

        if ($grupoStats) {
            $data['promedio_grupo'] = (float) $grupoStats->promedio;
            $data['total_viviendas_grupo'] = (int) $grupoStats->total;
            
            // Calcular diferencia entre el avance de esta vivienda y el promedio del grupo
            $data['diferencia_con_grupo'] = round($vivienda->avance_total - $data['promedio_grupo'], 2);
        }

        return $data;
    }

    // ═══════════════════════════════════════════════════════════════
    // LISTAR FICHAS TÉCNICAS DE UNA VIVIENDA (Opcional)
    // ═══════════════════════════════════════════════════════════════
    public function index(Vivienda $vivienda)
    {
        $user = Auth::user();

        // ⭐ Validación por roles: Todos los roles pueden ver el historial
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            abort(403, 'No tienes permiso para ver el historial de fichas técnicas.');
        }

        $fichas = FichaTecnicaVivienda::deVivienda($vivienda->id)
            ->recientes()
            ->paginate(10);

        return view('fichas-tecnicas.index', compact('vivienda', 'fichas'));
    }
}
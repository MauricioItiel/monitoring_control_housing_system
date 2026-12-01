<?php

namespace App\Livewire;

use App\Models\FichaTecnicaVivienda;
use App\Models\TablaObra;
use App\Models\Vivienda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // ⭐ NUEVO: Necesario para las consultas agrupadas
use Livewire\Component;

class Dashboard extends Component
{
    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificar autenticación
    // ═══════════════════════════════════════════════════════════════
    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER: Calcular estadísticas y renderizar vista
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $user = Auth::user();

        // ═══════════════════════════════════════════════════════════════
        // ESTADÍSTICAS GENERALES DE VIVIENDAS
        // ═══════════════════════════════════════════════════════════════
        $totalViviendas = Vivienda::count();

        // Clasificación por avance total
        $viviendasPorIniciar = Vivienda::where('avance_total', 0)->count();
        $viviendasEnDesarrollo = Vivienda::whereBetween('avance_total', [0.01, 99.99])->count();
        $viviendasCulminadas = Vivienda::where('avance_total', '>=', 100)->count();

        // Clasificación por etiqueta
        $viviendasPorEtiqueta = [
            'verde' => Vivienda::where('etiqueta', 'verde')->count(),
            'amarillo' => Vivienda::where('etiqueta', 'amarillo')->count(),
            'rojo' => Vivienda::where('etiqueta', 'rojo')->count(),
            'azul' => Vivienda::where('etiqueta', 'azul')->count(),
            'gris' => Vivienda::where('etiqueta', 'gris')->count(),
            'negro' => Vivienda::where('etiqueta', 'negro')->count(),
        ];

        // Avance promedio general del sistema
        $avancePromedio = Vivienda::avg('avance_total') ?? 0;

        // ═══════════════════════════════════════════════════════════════
        // ⭐ NUEVO: ESTADÍSTICAS DE INTERVENCIÓN
        // ═══════════════════════════════════════════════════════════════
        // Total de viviendas actualmente en intervención
        $totalEnIntervencion = Vivienda::where('en_intervencion', true)->count();

        // Avance promedio SOLO de las viviendas en intervención
        $avancePromedioIntervencion = Vivienda::where('en_intervencion', true)->avg('avance_total') ?? 0;

        // Avance promedio agrupado por 'grupo_intervencion'
        // Usamos DB::raw para hacer el AVG y COUNT directamente en la base de datos (mucho más eficiente)
        $avancePorGrupo = Vivienda::select(
                'grupo_intervencion', 
                DB::raw('ROUND(AVG(avance_total), 2) as promedio_avance'), 
                DB::raw('COUNT(*) as total_viviendas')
            )
            ->where('en_intervencion', true)
            ->whereNotNull('grupo_intervencion')
            ->where('grupo_intervencion', '!=', '')
            ->groupBy('grupo_intervencion')
            ->orderBy('promedio_avance', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'grupo' => $item->grupo_intervencion,
                    'promedio' => (float) $item->promedio_avance,
                    'total' => (int) $item->total_viviendas,
                ];
            });

        // ═══════════════════════════════════════════════════════════════
        // ESTADÍSTICAS DE OBRAS
        // ═══════════════════════════════════════════════════════════════
        $totalObras = TablaObra::count();
        $obrasCulminadas = TablaObra::where('estatus', 'culminado')->count();
        $obrasEnDesarrollo = TablaObra::where('estatus', 'en_desarrollo')->count();
        $obrasPorIniciar = TablaObra::where('estatus', 'por_iniciar')->count();

        // ═══════════════════════════════════════════════════════════════
        // ESTADÍSTICAS DE FICHAS TÉCNICAS
        // ═══════════════════════════════════════════════════════════════
        $totalFichas = FichaTecnicaVivienda::count();

        // Fichas válidas vs alteradas
        $todasFichas = FichaTecnicaVivienda::all();
        $fichasValidas = $todasFichas->filter(fn($f) => $f->esValida())->count();
        $fichasAlteradas = $todasFichas->count() - $fichasValidas;

        // Viviendas con al menos una ficha técnica
        $viviendasConFicha = FichaTecnicaVivienda::distinct('id_vivienda')->count('id_vivienda');
        $viviendasSinFicha = max(0, $totalViviendas - $viviendasConFicha);

        // ═══════════════════════════════════════════════════════════════
        // ÚLTIMAS FICHAS TÉCNICAS (actividad reciente)
        // ═══════════════════════════════════════════════════════════════
        $ultimasFichas = FichaTecnicaVivienda::with(['vivienda', 'user'])
            ->recientes()
            ->take(5)
            ->get();

        // ═══════════════════════════════════════════════════════════════
        // VIVIENDAS RECIENTES
        // ═══════════════════════════════════════════════════════════════
        $viviendasRecientes = Vivienda::with('usuario')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'user' => $user,
            
            // Viviendas Generales
            'totalViviendas' => $totalViviendas,
            'viviendasPorIniciar' => $viviendasPorIniciar,
            'viviendasEnDesarrollo' => $viviendasEnDesarrollo,
            'viviendasCulminadas' => $viviendasCulminadas,
            'viviendasPorEtiqueta' => $viviendasPorEtiqueta,
            'avancePromedio' => $avancePromedio,
            
            // ⭐ NUEVO: Intervención
            'totalEnIntervencion' => $totalEnIntervencion,
            'avancePromedioIntervencion' => $avancePromedioIntervencion,
            'avancePorGrupo' => $avancePorGrupo,
            
            // Obras
            'totalObras' => $totalObras,
            'obrasCulminadas' => $obrasCulminadas,
            'obrasEnDesarrollo' => $obrasEnDesarrollo,
            'obrasPorIniciar' => $obrasPorIniciar,
            
            // Fichas
            'totalFichas' => $totalFichas,
            'fichasValidas' => $fichasValidas,
            'fichasAlteradas' => $fichasAlteradas,
            'viviendasConFicha' => $viviendasConFicha,
            'viviendasSinFicha' => $viviendasSinFicha,
            
            // Actividad reciente
            'ultimasFichas' => $ultimasFichas,
            'viviendasRecientes' => $viviendasRecientes,
        ]);
    }
}
<?php

namespace App\Livewire\Viviendas;

use App\Models\Vivienda;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // ═══════════════════════════════════════════════════════════════
    // FILTROS Y BÚSQUEDA
    // ═══════════════════════════════════════════════════════════════
    public string $search = '';
    public string $filterEtiqueta = '';
    public string $filterAvanceMin = '';
    public string $filterAvanceMax = '';
    
    // ⭐ NUEVOS FILTROS DE INTERVENCIÓN
    public string $filterIntervencion = ''; // '', 'si', 'no'
    public string $filterGrupoIntervencion = '';
    
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    // ═══════════════════════════════════════════════════════════════
    // ESTADÍSTICAS
    // ═══════════════════════════════════════════════════════════════
    public int $totalViviendas = 0;
    public float $promedioAvance = 0;
    public array $conteoEtiquetas = [];
    
    // ⭐ NUEVAS ESTADÍSTICAS DE INTERVENCIÓN
    public int $totalEnIntervencion = 0;
    public array $gruposDisponibles = [];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificación de permisos
    // ═══════════════════════════════════════════════════════════════
    public function mount()
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Solo roles autorizados pueden ver el listado
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            abort(403, 'No tienes permiso para ver el listado de viviendas.');
        }

        $this->loadEstadisticas();
    }

    // ═══════════════════════════════════════════════════════════════
    // LISTENERS: Resetear página al cambiar filtros
    // ═══════════════════════════════════════════════════════════════
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterEtiqueta()
    {
        $this->resetPage();
    }

    public function updatingFilterAvanceMin()
    {
        $this->resetPage();
    }

    public function updatingFilterAvanceMax()
    {
        $this->resetPage();
    }

    // ⭐ NUEVOS LISTENERS PARA FILTROS DE INTERVENCIÓN
    public function updatingFilterIntervencion()
    {
        $this->resetPage();
    }

    public function updatingFilterGrupoIntervencion()
    {
        $this->resetPage();
    }

    // ═══════════════════════════════════════════════════════════════
    // ORDENAMIENTO
    // ═══════════════════════════════════════════════════════════════
    public function sort(string $field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // LIMPIAR FILTROS
    // ═══════════════════════════════════════════════════════════════
    public function clearFilters()
    {
        $this->reset([
            'search', 
            'filterEtiqueta', 
            'filterAvanceMin', 
            'filterAvanceMax',
            'filterIntervencion',        // ⭐ NUEVO
            'filterGrupoIntervencion'    // ⭐ NUEVO
        ]);
        $this->resetPage();
    }

    // ═══════════════════════════════════════════════════════════════
    // CARGAR ESTADÍSTICAS
    // ═══════════════════════════════════════════════════════════════
    public function loadEstadisticas()
    {
        $this->totalViviendas = Vivienda::count();
        $this->promedioAvance = Vivienda::avg('avance_total') ?? 0;

        $this->conteoEtiquetas = Vivienda::selectRaw('etiqueta, COUNT(*) as total')
            ->groupBy('etiqueta')
            ->pluck('total', 'etiqueta')
            ->toArray();
        
        // ⭐ NUEVAS ESTADÍSTICAS DE INTERVENCIÓN
        $this->totalEnIntervencion = Vivienda::where('en_intervencion', true)->count();
        
        // Obtener grupos disponibles para el filtro
        $this->gruposDisponibles = Vivienda::whereNotNull('grupo_intervencion')
            ->where('grupo_intervencion', '!=', '')
            ->distinct()
            ->pluck('grupo_intervencion')
            ->sort()
            ->values()
            ->toArray();
    }

    // ═══════════════════════════════════════════════════════════════
    // ELIMINAR VIVIENDA (Soft Delete)
    // ═══════════════════════════════════════════════════════════════
    public function deleteVivienda(string $id)
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Solo Super Admin puede eliminar viviendas
        if (!$user->hasRole('Super Admin')) {
            session()->flash('error', 'No tienes permiso para eliminar viviendas.');
            return;
        }

        $vivienda = Vivienda::findOrFail($id);

        try {
            $vivienda->delete();

            session()->flash('success', "Vivienda {$vivienda->codigo_vivienda} eliminada correctamente.");

            $this->loadEstadisticas();
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la vivienda: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $query = Vivienda::query()
            ->withCount('obras')
            ->with('usuario');

        // Búsqueda
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('codigo_vivienda', 'ilike', "%{$this->search}%")
                  ->orWhere('sector', 'ilike', "%{$this->search}%")
                  ->orWhere('propietario', 'ilike', "%{$this->search}%");
            });
        }

        // Filtro por etiqueta
        if ($this->filterEtiqueta) {
            $query->where('etiqueta', $this->filterEtiqueta);
        }

        // Filtro por rango de avance
        if ($this->filterAvanceMin !== '') {
            $query->where('avance_total', '>=', (float) $this->filterAvanceMin);
        }

        if ($this->filterAvanceMax !== '') {
            $query->where('avance_total', '<=', (float) $this->filterAvanceMax);
        }

        // ⭐ NUEVOS FILTROS DE INTERVENCIÓN
        if ($this->filterIntervencion === 'si') {
            $query->where('en_intervencion', true);
        } elseif ($this->filterIntervencion === 'no') {
            $query->where('en_intervencion', false);
        }

        if ($this->filterGrupoIntervencion) {
            $query->where('grupo_intervencion', $this->filterGrupoIntervencion);
        }

        // Ordenamiento
        $query->orderBy($this->sortBy, $this->sortDirection);

        $viviendas = $query->paginate(10);

        return view('livewire.viviendas.index', [
            'viviendas' => $viviendas,
        ]);
    }
}
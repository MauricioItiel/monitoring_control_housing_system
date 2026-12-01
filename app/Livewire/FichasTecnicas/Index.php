<?php

namespace App\Livewire\FichasTecnicas;

use App\Models\FichaTecnicaVivienda;
use App\Models\Vivienda;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // ═══════════════════════════════════════════════════════════════
    // FILTROS
    // ═══════════════════════════════════════════════════════════════
    public string $search = '';
    public string $fechaDesde = '';
    public string $fechaHasta = '';
    public string $filterValidez = ''; // todas, validas, alteradas
    public string $sortBy = 'fecha_generacion';
    public string $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'fechaDesde' => ['except' => ''],
        'fechaHasta' => ['except' => ''],
        'filterValidez' => ['except' => ''],
    ];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT
    // ═══════════════════════════════════════════════════════════════
    public function mount(): void
    {
        $user = Auth::user();

        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            abort(403, 'No tienes permiso para acceder al historial de fichas técnicas.');
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterValidez(): void
    {
        $this->resetPage();
    }

    public function sort(string $field): void
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'fechaDesde', 'fechaHasta', 'filterValidez']);
        $this->resetPage();
    }

    // ═══════════════════════════════════════════════════════════════
    // ELIMINAR (Solo Super Admin)
    // ═══════════════════════════════════════════════════════════════
    public function deleteFicha(int $id): void
    {
        $user = Auth::user();

        if (!$user->hasRole('Super Admin')) {
            session()->flash('error', 'No tienes permiso para eliminar fichas técnicas.');
            return;
        }

        try {
            $ficha = FichaTecnicaVivienda::findOrFail($id);
            $codigo = $ficha->codigo_ficha;
            $ficha->delete();

            session()->flash('success', "Ficha técnica {$codigo} eliminada correctamente.");
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la ficha: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $user = Auth::user();

        $query = FichaTecnicaVivienda::query()
            ->with(['vivienda', 'user'])
            ->buscar($this->search)
            ->desdeFecha($this->fechaDesde)
            ->hastaFecha($this->fechaHasta);

        // Obtener todos los resultados antes de paginar para calcular validez
        $todasFichas = (clone $query)->get();

        // Filtrar por validez (se hace después de obtener porque requiere cálculo)
        if ($this->filterValidez === 'validas') {
            $idsValidas = $todasFichas->filter(fn($f) => $f->esValida())->pluck('id');
            $query->whereIn('id', $idsValidas);
        } elseif ($this->filterValidez === 'alteradas') {
            $idsAlteradas = $todasFichas->filter(fn($f) => !$f->esValida())->pluck('id');
            $query->whereIn('id', $idsAlteradas);
        }

        // Ordenar
        $query->orderBy($this->sortBy, $this->sortDirection);

        $fichas = $query->paginate(15);

        // Estadísticas
        $totalFichas = FichaTecnicaVivienda::count();
        $todasParaStats = FichaTecnicaVivienda::with('vivienda')->get();
        $fichasValidas = $todasParaStats->filter(fn($f) => $f->esValida())->count();
        $fichasAlteradas = $todasParaStats->count() - $fichasValidas;

        // Para el filtro de vivienda (no usado en index global, pero disponible)
        $viviendas = Vivienda::orderBy('codigo_vivienda')->get(['id', 'codigo_vivienda']);

        return view('livewire.fichas-tecnicas.index', [
            'fichas' => $fichas,
            'totalFichas' => $totalFichas,
            'fichasValidas' => $fichasValidas,
            'fichasAlteradas' => $fichasAlteradas,
            'viviendas' => $viviendas,
        ]);
    }
}
<?php

namespace App\Livewire\FichasTecnicas;

use App\Models\FichaTecnicaVivienda;
use App\Models\Vivienda;
use App\Services\QrService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class HistorialVivienda extends Component
{
    use WithPagination;

    public Vivienda $vivienda;
    public string $sortBy = 'fecha_generacion';
    public string $sortDirection = 'desc';
    public string $filterValidez = '';

    public function mount(Vivienda $vivienda): void
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Todos los roles pueden ver el historial
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            abort(403, 'No tienes permiso para ver el historial de fichas.');
        }

        if (!$vivienda || !$vivienda->exists) {
            abort(404, 'Vivienda no encontrada.');
        }

        $this->vivienda = $vivienda->load(['usuario']);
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

    public function updatingFilterValidez(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['filterValidez']);
        $this->resetPage();
    }

    public function deleteFicha(int $id): void
    {
        $user = Auth::user();

        // Solo Super Admin puede eliminar
        if (!$user->hasRole('Super Admin')) {
            session()->flash('error', 'No tienes permiso para eliminar fichas técnicas.');
            return;
        }

        try {
            $ficha = FichaTecnicaVivienda::where('id', $id)
                ->where('id_vivienda', $this->vivienda->id)
                ->firstOrFail();

            $codigo = $ficha->codigo_ficha;
            $ficha->delete();

            session()->flash('success', "Ficha técnica {$codigo} eliminada correctamente.");
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la ficha: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $query = FichaTecnicaVivienda::deVivienda($this->vivienda->id)
            ->with('user');

        // Obtener todas para filtrar por validez (requiere cálculo)
        $todasFichas = (clone $query)->get();

        if ($this->filterValidez === 'validas') {
            $idsValidas = $todasFichas->filter(fn($f) => $f->esValida())->pluck('id');
            $query->whereIn('id', $idsValidas);
        } elseif ($this->filterValidez === 'alteradas') {
            $idsAlteradas = $todasFichas->filter(fn($f) => !$f->esValida())->pluck('id');
            $query->whereIn('id', $idsAlteradas);
        }

        $query->orderBy($this->sortBy, $this->sortDirection);

        $fichas = $query->paginate(10);

        // Estadísticas de esta vivienda
        $totalFichas = FichaTecnicaVivienda::deVivienda($this->vivienda->id)->count();
        $todasDeVivienda = FichaTecnicaVivienda::deVivienda($this->vivienda->id)->get();
        $fichasValidas = $todasDeVivienda->filter(fn($f) => $f->esValida())->count();
        $fichasAlteradas = $todasDeVivienda->count() - $fichasValidas;

        return view('livewire.fichas-tecnicas.historial-vivienda', [
            'fichas' => $fichas,
            'totalFichas' => $totalFichas,
            'fichasValidas' => $fichasValidas,
            'fichasAlteradas' => $fichasAlteradas,
        ]);
    }
}
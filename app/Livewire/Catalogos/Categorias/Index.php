<?php

namespace App\Livewire\Catalogos\Categorias;

use App\Models\CategoriaActividad;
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

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificación de roles
    // ═══════════════════════════════════════════════════════════════
    public function mount(): void
    {
        if (!Auth::user()->hasRole(['Super Admin', 'Supervisor'])) {
            abort(403, 'No tienes permiso para gestionar categorías.');
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // LISTENERS
    // ═══════════════════════════════════════════════════════════════
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function limpiarFiltros(): void
    {
        $this->reset(['search']);
        $this->resetPage();
    }

    // ═══════════════════════════════════════════════════════════════
    // ELIMINAR CATEGORÍA
    // ═══════════════════════════════════════════════════════════════
    public function eliminar(int $id): void
    {
        $user = Auth::user();

        if (!$user->hasRole(['Super Admin', 'Supervisor'])) {
            session()->flash('error', 'No tienes permiso para eliminar categorías.');
            return;
        }

        $categoria = CategoriaActividad::withCount('actividades')->findOrFail($id);

        if ($categoria->actividades_count > 0) {
            session()->flash('error', "No se puede eliminar '{$categoria->nombre_categoria}' porque tiene {$categoria->actividades_count} actividad(es) asociada(s).");
            return;
        }

        try {
            $nombre = $categoria->nombre_categoria;
            $categoria->delete();

            session()->flash('success', "Categoría '{$nombre}' eliminada correctamente.");
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la categoría: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $categorias = CategoriaActividad::query()
            ->withCount('actividades')
            ->with('usuario')
            ->when($this->search, function ($query) {
                $query->where('nombre_categoria', 'ilike', "%{$this->search}%");
            })
            ->orderBy('nombre_categoria')
            ->paginate(15);

        $totalCategorias = CategoriaActividad::count();

        return view('livewire.catalogos.categorias.index', [
            'categorias' => $categorias,
            'totalCategorias' => $totalCategorias,
        ]);
    }
}
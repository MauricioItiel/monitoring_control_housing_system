<?php

namespace App\Livewire\Catalogos\Actividades;

use App\Models\CategoriaActividad;
use App\Models\ListadoActividad;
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
    public string $filterCategoria = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterCategoria' => ['except' => ''],
    ];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificación de roles
    // ═══════════════════════════════════════════════════════════════
    public function mount(): void
    {
        if (!Auth::user()->hasRole(['Super Admin', 'Supervisor'])) {
            abort(403, 'No tienes permiso para gestionar actividades.');
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // LISTENERS
    // ═══════════════════════════════════════════════════════════════
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterCategoria(): void
    {
        $this->resetPage();
    }

    public function limpiarFiltros(): void
    {
        $this->reset(['search', 'filterCategoria']);
        $this->resetPage();
    }

    // ═══════════════════════════════════════════════════════════════
    // ELIMINAR ACTIVIDAD
    // ═══════════════════════════════════════════════════════════════
    public function eliminar(int $id): void
    {
        $user = Auth::user();

        if (!$user->hasRole(['Super Admin', 'Supervisor'])) {
            session()->flash('error', 'No tienes permiso para eliminar actividades.');
            return;
        }

        $actividad = ListadoActividad::withCount('obras')->findOrFail($id);

        if ($actividad->obras_count > 0) {
            session()->flash('error', "No se puede eliminar '{$actividad->nombre_actividad}' porque tiene {$actividad->obras_count} obra(s) asociada(s).");
            return;
        }

        try {
            $nombre = $actividad->nombre_actividad;
            $actividad->delete();

            session()->flash('success', "Actividad '{$nombre}' eliminada correctamente.");
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la actividad: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $actividades = ListadoActividad::query()
            ->with(['categoria', 'usuario'])
            ->withCount('obras')
            ->when($this->search, function ($query) {
                $query->where('nombre_actividad', 'ilike', "%{$this->search}%");
            })
            ->when($this->filterCategoria, function ($query) {
                $query->where('id_categoria', $this->filterCategoria);
            })
            ->orderBy('nombre_actividad')
            ->paginate(15);

        $categorias = CategoriaActividad::orderBy('nombre_categoria')->get();
        $totalActividades = ListadoActividad::count();

        return view('livewire.catalogos.actividades.index', [
            'actividades' => $actividades,
            'categorias' => $categorias,
            'totalActividades' => $totalActividades,
        ]);
    }
}
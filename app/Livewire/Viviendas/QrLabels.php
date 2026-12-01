<?php

namespace App\Livewire\Viviendas;

use App\Models\Vivienda;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class QrLabels extends Component
{
    use WithPagination;

    public string $search = '';
    public array $selectedViviendas = [];
    public bool $showModal = false;

    // Escuchar cambios en búsqueda para resetear paginación y selección
    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->selectedViviendas = [];
    }

    /**
     * Obtiene los IDs de las viviendas en la página actual
     */
    private function getCurrentPageIds(): array
    {
        return $this->getViviendasQuery()
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();
    }

    /**
     * Verifica si TODAS las viviendas de la página actual están seleccionadas
     * Esto reemplaza la bandera $selectAll para evitar estados visuales incorrectos
     */
    public function isCurrentPageFullySelected(): bool
    {
        $currentIds = $this->getCurrentPageIds();
        if (empty($currentIds)) {
            return false;
        }
        
        // Intersección entre los seleccionados y los de la página actual
        $selectedCurrent = array_intersect($currentIds, $this->selectedViviendas);
        return count($selectedCurrent) === count($currentIds);
    }

    /**
     * Selecciona o deselecciona TODAS las viviendas de la página actual
     * Sin afectar las selecciones de otras páginas
     */
    public function toggleSelectAll(): void
    {
        $currentIds = $this->getCurrentPageIds();

        if ($this->isCurrentPageFullySelected()) {
            // Deseleccionar solo los de esta página
            $this->selectedViviendas = array_values(array_diff($this->selectedViviendas, $currentIds));
        } else {
            // Seleccionar los de esta página (manteniendo los ya seleccionados de otras páginas)
            $this->selectedViviendas = array_unique(array_merge($this->selectedViviendas, $currentIds));
        }
    }

    /**
     * Selecciona o deselecciona una vivienda individual
     */
    public function toggleVivienda(string $id): void
    {
        if (in_array($id, $this->selectedViviendas, true)) {
            $this->selectedViviendas = array_values(array_diff($this->selectedViviendas, [$id]));
        } else {
            $this->selectedViviendas[] = $id;
        }
    }

    #[On('open-qr-modal')]
    public function openModal(): void
    {
        $this->showModal = true;
        $this->selectedViviendas = [];
        $this->search = '';
        $this->resetPage();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function generatePdf(): void
    {
        if (empty($this->selectedViviendas)) {
            $this->dispatch('notify', type: 'warning', message: 'Selecciona al menos una vivienda.');
            return;
        }

        // Disparamos evento al frontend para que JavaScript construya y envíe el formulario POST
        $this->dispatch('submit-qr-form', ids: $this->selectedViviendas);
    }

    private function getViviendasQuery()
    {
        $user = Auth::user();

        $query = Vivienda::query()
            ->select(['id', 'codigo_vivienda', 'sector', 'propietario', 'etiqueta', 'qr_token']);

        // Si no es admin o supervisor, solo ve sus propias viviendas
        if (!$user->hasAnyRole(['Super Admin', 'Supervisor'])) {
            $query->where('user_id', $user->id);
        }

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('codigo_vivienda', 'ilike', '%' . $this->search . '%')
                  ->orWhere('sector', 'ilike', '%' . $this->search . '%')
                  ->orWhere('propietario', 'ilike', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('codigo_vivienda');
    }

    public function render()
    {
        return view('livewire.viviendas.qr-labels', [
            'viviendas' => $this->getViviendasQuery()->paginate(12),
        ]);
    }
}
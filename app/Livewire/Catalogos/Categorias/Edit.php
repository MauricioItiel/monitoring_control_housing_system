<?php

namespace App\Livewire\Catalogos\Categorias;

use App\Models\CategoriaActividad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    // ═══════════════════════════════════════════════════════════════
    // PROPIEDADES
    // ═══════════════════════════════════════════════════════════════
    public CategoriaActividad $categoria;
    public string $nombre_categoria = '';

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Cargar datos y verificar roles
    // ═══════════════════════════════════════════════════════════════
    public function mount(CategoriaActividad $categoria): void
    {
        if (!Auth::user()->hasRole(['Super Admin', 'Supervisor'])) {
            abort(403, 'No tienes permiso para editar categorías.');
        }

        $this->categoria = $categoria;
        $this->nombre_categoria = $categoria->nombre_categoria;
    }

    // ═══════════════════════════════════════════════════════════════
    // VALIDACIÓN
    // ═══════════════════════════════════════════════════════════════
    protected function rules(): array
    {
        return [
            'nombre_categoria' => [
                'required',
                'string',
                'max:150',
                Rule::unique('categoria_actividades', 'nombre_categoria')
                    ->ignore($this->categoria->id)
                    ->whereNull('deleted_at'),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.max' => 'El nombre no puede exceder 150 caracteres.',
            'nombre_categoria.unique' => 'Ya existe una categoría con este nombre.',
        ];
    }

    // ═══════════════════════════════════════════════════════════════
    // ACTUALIZAR
    // ═══════════════════════════════════════════════════════════════
    public function update(): void
    {
        $this->validate();

        try {
            $this->categoria->update([
                'nombre_categoria' => trim($this->nombre_categoria),
            ]);

            session()->flash('success', "Categoría '{$this->categoria->nombre_categoria}' actualizada correctamente.");

            redirect()->route('categorias.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al actualizar la categoría: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        return view('livewire.catalogos.categorias.edit');
    }
}
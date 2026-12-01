<?php

namespace App\Livewire\Catalogos\Categorias;

use App\Models\CategoriaActividad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
{
    // ═══════════════════════════════════════════════════════════════
    // PROPIEDADES
    // ═══════════════════════════════════════════════════════════════
    public string $nombre_categoria = '';

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificación de roles
    // ═══════════════════════════════════════════════════════════════
    public function mount(): void
    {
        if (!Auth::user()->hasRole(['Super Admin', 'Supervisor'])) {
            abort(403, 'No tienes permiso para crear categorías.');
        }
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
                Rule::unique('categoria_actividades', 'nombre_categoria')->whereNull('deleted_at'),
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
    // GUARDAR
    // ═══════════════════════════════════════════════════════════════
    public function save(): void
    {
        $this->validate();

        $user = Auth::user();

        try {
            CategoriaActividad::create([
                'nombre_categoria' => trim($this->nombre_categoria),
                'user_id' => $user->id,
            ]);

            session()->flash('success', 'Categoría creada correctamente.');

            redirect()->route('categorias.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al crear la categoría: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        return view('livewire.catalogos.categorias.create');
    }
}
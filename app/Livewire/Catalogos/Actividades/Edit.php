<?php

namespace App\Livewire\Catalogos\Actividades;

use App\Models\CategoriaActividad;
use App\Models\ListadoActividad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    // ═══════════════════════════════════════════════════════════════
    // PROPIEDADES
    // ═══════════════════════════════════════════════════════════════
    public ListadoActividad $actividad;
    public string $nombre_actividad = '';
    public string $id_categoria = '';

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Cargar datos y verificar roles
    // ═══════════════════════════════════════════════════════════════
    public function mount(ListadoActividad $actividad): void
    {
        if (!Auth::user()->hasRole(['Super Admin', 'Supervisor'])) {
            abort(403, 'No tienes permiso para editar actividades.');
        }

        $this->actividad = $actividad;
        $this->nombre_actividad = $actividad->nombre_actividad;
        $this->id_categoria = (string) $actividad->id_categoria;
    }

    // ═══════════════════════════════════════════════════════════════
    // VALIDACIÓN
    // ═══════════════════════════════════════════════════════════════
    protected function rules(): array
    {
        return [
            'id_categoria' => ['required', 'exists:categoria_actividades,id'],
            'nombre_actividad' => [
                'required',
                'string',
                'max:255',
                Rule::unique('listado_actividades', 'nombre_actividad')
                    ->ignore($this->actividad->id)
                    ->where('id_categoria', $this->id_categoria)
                    ->whereNull('deleted_at'),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'id_categoria.required' => 'Debe seleccionar una categoría.',
            'id_categoria.exists' => 'La categoría seleccionada no existe.',
            'nombre_actividad.required' => 'El nombre de la actividad es obligatorio.',
            'nombre_actividad.max' => 'El nombre no puede exceder 255 caracteres.',
            'nombre_actividad.unique' => 'Ya existe una actividad con este nombre en la categoría seleccionada.',
        ];
    }

    // ═══════════════════════════════════════════════════════════════
    // ACTUALIZAR
    // ═══════════════════════════════════════════════════════════════
    public function update(): void
    {
        $this->validate();

        try {
            $this->actividad->update([
                'id_categoria' => $this->id_categoria,
                'nombre_actividad' => trim($this->nombre_actividad),
            ]);

            session()->flash('success', "Actividad '{$this->actividad->nombre_actividad}' actualizada correctamente.");

            redirect()->route('actividades.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al actualizar la actividad: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $categorias = CategoriaActividad::orderBy('nombre_categoria')->get();

        return view('livewire.catalogos.actividades.edit', [
            'categorias' => $categorias,
        ]);
    }
}
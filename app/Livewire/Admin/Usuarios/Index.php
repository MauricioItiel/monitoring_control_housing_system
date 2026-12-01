<?php

namespace App\Livewire\Admin\Usuarios;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    use WithPagination;

    // ═══════════════════════════════════════════════════════════════
    // FILTROS Y BÚSQUEDA
    // ═══════════════════════════════════════════════════════════════
    public string $q = '';
    public string $filtroRol = '';
    public string $filtroEstado = 'todos';

    protected $queryString = [
        'q' => ['except' => ''],
        'filtroRol' => ['except' => ''],
        'filtroEstado' => ['except' => 'todos'],
    ];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificar permisos de Super Admin
    // ═══════════════════════════════════════════════════════════════
    public function mount(): void
    {
        if (!Auth::user()->hasRole('Super Admin')) {
            abort(403, 'Solo los Super Admin pueden gestionar usuarios.');
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // LISTENERS: Resetear paginación al cambiar filtros
    // ═══════════════════════════════════════════════════════════════
    public function updatingQ(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroRol(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroEstado(): void
    {
        $this->resetPage();
    }

    public function limpiarFiltros(): void
    {
        $this->reset(['q', 'filtroRol', 'filtroEstado']);
        $this->resetPage();
    }

    // ═══════════════════════════════════════════════════════════════
    // CAMBIAR ESTADO (Activar/Desactivar)
    // ═══════════════════════════════════════════════════════════════
    public function toggleEstado(int $userId): void
    {
        $user = User::findOrFail($userId);

        // No permitir desactivarse a sí mismo
        if ($user->id === Auth::id()) {
            session()->flash('error', 'No puedes desactivar tu propia cuenta.');
            return;
        }

        // No permitir modificar al Super Admin primario (id=1)
        if ($user->hasRole('Super Admin') && $user->id === 1) {
            session()->flash('error', 'No puedes modificar el estado del administrador principal.');
            return;
        }

        $user->activo = !$user->activo;
        $user->save();

        $accion = $user->activo ? 'activado' : 'desactivado';
        session()->flash('success', "Usuario {$user->name} {$accion} correctamente.");
    }

    // ═══════════════════════════════════════════════════════════════
    // ELIMINAR USUARIO (Soft Delete)
    // ═══════════════════════════════════════════════════════════════
    public function eliminarUsuario(int $userId): void
    {
        $user = User::findOrFail($userId);

        // No permitir eliminarse a sí mismo
        if ($user->id === Auth::id()) {
            session()->flash('error', 'No puedes eliminar tu propia cuenta.');
            return;
        }

        // No permitir eliminar al Super Admin primario
        if ($user->hasRole('Super Admin') && $user->id === 1) {
            session()->flash('error', 'No puedes eliminar el administrador principal.');
            return;
        }

        $nombre = $user->name;
        $user->delete();

        session()->flash('success', "Usuario {$nombre} eliminado correctamente.");
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $usuarios = User::query()
            ->when($this->q, function ($query) {
                $term = "%{$this->q}%";
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'ilike', $term)
                      ->orWhere('email', 'ilike', $term);
                });
            })
            ->when($this->filtroEstado === 'activos', fn ($q) => $q->where('activo', true))
            ->when($this->filtroEstado === 'inactivos', fn ($q) => $q->where('activo', false))
            ->when($this->filtroRol, function ($query) {
                $query->role($this->filtroRol);
            })
            ->orderBy('name')
            ->paginate(15);

        $roles = Role::orderBy('name')->get();

        // Estadísticas
        $totalUsuarios = User::count();
        $usuariosActivos = User::where('activo', true)->count();
        $usuariosInactivos = User::where('activo', false)->count();

        return view('livewire.admin.usuarios.index', [
            'usuarios' => $usuarios,
            'roles' => $roles,
            'totalUsuarios' => $totalUsuarios,
            'usuariosActivos' => $usuariosActivos,
            'usuariosInactivos' => $usuariosInactivos,
        ]);
    }
}
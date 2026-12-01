<?php

namespace App\Livewire\Admin\Usuarios;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Edit extends Component
{
    // ═══════════════════════════════════════════════════════════════
    // MODELO DE USUARIO
    // ═══════════════════════════════════════════════════════════════
    public User $usuario;

    // ═══════════════════════════════════════════════════════════════
    // PROPIEDADES DEL FORMULARIO
    // ═══════════════════════════════════════════════════════════════
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $activo = true;
    public array $selectedRoles = [];
    public bool $cambiarPassword = false;

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Cargar datos y verificar permisos
    // ═══════════════════════════════════════════════════════════════
    public function mount(User $usuario): void
    {
        if (!Auth::user()->hasRole('Super Admin')) {
            abort(403, 'Solo los Super Admin pueden editar usuarios.');
        }

        $this->usuario = $usuario;
        $this->name = $usuario->name;
        $this->email = $usuario->email;
        $this->activo = $usuario->activo;
        $this->selectedRoles = $usuario->getRoleNames()->toArray();
    }

    // ═══════════════════════════════════════════════════════════════
    // VALIDACIÓN
    // ═══════════════════════════════════════════════════════════════
    protected function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->usuario->id),
            ],
            'activo' => ['boolean'],
            'selectedRoles' => ['required', 'array', 'min:1'],
            'selectedRoles.*' => ['string', 'exists:roles,name'],
        ];

        // Validar contraseña solo si se marcó cambiar
        if ($this->cambiarPassword) {
            $rules['password'] = [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->numbers()
                    ->symbols(),
            ];
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ser un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está en uso por otro usuario.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'selectedRoles.required' => 'Debe seleccionar al menos un rol.',
            'selectedRoles.min' => 'Debe seleccionar al menos un rol.',
        ];
    }

    // ═══════════════════════════════════════════════════════════════
    // ACTUALIZAR USUARIO
    // ═══════════════════════════════════════════════════════════════
    public function update(): void
    {
        $this->validate();

        // No permitir desactivarse a sí mismo
        if ($this->usuario->id === Auth::id() && !$this->activo) {
            session()->flash('error', 'No puedes desactivar tu propia cuenta.');
            return;
        }

        try {
            $this->usuario->name = $this->name;
            $this->usuario->email = $this->email;
            $this->usuario->activo = $this->activo;

            // Cambiar contraseña si se solicitó
            if ($this->cambiarPassword && !empty($this->password)) {
                $this->usuario->password = Hash::make($this->password);
            }

            $this->usuario->save();

            // Actualizar roles
            $this->usuario->syncRoles($this->selectedRoles);

            session()->flash('success', "Usuario {$this->usuario->name} actualizado correctamente.");

            redirect()->route('users.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al actualizar el usuario: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $roles = Role::orderBy('name')->get();

        $rolesDescripciones = [
            'Super Admin' => 'Acceso total al sistema. Puede gestionar usuarios, roles y todos los módulos.',
            'Supervisor' => 'Supervisa el sistema, puede crear y editar viviendas, gestionar catálogos.',
            'Usuario de Carga' => 'Registra y actualiza viviendas. Genera fichas técnicas.',
            'Usuario Vista' => 'Solo lectura. Consulta información y descarga fichas técnicas.',
        ];

        return view('livewire.admin.usuarios.edit', [
            'roles' => $roles,
            'rolesDescripciones' => $rolesDescripciones,
        ]);
    }
}
<?php

namespace App\Livewire\Admin\Usuarios;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Create extends Component
{
    // ═══════════════════════════════════════════════════════════════
    // PROPIEDADES DEL FORMULARIO
    // ═══════════════════════════════════════════════════════════════
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $activo = true;
    public array $selectedRoles = [];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificar permisos de Super Admin
    // ═══════════════════════════════════════════════════════════════
    public function mount(): void
    {
        if (!Auth::user()->hasRole('Super Admin')) {
            abort(403, 'Solo los Super Admin pueden crear usuarios.');
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // VALIDACIÓN
    // ═══════════════════════════════════════════════════════════════
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->numbers()
                    ->symbols(),
            ],
            'activo' => ['boolean'],
            'selectedRoles' => ['required', 'array', 'min:1'],
            'selectedRoles.*' => ['string', 'exists:roles,name'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ser un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'selectedRoles.required' => 'Debe seleccionar al menos un rol.',
            'selectedRoles.min' => 'Debe seleccionar al menos un rol.',
        ];
    }

    // ═══════════════════════════════════════════════════════════════
    // GUARDAR USUARIO
    // ═══════════════════════════════════════════════════════════════
    public function save(): void
    {
        $this->validate();

        try {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'activo' => $this->activo,
            ]);

            // Asignar roles seleccionados
            $user->syncRoles($this->selectedRoles);

            session()->flash('success', "Usuario {$user->name} creado correctamente.");

            redirect()->route('users.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al crear el usuario: ' . $e->getMessage());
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

        return view('livewire.admin.usuarios.create', [
            'roles' => $roles,
            'rolesDescripciones' => $rolesDescripciones,
        ]);
    }
}
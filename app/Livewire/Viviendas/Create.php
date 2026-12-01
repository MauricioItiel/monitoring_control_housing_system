<?php

namespace App\Livewire\Viviendas;

use App\Models\CategoriaActividad;
use App\Models\ListadoActividad;
use App\Models\Vivienda;
use App\Services\ImageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    // ═══════════════════════════════════════════════════════════════
    // DATOS GENERALES DE LA VIVIENDA
    // ═══════════════════════════════════════════════════════════════
    public $codigo_vivienda = '';
    public $sector = '';
    public $propietario = '';
    public $numero_familias = 1;
    
    // ⭐ NUEVO: Observaciones generales (texto libre)
    public ?string $observacion = null;

    // ═══════════════════════════════════════════════════════════════
    // ETIQUETA DE COLOR (clasificación visual)
    // ═══════════════════════════════════════════════════════════════
    public $etiqueta = 'verde'; // Default: sin clasificar

    // Valores permitidos para etiqueta
    public const ETIQUETAS = [
        'verde' => 'Verde',
        'amarillo' => 'Amarillo',
        'rojo' => 'Rojo',
        'gris' => 'Gris',
        'negro' => 'Negro',
        'azul' => 'Azul',
    ];

    // ═══════════════════════════════════════════════════════════════
    // ⭐ INTERVENCIÓN
    // ═══════════════════════════════════════════════════════════════
    public bool $en_intervencion = false;
    public ?string $grupo_intervencion = null;

    // ═══════════════════════════════════════════════════════════════
    // IMÁGENES (máximo controlado por Vivienda::MAX_IMAGES)
    // ═══════════════════════════════════════════════════════════════
    public $images = [];
    public $imagesPreview = [];

    // ═══════════════════════════════════════════════════════════════
    // OBRAS INICIALES (opcional: agregar obras al crear vivienda)
    // ═══════════════════════════════════════════════════════════════
    public $obras = [];
    public $showObrasSection = false;

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Verificación de permisos
    // ═══════════════════════════════════════════════════════════════
    public function mount()
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Solo roles autorizados pueden crear viviendas
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            abort(403, 'No tienes permiso para registrar nuevas viviendas.');
        }

        // Inicializar con una obra vacía si se muestra la sección
        if ($this->showObrasSection) {
            $this->addObra();
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // VALIDACIÓN
    // ═══════════════════════════════════════════════════════════════
    protected function rules()
    {
        return [
            'codigo_vivienda' => 'required|string|max:50|unique:viviendas,codigo_vivienda',
            'sector' => 'required|string|max:120',
            'propietario' => 'required|string|max:255',
            'numero_familias' => 'required|integer|min:1|max:99',
            'etiqueta' => 'required|in:' . implode(',', array_keys(self::ETIQUETAS)),
            // ⭐ NUEVO: Validación del campo observación
            'observacion' => 'nullable|string|max:5000',
            'en_intervencion' => 'nullable|boolean',
            'grupo_intervencion' => 'nullable|string|max:100',
            // ⭐ Usa la constante del modelo para el límite de imágenes
            'images' => 'nullable|array|max:' . Vivienda::MAX_IMAGES,
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', // 10MB max
            'obras' => 'nullable|array',
            'obras.*.id_categoria' => 'nullable|exists:categoria_actividades,id',
            'obras.*.id_actividad' => 'nullable|exists:listado_actividades,id',
            'obras.*.estatus' => 'nullable|in:por_iniciar,en_desarrollo,culminado,n_a',
            'obras.*.porcentaje_avance' => 'nullable|numeric|min:0|max:100',
            'obras.*.observacion' => 'nullable|string|max:1000',
        ];
    }

    protected function messages()
    {
        return [
            'codigo_vivienda.required' => 'El código de vivienda es obligatorio.',
            'codigo_vivienda.unique' => 'Ya existe una vivienda con este código.',
            'codigo_vivienda.max' => 'El código no puede exceder 50 caracteres.',
            'sector.required' => 'El sector es obligatorio.',
            'sector.max' => 'El sector no puede exceder 120 caracteres.',
            'propietario.required' => 'El nombre del propietario es obligatorio.',
            'numero_familias.required' => 'El número de familias es obligatorio.',
            'numero_familias.min' => 'Debe haber al menos 1 familia.',
            'numero_familias.max' => 'El número máximo de familias es 99.',
            'etiqueta.required' => 'Debe seleccionar una etiqueta de color.',
            'etiqueta.in' => 'El valor de la etiqueta no es válido.',
            // ⭐ NUEVO: Mensaje para el campo observación
            'observacion.max' => 'La observación no puede exceder 5000 caracteres.',
            'grupo_intervencion.max' => 'El nombre del grupo no puede exceder 100 caracteres.',
            // ⭐ Mensaje dinámico basado en la constante del modelo
            'images.max' => 'Máximo ' . Vivienda::MAX_IMAGES . ' imágenes permitidas.',
            'images.*.image' => 'El archivo debe ser una imagen válida.',
            'images.*.mimes' => 'Solo se permiten imágenes JPEG, PNG, JPG o WebP.',
            'images.*.max' => 'La imagen no debe exceder 10MB.',
            'obras.*.id_categoria.exists' => 'La categoría seleccionada no existe.',
            'obras.*.id_actividad.exists' => 'La actividad seleccionada no existe.',
            'obras.*.estatus.in' => 'El estatus seleccionado no es válido.',
            'obras.*.porcentaje_avance.min' => 'El porcentaje no puede ser negativo.',
            'obras.*.porcentaje_avance.max' => 'El porcentaje no puede exceder 100%.',
        ];
    }

    // ═══════════════════════════════════════════════════════════════
    // ⭐ LÓGICA DE INTERVENCIÓN
    // ═══════════════════════════════════════════════════════════════
    /**
     * Cuando se desmarca "en intervención", limpiamos el grupo
     * para evitar datos inconsistentes en la base de datos
     */
    public function updatedEnIntervencion($value): void
    {
        if (!$value) {
            $this->grupo_intervencion = null;
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // GESTIÓN DE IMÁGENES
    // ═══════════════════════════════════════════════════════════════
    
    /**
     * Agregar un slot vacío para subir una nueva imagen.
     * ⭐ Usa la constante del modelo para el límite
     */
    public function addImage()
    {
        if (count($this->images) < Vivienda::MAX_IMAGES) {
            $this->images[] = null;
            $this->imagesPreview[] = null;
        } else {
            session()->flash('warning', 'Máximo ' . Vivienda::MAX_IMAGES . ' imágenes permitidas.');
        }
    }

    public function removeImage($index)
    {
        if (isset($this->images[$index])) {
            unset($this->images[$index]);
            unset($this->imagesPreview[$index]);
            $this->images = array_values($this->images);
            $this->imagesPreview = array_values($this->imagesPreview);
        }
    }

    public function updatedImages($value, $key)
    {
        $index = (int) str_replace('images.', '', $key);
        if ($value && isset($this->images[$index])) {
            $this->validateOnly("images.{$index}");
            $this->imagesPreview[$index] = $value->temporaryUrl();
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // GESTIÓN DE OBRAS (opcional)
    // ═══════════════════════════════════════════════════════════════
    public function toggleObrasSection()
    {
        $this->showObrasSection = !$this->showObrasSection;
        
        if ($this->showObrasSection && empty($this->obras)) {
            $this->addObra();
        }
    }

    public function addObra()
    {
        $this->obras[] = [
            'id_categoria' => '',
            'id_actividad' => '',
            'estatus' => 'por_iniciar',
            'porcentaje_avance' => 0,
            'observacion' => '',
        ];
    }

    public function removeObra($index)
    {
        if (isset($this->obras[$index])) {
            unset($this->obras[$index]);
            $this->obras = array_values($this->obras);
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // CASCADA: Actividades por categoría
    // ═══════════════════════════════════════════════════════════════
    public function updatedObras($value, $key)
    {
        // Si cambió la categoría, resetear actividad
        if (str_contains($key, '.id_categoria')) {
            $index = (int) explode('.', $key)[0];
            if (isset($this->obras[$index])) {
                $this->obras[$index]['id_actividad'] = '';
            }
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // MÉTODO SAVE
    // ═══════════════════════════════════════════════════════════════
    public function save()
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES (doble verificación)
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            session()->flash('error', 'No tienes permiso para registrar nuevas viviendas.');
            return;
        }

        $this->validate();

        $imageService = new ImageService();
        $imagePaths = [];

        // Procesar imágenes subidas
        foreach ($this->images as $index => $image) {
            if ($image && $image->isValid()) {
                try {
                    $imagePaths[] = $imageService->processAndSave(
                        $image,
                        'viviendas',
                        82
                    );
                } catch (\Exception $e) {
                    session()->flash('error', 'Error al procesar una imagen: ' . $e->getMessage());
                    return;
                }
            }
        }

        DB::beginTransaction();
        try {
            // Generar UUID y token QR
            $uuid = (string) Str::uuid();
            $qrToken = (string) Str::uuid();

            // ⭐ LÓGICA DE INTERVENCIÓN: Si no está en intervención, ignorar el grupo
            $grupoFinal = $this->en_intervencion 
                ? trim($this->grupo_intervencion ?? '') ?: null 
                : null;

            // ⭐ NUEVO: Limpiar observación vacía
            $observacionFinal = !empty(trim($this->observacion ?? '')) 
                ? trim($this->observacion) 
                : null;

            // Crear vivienda
            $vivienda = new Vivienda();
            $vivienda->id = $uuid;
            $vivienda->codigo_vivienda = $this->codigo_vivienda;
            $vivienda->sector = $this->sector;
            $vivienda->propietario = $this->propietario;
            $vivienda->numero_familias = $this->numero_familias;
            $vivienda->etiqueta = $this->etiqueta;
            $vivienda->images_path = !empty($imagePaths) ? $imagePaths : null;
            $vivienda->qr_token = $qrToken;
            $vivienda->avance_total = 0;
            $vivienda->user_id = $user->id;
            
            // ⭐ CAMPOS DE INTERVENCIÓN
            $vivienda->en_intervencion = $this->en_intervencion;
            $vivienda->grupo_intervencion = $grupoFinal;
            
            // ⭐ NUEVO: Campo observación
            $vivienda->observacion = $observacionFinal;
            
            $vivienda->save();

            // Crear obras si las hay
            if (!empty($this->obras) && $this->showObrasSection) {
                foreach ($this->obras as $index => $obraData) {
                    if (!empty($obraData['id_categoria']) && !empty($obraData['id_actividad'])) {
                        $vivienda->obras()->create([
                            'id_categoria' => $obraData['id_categoria'],
                            'id_actividad' => $obraData['id_actividad'],
                            'estatus' => $obraData['estatus'] ?? 'por_iniciar',
                            'porcentaje_avance' => $obraData['porcentaje_avance'] ?? 0,
                            'observacion' => $obraData['observacion'] ?? null,
                            'orden' => $index + 1,
                            'user_id' => $user->id,
                        ]);
                    }
                }

                // Recalcular avance total si hay obras
                $vivienda->recalcularAvanceTotal();
            }

            DB::commit();

            Log::info('Vivienda creada', [
                'vivienda_id' => $uuid,
                'user_id' => $user->id,
                'user_email' => $user->email,
                'codigo' => $this->codigo_vivienda,
                'sector' => $this->sector,
                'etiqueta' => $this->etiqueta,
                'en_intervencion' => $this->en_intervencion,
                'grupo_intervencion' => $grupoFinal,
                // ⭐ NUEVO: Registrar si la vivienda tiene observación
                'tiene_observacion' => !empty($observacionFinal),
                'obras_count' => count($this->obras),
                'images_count' => count($imagePaths),
            ]);

            session()->flash('success', 'Vivienda registrada correctamente.');
            
            return redirect()->route('viviendas.show', $uuid);

        } catch (\Exception $e) {
            DB::rollBack();

            // Limpiar imágenes subidas si hay error
            foreach ($imagePaths as $path) {
                $imageService->delete($path);
            }

            Log::error('Error al crear vivienda', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            session()->flash('error', 'Error al registrar la vivienda: ' . $e->getMessage());
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER
    // ═══════════════════════════════════════════════════════════════
    public function render()
    {
        $categorias = CategoriaActividad::query()
            ->orderBy('nombre_categoria')
            ->get();

        // Cargar actividades para cascada
        $actividades = [];
        foreach ($this->obras as $index => $obra) {
            if (!empty($obra['id_categoria'])) {
                $actividades[$index] = ListadoActividad::query()
                    ->where('id_categoria', $obra['id_categoria'])
                    ->orderBy('nombre_actividad')
                    ->get();
            } else {
                $actividades[$index] = collect();
            }
        }

        // ⭐ Obtener grupos de intervención existentes como sugerencias
        // Esto permite al usuario seleccionar un grupo ya usado o crear uno nuevo
        $gruposExistentes = Vivienda::whereNotNull('grupo_intervencion')
            ->where('grupo_intervencion', '!=', '')
            ->distinct()
            ->pluck('grupo_intervencion')
            ->sort()
            ->values()
            ->toArray();

        return view('livewire.viviendas.create', [
            'categorias' => $categorias,
            'actividades' => $actividades,
            'etiquetas' => self::ETIQUETAS,
            'gruposExistentes' => $gruposExistentes,
            // ⭐ Pasar la constante a la vista para mostrar el límite dinámicamente
            'maxImages' => Vivienda::MAX_IMAGES,
        ]);
    }
}
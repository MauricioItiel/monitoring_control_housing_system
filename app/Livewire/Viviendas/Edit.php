<?php

namespace App\Livewire\Viviendas;

use App\Models\CategoriaActividad;
use App\Models\ListadoActividad;
use App\Models\TablaObra;
use App\Models\Vivienda;
use App\Services\ImageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    // ═══════════════════════════════════════════════════════════════
    // MODELO DE VIVIENDA
    // ═══════════════════════════════════════════════════════════════
    public Vivienda $vivienda;

    // ═══════════════════════════════════════════════════════════════
    // DATOS GENERALES DE LA VIVIENDA
    // ═══════════════════════════════════════════════════════════════
    public $codigo_vivienda = '';
    public $sector = '';
    public $propietario = '';
    public $numero_familias = 1;
    public $etiqueta = 'gris';
    
    // ⭐ NUEVO: Observaciones generales (texto libre)
    public ?string $observacion = null;

    // ═══════════════════════════════════════════════════════════════
    // ⭐ INTERVENCIÓN
    // ═══════════════════════════════════════════════════════════════
    public bool $en_intervencion = false;
    public ?string $grupo_intervencion = null;

    // ═══════════════════════════════════════════════════════════════
    // IMÁGENES EXISTENTES (límite total controlado por Vivienda::MAX_IMAGES)
    // ═══════════════════════════════════════════════════════════════
    public $existingImages = [];
    public $imagesToDelete = [];

    // ═══════════════════════════════════════════════════════════════
    // NUEVAS IMÁGENES A SUBIR
    // ═══════════════════════════════════════════════════════════════
    public $newImages = [];
    public $newImagesPreview = [];

    // ═══════════════════════════════════════════════════════════════
    // OBRAS
    // ═══════════════════════════════════════════════════════════════
    public $obras = [];
    public $obrasToDelete = [];

    // ═══════════════════════════════════════════════════════════════
    // MOUNT: Cargar datos y verificar permisos
    // ═══════════════════════════════════════════════════════════════
    public function mount(Vivienda $vivienda)
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES: Solo roles autorizados pueden editar viviendas
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            abort(403, 'No tienes permiso para editar esta vivienda.');
        }

        $this->vivienda = $vivienda->load(['obras.categoria', 'obras.actividad']);

        // Cargar datos generales
        $this->codigo_vivienda = $vivienda->codigo_vivienda;
        $this->sector = $vivienda->sector;
        $this->propietario = $vivienda->propietario;
        $this->numero_familias = $vivienda->numero_familias;
        $this->etiqueta = $vivienda->etiqueta;
        
        // ⭐ NUEVO: Cargar observación existente
        $this->observacion = $vivienda->observacion;

        // ⭐ Cargar datos de intervención
        $this->en_intervencion = (bool) $vivienda->en_intervencion;
        $this->grupo_intervencion = $vivienda->grupo_intervencion;

        // Cargar imágenes existentes y verificar que los archivos existen
        $this->existingImages = $this->filtrarImagenesExistentes($vivienda->images_path ?? []);

        // Cargar obras
        $this->obras = $vivienda->obras
            ->sortBy('orden')
            ->map(function ($obra) {
                return [
                    'id' => $obra->id,
                    'id_categoria' => $obra->id_categoria,
                    'id_actividad' => $obra->id_actividad,
                    'estatus' => $obra->estatus,
                    'porcentaje_avance' => $obra->porcentaje_avance,
                    'observacion' => $obra->observacion,
                ];
            })
            ->values()
            ->toArray();
    }

    // ═══════════════════════════════════════════════════════════════
    // MÉTODO AUXILIAR: Filtrar imágenes que realmente existen
    // ═══════════════════════════════════════════════════════════════
    private function filtrarImagenesExistentes(array $paths): array
    {
        return array_values(array_filter($paths, function ($path) {
            // Limpiar el path si tiene prefijos
            $cleanPath = $this->limpiarPath($path);
            return Storage::disk('public')->exists($cleanPath);
        }));
    }

    // ═══════════════════════════════════════════════════════════════
    // MÉTODO AUXILIAR: Limpiar path de prefijos
    // ═══════════════════════════════════════════════════════════════
    private function limpiarPath(string $path): string
    {
        // Remover prefijos comunes
        $path = ltrim($path, '/');
        $path = preg_replace('/^storage\//', '', $path);
        $path = preg_replace('/^public\//', '', $path);
        
        return $path;
    }

    // ═══════════════════════════════════════════════════════════════
    // VALIDACIÓN
    // ═══════════════════════════════════════════════════════════════
    protected function rules()
    {
        return [
            'codigo_vivienda' => 'required|string|max:50|unique:viviendas,codigo_vivienda,' . $this->vivienda->id,
            'sector' => 'required|string|max:120',
            'propietario' => 'required|string|max:255',
            'numero_familias' => 'required|integer|min:1|max:99',
            'etiqueta' => 'required|in:verde,amarillo,rojo,gris,negro,azul',
            // ⭐ NUEVO: Validación del campo observación
            'observacion' => 'nullable|string|max:5000',
            'en_intervencion' => 'nullable|boolean',
            'grupo_intervencion' => 'nullable|string|max:100',
            // ⭐ Límite dinámico desde Vivienda::MAX_IMAGES
            'newImages' => 'nullable|array|max:' . Vivienda::MAX_IMAGES,
            'newImages.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ];
    }

    protected function messages()
    {
        return [
            'codigo_vivienda.required' => 'El código de vivienda es obligatorio.',
            'codigo_vivienda.unique' => 'Ya existe una vivienda con este código.',
            'sector.required' => 'El sector es obligatorio.',
            'propietario.required' => 'El nombre del propietario es obligatorio.',
            'numero_familias.required' => 'El número de familias es obligatorio.',
            'etiqueta.required' => 'Debe seleccionar una etiqueta de color.',
            // ⭐ NUEVO: Mensaje para el campo observación
            'observacion.max' => 'La observación no puede exceder 5000 caracteres.',
            'grupo_intervencion.max' => 'El nombre del grupo no puede exceder 100 caracteres.',
            // ⭐ Mensaje dinámico basado en la constante del modelo
            'newImages.max' => 'Máximo ' . Vivienda::MAX_IMAGES . ' imágenes permitidas.',
            'newImages.*.image' => 'El archivo debe ser una imagen válida.',
            'newImages.*.mimes' => 'Solo se permiten imágenes JPEG, PNG, JPG o WebP.',
            'newImages.*.max' => 'La imagen no debe exceder 10MB.',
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
    // GESTIÓN DE IMÁGENES EXISTENTES
    // ═══════════════════════════════════════════════════════════════
    public function markImageForDeletion($index)
    {
        if (isset($this->existingImages[$index])) {
            $path = $this->existingImages[$index];
            
            if (!in_array($path, $this->imagesToDelete)) {
                $this->imagesToDelete[] = $path;
            }

            unset($this->existingImages[$index]);
            $this->existingImages = array_values($this->existingImages);
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // GESTIÓN DE NUEVAS IMÁGENES
    // ═══════════════════════════════════════════════════════════════
    
    /**
     * Agregar un slot vacío para subir una nueva imagen.
     * ⭐ Usa la constante del modelo para el límite total
     */
    public function addNewImage()
    {
        $totalImages = count($this->existingImages) + count($this->newImages);
        
        if ($totalImages < Vivienda::MAX_IMAGES) {
            $this->newImages[] = null;
            $this->newImagesPreview[] = null;
        } else {
            session()->flash('warning', 'Máximo ' . Vivienda::MAX_IMAGES . ' imágenes permitidas en total.');
        }
    }

    public function removeNewImage($index)
    {
        if (isset($this->newImages[$index])) {
            unset($this->newImages[$index]);
            unset($this->newImagesPreview[$index]);
            $this->newImages = array_values($this->newImages);
            $this->newImagesPreview = array_values($this->newImagesPreview);
        }
    }

    public function updatedNewImages($value, $key)
    {
        $index = (int) str_replace('newImages.', '', $key);
        if ($value && isset($this->newImages[$index])) {
            $this->validateOnly("newImages.{$index}");
            $this->newImagesPreview[$index] = $value->temporaryUrl();
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // GESTIÓN DE OBRAS
    // ═══════════════════════════════════════════════════════════════
    public function addObra()
    {
        $this->obras[] = [
            'id' => null,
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
            $obra = $this->obras[$index];
            
            // Si es una obra existente, marcarla para eliminar
            if (!empty($obra['id'])) {
                $this->obrasToDelete[] = $obra['id'];
            }

            unset($this->obras[$index]);
            $this->obras = array_values($this->obras);
        }
    }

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
    // MÉTODO UPDATE
    // ═══════════════════════════════════════════════════════════════
    public function update()
    {
        $user = Auth::user();

        // ⭐ VALIDACIÓN DE ROLES (doble verificación)
        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            session()->flash('error', 'No tienes permiso para editar esta vivienda.');
            return;
        }

        $this->validate();

        // ⭐ Validar que no se exceda el límite de imágenes usando la constante
        $totalImages = count($this->existingImages) + count(array_filter($this->newImages));
        if ($totalImages > Vivienda::MAX_IMAGES) {
            session()->flash('error', 'No puede haber más de ' . Vivienda::MAX_IMAGES . ' imágenes en total.');
            return;
        }

        $imageService = app(ImageService::class);
        $newImagePaths = [];

        // Procesar nuevas imágenes
        foreach ($this->newImages as $image) {
            if ($image && $image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile && $image->isValid()) {
                try {
                    $path = $imageService->processAndSave(
                        $image,
                        'viviendas',
                        82
                    );
                    $newImagePaths[] = $path;
                    Log::info('Imagen guardada', ['path' => $path]);
                } catch (\Exception $e) {
                    Log::error('Error al procesar imagen', ['error' => $e->getMessage()]);
                    session()->flash('error', 'Error al procesar una imagen: ' . $e->getMessage());
                    return;
                }
            }
        }

        DB::beginTransaction();
        try {
            // ⭐ LÓGICA DE INTERVENCIÓN: Si no está en intervención, ignorar el grupo
            $grupoFinal = $this->en_intervencion 
                ? trim($this->grupo_intervencion ?? '') ?: null 
                : null;

            // ⭐ NUEVO: Limpiar observación vacía
            $observacionFinal = !empty(trim($this->observacion ?? '')) 
                ? trim($this->observacion) 
                : null;

            // Actualizar datos generales
            $this->vivienda->codigo_vivienda = $this->codigo_vivienda;
            $this->vivienda->sector = $this->sector;
            $this->vivienda->propietario = $this->propietario;
            $this->vivienda->numero_familias = $this->numero_familias;
            $this->vivienda->etiqueta = $this->etiqueta;
            
            // ⭐ NUEVO: Campo observación
            $this->vivienda->observacion = $observacionFinal;
            
            // ⭐ CAMPOS DE INTERVENCIÓN
            $this->vivienda->en_intervencion = $this->en_intervencion;
            $this->vivienda->grupo_intervencion = $grupoFinal;

            // Combinar imágenes: existentes (no marcadas para borrar) + nuevas
            $finalImages = array_merge($this->existingImages, $newImagePaths);
            $this->vivienda->images_path = !empty($finalImages) ? array_values($finalImages) : null;

            $this->vivienda->save();

            // Eliminar imágenes marcadas
            foreach ($this->imagesToDelete as $path) {
                $cleanPath = $this->limpiarPath($path);
                if (Storage::disk('public')->exists($cleanPath)) {
                    Storage::disk('public')->delete($cleanPath);
                    Log::info('Imagen eliminada', ['path' => $cleanPath]);
                }
            }

            // Eliminar obras marcadas
            if (!empty($this->obrasToDelete)) {
                TablaObra::whereIn('id', $this->obrasToDelete)
                    ->where('id_vivienda', $this->vivienda->id)
                    ->delete();
            }

            // Actualizar/crear obras
            foreach ($this->obras as $index => $obraData) {
                if (empty($obraData['id_categoria']) || empty($obraData['id_actividad'])) {
                    continue;
                }

                $obraPayload = [
                    'id_categoria' => $obraData['id_categoria'],
                    'id_actividad' => $obraData['id_actividad'],
                    'estatus' => $obraData['estatus'] ?? 'por_iniciar',
                    'porcentaje_avance' => $obraData['porcentaje_avance'] ?? 0,
                    'observacion' => $obraData['observacion'] ?? null,
                    'orden' => $index + 1,
                    'user_id' => $user->id,
                ];

                if (!empty($obraData['id'])) {
                    // Actualizar obra existente
                    TablaObra::where('id', $obraData['id'])
                        ->where('id_vivienda', $this->vivienda->id)
                        ->update($obraPayload);
                } else {
                    // Crear nueva obra
                    $this->vivienda->obras()->create($obraPayload);
                }
            }

            // Recalcular avance total
            $this->vivienda->recalcularAvanceTotal();

            DB::commit();

            Log::info('Vivienda actualizada', [
                'vivienda_id' => $this->vivienda->id,
                'user_id' => $user->id,
                'codigo' => $this->codigo_vivienda,
                'en_intervencion' => $this->en_intervencion,
                'grupo_intervencion' => $grupoFinal,
                // ⭐ NUEVO: Registrar si la vivienda tiene observación
                'tiene_observacion' => !empty($observacionFinal),
                'images_final' => count($finalImages),
                'images_added' => count($newImagePaths),
                'images_deleted' => count($this->imagesToDelete),
                'obras_total' => count($this->obras),
                'obras_deleted' => count($this->obrasToDelete),
            ]);

            session()->flash('success', 'Vivienda actualizada correctamente.');
            
            return $this->redirect(route('viviendas.show', ['vivienda' => $this->vivienda->id]), navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();

            // Limpiar nuevas imágenes si hay error
            foreach ($newImagePaths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            Log::error('Error al actualizar vivienda', [
                'vivienda_id' => $this->vivienda->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            session()->flash('error', 'Error al actualizar la vivienda: ' . $e->getMessage());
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
        $gruposExistentes = Vivienda::whereNotNull('grupo_intervencion')
            ->where('grupo_intervencion', '!=', '')
            ->distinct()
            ->pluck('grupo_intervencion')
            ->sort()
            ->values()
            ->toArray();

        return view('livewire.viviendas.edit', [
            'categorias' => $categorias,
            'actividades' => $actividades,
            'gruposExistentes' => $gruposExistentes,
            // ⭐ Pasar la constante a la vista para mostrar el límite dinámicamente
            'maxImages' => Vivienda::MAX_IMAGES,
        ]);
    }
}
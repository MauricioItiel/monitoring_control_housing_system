<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Vivienda extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'viviendas';

    // ═══════════════════════════════════════════════════════════════
    // ⭐ CONSTANTES DE CLASE (Valores centralizados y mantenibles)
    // ═══════════════════════════════════════════════════════════════
    
    /**
     * Máximo de imágenes permitidas por vivienda.
     * Centralizar este valor evita tener que buscar y reemplazar
     * el número en múltiples lugares si en el futuro cambia.
     * 
     * Debe coincidir con el constraint de la base de datos:
     * viviendas_images_path_max_10_check
     */
    public const MAX_IMAGES = 10;

    // UUID como clave primaria
    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * ⭐ Indicar a Laravel que use el campo 'id' para Route Model Binding
     * Crítico cuando usas UUIDs como clave primaria
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    protected $fillable = [
        'codigo_vivienda',
        'sector',
        'propietario',
        'numero_familias',
        'etiqueta',
        'images_path',
        'qr_token',
        'avance_total',
        'user_id',
        'en_intervencion',       // ⭐ Campo de intervención
        'grupo_intervencion',    // ⭐ Campo de intervención
        'observacion',           // ⭐ NUEVO: Observaciones generales (texto libre)
    ];

    protected $casts = [
        'images_path' => 'array',
        'avance_total' => 'decimal:2',
        'numero_familias' => 'integer',
        'en_intervencion' => 'boolean', // ⭐ Garantiza que siempre sea true/false
    ];

    protected static function booted(): void
    {
        static::creating(function (Vivienda $vivienda) {
            if (empty($vivienda->qr_token)) {
                $vivienda->qr_token = (string) Str::uuid();
            }
        });

        static::saving(function (Vivienda $vivienda) {
            // ⭐ Usa la constante MAX_IMAGES para validar
            if ($vivienda->images_path && count($vivienda->images_path) > self::MAX_IMAGES) {
                throw new \Exception('Máximo ' . self::MAX_IMAGES . ' imágenes permitidas por vivienda.');
            }
        });
    }

    public function obras(): HasMany
    {
        return $this->hasMany(TablaObra::class, 'id_vivienda', 'id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fichasTecnicas(): HasMany
    {
        return $this->hasMany(FichaTecnicaVivienda::class, 'id_vivienda', 'id');
    }

    /**
     * ⭐ URL pública DINÁMICA de la vivienda
     * Apunta directamente a la vista pública de la vivienda (PERMANENTE)
     */
    public function urlPublica(): string
    {
        return route('viviendas.publica', $this->qr_token);
    }

    /**
     * URL del PDF de la última ficha técnica (opcional, histórico)
     */
    public function urlPdf(): ?string
    {
        $ultimaFicha = FichaTecnicaVivienda::deVivienda($this->id)
            ->recientes()
            ->first();

        return $ultimaFicha ? $ultimaFicha->urlDescarga() : null;
    }

    /**
     * Obtener la última ficha técnica generada (si existe)
     */
    public function ultimaFicha(): ?FichaTecnicaVivienda
    {
        return FichaTecnicaVivienda::deVivienda($this->id)
            ->recientes()
            ->first();
    }

    public function recalcularAvanceTotal(): void
    {
        $obras = $this->obras()
            ->where('estatus', '!=', 'n_a')
            ->get();

        if ($obras->isEmpty()) {
            $this->avance_total = 0;
            $this->saveQuietly();
            return;
        }

        $avance = $obras->avg('porcentaje_avance') ?? 0;
        $this->avance_total = round($avance, 2);
        $this->saveQuietly();
    }

    public function getEtiquetaColorHex(): string
    {
        return match($this->etiqueta) {
            'verde' => '#22c55e',
            'amarillo' => '#eab308',
            'rojo' => '#ef4444',
            'gris' => '#6b7280',
            'negro' => '#000000',
            'azul' => '#3b82f6',
            default => '#6b7280',
        };
    }

    public function getEtiquetaBadgeClass(): string
    {
        return match($this->etiqueta) {
            'verde' => 'bg-green-100 text-green-800 border-green-300',
            'amarillo' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'rojo' => 'bg-red-100 text-red-800 border-red-300',
            'gris' => 'bg-gray-100 text-gray-800 border-gray-300',
            'negro' => 'bg-black text-white border-gray-900',
            'azul' => 'bg-blue-100 text-blue-800 border-blue-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }

    /**
     * Agregar una imagen al array de imágenes de la vivienda.
     * 
     * ⭐ Usa la constante MAX_IMAGES para validar
     */
    public function agregarImagen(string $path): void
    {
        $images = $this->images_path ?? [];
        
        if (count($images) >= self::MAX_IMAGES) {
            throw new \Exception('Máximo ' . self::MAX_IMAGES . ' imágenes permitidas.');
        }

        $images[] = $path;
        $this->images_path = $images;
        $this->save();
    }

    public function eliminarImagen(string $path): void
    {
        $images = $this->images_path ?? [];
        $images = array_filter($images, fn($img) => $img !== $path);
        
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        $this->images_path = array_values($images);
        $this->save();
    }

    /**
     * ⭐ NUEVO: Verificar si la vivienda tiene observación registrada.
     * Útil para mostrar indicadores en listados o detalles.
     */
    public function tieneObservacion(): bool
    {
        return !empty(trim($this->observacion ?? ''));
    }

    // ═══════════════════════════════════════════════════════════════
    // SCOPES (Consultas reutilizables)
    // ═══════════════════════════════════════════════════════════════

    /**
     * ⭐ ACTUALIZADO: Scope de búsqueda que ahora incluye observaciones.
     * Permite encontrar viviendas por notas de campo, condiciones especiales, etc.
     */
    public function scopeBuscar($query, ?string $texto)
    {
        return $query->when($texto, function ($q) use ($texto) {
            $q->where(function ($qq) use ($texto) {
                $qq->where('codigo_vivienda', 'ilike', "%{$texto}%")
                   ->orWhere('sector', 'ilike', "%{$texto}%")
                   ->orWhere('propietario', 'ilike', "%{$texto}%")
                   ->orWhere('observacion', 'ilike', "%{$texto}%"); // ⭐ NUEVO
            });
        });
    }

    public function scopePorEtiqueta($query, ?string $etiqueta)
    {
        return $query->when($etiqueta, function ($q) use ($etiqueta) {
            $q->where('etiqueta', $etiqueta);
        });
    }

    public function scopeConObras($query)
    {
        return $query->with('obras');
    }

    // ⭐ SCOPES PARA ESTADÍSTICAS DE INTERVENCIÓN
    
    /**
     * Filtra viviendas que están (o no) en intervención
     */
    public function scopeEnIntervencion($query, bool $estado = true)
    {
        return $query->where('en_intervencion', $estado);
    }

    /**
     * Filtra viviendas por su grupo de intervención específico
     */
    public function scopePorGrupoIntervencion($query, ?string $grupo)
    {
        return $query->when($grupo, function ($q) use ($grupo) {
            $q->where('grupo_intervencion', $grupo);
        });
    }

    /**
     * ⭐ NUEVO: Filtra viviendas que tienen observación registrada.
     * Útil para reportes o filtrado avanzado.
     */
    public function scopeConObservacion($query)
    {
        return $query->whereNotNull('observacion')
                     ->where('observacion', '!=', '');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TablaObra extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tabla_obras';

    protected $fillable = [
        'id_vivienda',
        'id_categoria',
        'id_actividad',
        'estatus',
        'porcentaje_avance',
        'observacion',
        'orden',
        'user_id',
    ];

    protected $casts = [
        'porcentaje_avance' => 'decimal:2',
        'orden' => 'integer',
    ];

    // Eventos del modelo
    protected static function booted(): void
    {
        static::saving(function (TablaObra $obra) {
            // Forzar valores según estatus
            match($obra->estatus) {
                'culminado' => $obra->porcentaje_avance = 100,
                'por_iniciar' => $obra->porcentaje_avance = 0,
                'n_a' => $obra->porcentaje_avance = null,
                'en_desarrollo' => $obra->porcentaje_avance ??= 0,
                default => null,
            };
        });

        static::saved(function (TablaObra $obra) {
            // Recalcular avance total de la vivienda
            $obra->vivienda?->recalcularAvanceTotal();
        });

        static::deleted(function (TablaObra $obra) {
            // Recalcular avance total cuando se elimina una obra
            $obra->vivienda?->recalcularAvanceTotal();
        });

        static::restored(function (TablaObra $obra) {
            // Recalcular avance total cuando se restaura una obra
            $obra->vivienda?->recalcularAvanceTotal();
        });
    }

    // Relaciones
    public function vivienda(): BelongsTo
    {
        return $this->belongsTo(Vivienda::class, 'id_vivienda', 'id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaActividad::class, 'id_categoria');
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(ListadoActividad::class, 'id_actividad');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Métodos útiles
    public function getEstatusLabel(): string
    {
        return match($this->estatus) {
            'por_iniciar' => 'Por iniciar',
            'en_desarrollo' => 'En desarrollo',
            'culminado' => 'Culminado',
            'n_a' => 'N/A',
            default => 'Desconocido',
        };
    }

    public function getEstatusColorHex(): string
    {
        return match($this->estatus) {
            'por_iniciar' => '#ef4444',     // Rojo
            'en_desarrollo' => '#eab308',   // Amarillo
            'culminado' => '#22c55e',       // Verde
            'n_a' => '#ffffff',             // Blanco
            default => '#6b7280',
        };
    }

    public function getEstatusBadgeClass(): string
    {
        return match($this->estatus) {
            'por_iniciar' => 'bg-red-100 text-red-800 border-red-300',
            'en_desarrollo' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'culminado' => 'bg-green-100 text-green-800 border-green-300',
            'n_a' => 'bg-white text-gray-700 border-gray-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }

    // Scopes
    public function scopeDeVivienda($query, string $viviendaId)
    {
        return $query->where('id_vivienda', $viviendaId);
    }

    public function scopePorEstatus($query, ?string $estatus)
    {
        return $query->when($estatus, function ($q) use ($estatus) {
            $q->where('estatus', $estatus);
        });
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('orden')->orderBy('id');
    }

    public function scopeConCategoriaYActividad($query)
    {
        return $query->with(['categoria', 'actividad']);
    }
}
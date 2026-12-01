<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class FichaTecnicaVivienda extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fichas_tecnicas_viviendas';

    protected $fillable = [
        'codigo_ficha',
        'id_vivienda',
        'fecha_generacion',
        'datos_snapshot',
        'hash_validacion',
        'qr_token',
        'user_id',
    ];

    protected $casts = [
        'fecha_generacion' => 'datetime',
        'datos_snapshot' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (FichaTecnicaVivienda $ficha) {
            if (empty($ficha->qr_token)) {
                $ficha->qr_token = (string) Str::uuid();
            }
        });
    }

    // ═══════════════════════════════════════════════════════════════
    // RELACIONES
    // ═══════════════════════════════════════════════════════════════
    public function vivienda(): BelongsTo
    {
        return $this->belongsTo(Vivienda::class, 'id_vivienda', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ═══════════════════════════════════════════════════════════════
    // MÉTODOS DE UTILIDAD
    // ═══════════════════════════════════════════════════════════════
    public function esValida(): bool
    {
        $hashCalculado = self::generarHash($this->datos_snapshot, $this->codigo_ficha);
        return $hashCalculado === $this->hash_validacion;
    }

    public function urlPublica(): string
    {
        return route('fichas-tecnicas.public', $this->qr_token);
    }

    public function urlDescarga(): string
    {
        return route('fichas-tecnicas.download', $this->id);
    }

    public function urlDetalle(): string
    {
        return route('fichas-tecnicas.show', ['ficha' => $this->id]);
    }

    public static function generarCodigoCorrelativo(): string
    {
        $fecha = now()->format('Ymd');
        $prefijo = "FICHA-VIV:{$fecha}-";
        
        $ultimoCodigo = self::where('codigo_ficha', 'like', $prefijo . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($ultimoCodigo) {
            $partes = explode('-', $ultimoCodigo->codigo_ficha);
            $numero = (int)end($partes) + 1;
        } else {
            $numero = 1;
        }

        return $prefijo . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

    public static function generarHash(array $datos, string $codigo): string
    {
        $dataString = json_encode($datos) . $codigo . config('app.key');
        return hash('sha256', $dataString);
    }

    public static function crearSnapshot(Vivienda $vivienda): array
    {
        $vivienda->load(['obras.categoria', 'obras.actividad', 'usuario']);

        $obras = $vivienda->obras
            ->sortBy('orden')
            ->map(function ($obra) {
                return [
                    'categoria' => $obra->categoria->nombre_categoria ?? 'Sin categoría',
                    'actividad' => $obra->actividad->nombre_actividad ?? 'Sin actividad',
                    'estatus' => $obra->estatus,
                    'porcentaje_avance' => $obra->porcentaje_avance,
                    'observacion' => $obra->observacion,
                ];
            })
            ->values()
            ->toArray();

        return [
            'vivienda' => [
                'codigo_vivienda' => $vivienda->codigo_vivienda,
                'sector' => $vivienda->sector,
                'propietario' => $vivienda->propietario,
                'numero_familias' => $vivienda->numero_familias,
                'etiqueta' => $vivienda->etiqueta,
                'avance_total' => $vivienda->avance_total,
                'images_path' => $vivienda->images_path ?? [],
            ],
            'obras' => $obras,
            'auditoria' => [
                'creado_por' => $vivienda->usuario->name ?? 'N/A',
                'fecha_creacion' => $vivienda->created_at?->format('d/m/Y H:i') ?? 'N/A',
                'ultima_actualizacion' => $vivienda->updated_at?->format('d/m/Y H:i') ?? 'N/A',
            ],
        ];
    }

    public static function generarDesdeVivienda(Vivienda $vivienda, User $user): self
    {
        $codigo = self::generarCodigoCorrelativo();
        $snapshot = self::crearSnapshot($vivienda);
        $hash = self::generarHash($snapshot, $codigo);

        return self::create([
            'codigo_ficha' => $codigo,
            'id_vivienda' => $vivienda->id,
            'fecha_generacion' => now(),
            'datos_snapshot' => $snapshot,
            'hash_validacion' => $hash,
            'user_id' => $user->id,
        ]);
    }

    public function getNumeroSecuencialAttribute(): int
    {
        $partes = explode('-', $this->codigo_ficha);
        return (int)end($partes);
    }

    // ═══════════════════════════════════════════════════════════════
    // SCOPES
    // ═══════════════════════════════════════════════════════════════
    public function scopeDeVivienda($query, ?string $viviendaId)
    {
        if (empty($viviendaId)) {
            return $query->whereRaw('1 = 0');
        }
        return $query->where('id_vivienda', $viviendaId);
    }

    public function scopeRecientes($query)
    {
        return $query->orderBy('fecha_generacion', 'desc');
    }

    /**
     * ⭐ NUEVO: Búsqueda por código de ficha o datos de la vivienda
     */
    public function scopeBuscar($query, ?string $texto)
    {
        if (empty($texto)) {
            return $query;
        }

        return $query->where(function ($q) use ($texto) {
            $q->where('codigo_ficha', 'ilike', "%{$texto}%")
              ->orWhereHas('vivienda', function ($q2) use ($texto) {
                  $q2->where('codigo_vivienda', 'ilike', "%{$texto}%")
                     ->orWhere('propietario', 'ilike', "%{$texto}%")
                     ->orWhere('sector', 'ilike', "%{$texto}%");
              });
        });
    }

    /**
     * ⭐ NUEVO: Filtrar por fecha desde
     */
    public function scopeDesdeFecha($query, ?string $fecha)
    {
        if (empty($fecha)) {
            return $query;
        }
        return $query->whereDate('fecha_generacion', '>=', $fecha);
    }

    /**
     * ⭐ NUEVO: Filtrar por fecha hasta
     */
    public function scopeHastaFecha($query, ?string $fecha)
    {
        if (empty($fecha)) {
            return $query;
        }
        return $query->whereDate('fecha_generacion', '<=', $fecha);
    }
}
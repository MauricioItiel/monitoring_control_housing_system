<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ListadoActividad extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'listado_actividades';

    protected $fillable = [
        'id_categoria',
        'nombre_actividad',
        'user_id',
    ];

    // Relaciones
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaActividad::class, 'id_categoria');
    }

    public function obras(): HasMany
    {
        return $this->hasMany(TablaObra::class, 'id_actividad');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes
    public function scopeDeCategoria($query, int $categoriaId)
    {
        return $query->where('id_categoria', $categoriaId);
    }

    public function scopeBuscar($query, ?string $texto)
    {
        return $query->when($texto, function ($q) use ($texto) {
            $q->where('nombre_actividad', 'ilike', "%{$texto}%");
        });
    }
}
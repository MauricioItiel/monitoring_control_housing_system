<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CategoriaActividad extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'categoria_actividades';

    protected $fillable = [
        'nombre_categoria',
        'user_id',
    ];

    // Relaciones
    public function actividades(): HasMany
    {
        return $this->hasMany(ListadoActividad::class, 'id_categoria');
    }

    public function obras(): HasMany
    {
        return $this->hasMany(TablaObra::class, 'id_categoria');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes útiles
    public function scopeConActividades($query)
    {
        return $query->withCount('actividades');
    }

    public function scopeBuscar($query, ?string $texto)
    {
        return $query->when($texto, function ($q) use ($texto) {
            $q->where('nombre_categoria', 'ilike', "%{$texto}%");
        });
    }
}
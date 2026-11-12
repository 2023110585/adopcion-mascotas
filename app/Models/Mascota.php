<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mascota extends Model
{
    protected $table = 'mascotas';

    protected $fillable = [
        'nombre', 'especie', 'raza', 'edad_meses', 'sexo', 'tamano', 'estado', 'descripcion',
    ];

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class);
    }

    /** Solo mascotas que se pueden adoptar. */
    public function scopeDisponibles(Builder $query): Builder
    {
        return $query->where('estado', 'Disponible');
    }

    /** Filtros del catálogo (RF08): especie y búsqueda por nombre o raza. */
    public function scopeFiltrar(Builder $query, ?string $especie, ?string $buscar): Builder
    {
        return $query
            ->when($especie, fn (Builder $q) => $q->where('especie', $especie))
            ->when($buscar, fn (Builder $q) => $q->where(function (Builder $q2) use ($buscar) {
                $q2->where('nombre', 'like', "%{$buscar}%")
                   ->orWhere('raza', 'like', "%{$buscar}%");
            }));
    }

    /** Edad legible: "8 meses", "2 años". */
    public function getEdadTextoAttribute(): string
    {
        if ($this->edad_meses < 12) {
            return $this->edad_meses.' '.($this->edad_meses === 1 ? 'mes' : 'meses');
        }
        $anios = intdiv($this->edad_meses, 12);

        return $anios.' '.($anios === 1 ? 'año' : 'años');
    }
}

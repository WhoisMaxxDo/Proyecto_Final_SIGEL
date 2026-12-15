<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    public const ESTADOS = ['disponible', 'mantenimiento', 'baja'];

    protected $table = 'equipos';

    public $timestamps = false;

    protected $fillable = ['categoria_id', 'codigo', 'nombre', 'estado'];

    protected function casts(): array
    {
        return [
            'categoria_id' => 'integer',
            'version' => 'integer',
            'creado_en' => 'datetime',
            'eliminado_en' => 'datetime',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(EquipoImagen::class, 'equipo_id');
    }
}

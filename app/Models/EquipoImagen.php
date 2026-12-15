<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoImagen extends Model
{
    protected $table = 'equipo_imagenes';

    public $timestamps = false;

    protected $fillable = ['equipo_id', 'nombre_archivo', 'mime'];

    protected function casts(): array
    {
        return [
            'equipo_id' => 'integer',
            'creado_en' => 'datetime',
        ];
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }
}

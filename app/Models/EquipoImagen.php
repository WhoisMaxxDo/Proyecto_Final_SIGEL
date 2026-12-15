<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoImagen extends Model
{
    /**
     * Tipos de contenido permitidos y sus extensiones. La primera es la
     * que se usa al guardar el archivo.
     */
    public const PERMITIDOS = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/webp' => ['webp'],
    ];

    public const CARPETA = 'equipos';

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

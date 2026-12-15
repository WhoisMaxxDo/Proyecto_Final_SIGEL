<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $table = 'categorias';

    public $timestamps = false;

    protected $fillable = ['nombre', 'dias_max_prestamo'];

    protected function casts(): array
    {
        return [
            'dias_max_prestamo' => 'integer',
            'creado_en' => 'datetime',
            'eliminado_en' => 'datetime',
        ];
    }

    /**
     * Preparada para cuando exista el modelo Equipo; no se usa todavia.
     */
    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'categoria_id');
    }
}

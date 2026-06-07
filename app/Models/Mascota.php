<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $table = 'mascotas';

    protected $fillable = [
        'nombre', 'especie', 'raza', 'edad', 'tamano', 'sexo',
        'descripcion', 'estado', 'foto', 'estado_salud', 'vacunado', 'esterilizado',
    ];

    protected $casts = [
        'vacunado' => 'boolean',
        'esterilizado' => 'boolean',
    ];

    public function adopciones()
    {
        return $this->hasMany(Adopcion::class);
    }

    public function historial()
    {
        return $this->hasMany(HistorialMascota::class);
    }
}

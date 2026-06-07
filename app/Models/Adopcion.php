<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adopcion extends Model
{
    protected $table = 'adopciones';

    protected $fillable = [
        'user_id', 'mascota_id', 'estado', 'motivo', 'observaciones',
        'tiene_espacio', 'tiene_otros_animales', 'experiencia_previa',
    ];

    protected $casts = [
        'tiene_espacio' => 'boolean',
        'tiene_otros_animales' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }
}

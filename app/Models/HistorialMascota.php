<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialMascota extends Model
{
    protected $table = 'historial_mascotas';

    protected $fillable = [
        'mascota_id', 'user_id', 'tipo', 'titulo', 'descripcion', 'fecha',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }

    public function responsable()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

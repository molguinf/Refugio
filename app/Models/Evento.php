<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'titulo', 'descripcion', 'fecha', 'hora', 'lugar',
        'cupos', 'imagen', 'estado', 'user_id',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function organizador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function participantes()
    {
        return $this->belongsToMany(User::class, 'evento_usuario');
    }
}

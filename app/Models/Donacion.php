<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    protected $table = 'donaciones';

    protected $fillable = [
        'user_id', 'monto', 'tipo', 'descripcion', 'anonima',
        'nombre_donante', 'metodo_pago', 'comprobante',
    ];

    protected $casts = [
        'anonima' => 'boolean',
        'monto' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

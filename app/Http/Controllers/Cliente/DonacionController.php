<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Donacion;
use Illuminate\Http\Request;

class DonacionController extends Controller
{
    public function create()
    {
        return view('cliente.donaciones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'monto' => 'required|numeric|min:1',
            'nombre_donante' => 'nullable|string|max:100',
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,otro',
            'anonima' => 'boolean',
        ]);

        Donacion::create([
            'user_id' => auth()->id() ?? null,
            'monto' => $request->monto,
            'tipo' => 'monetaria',
            'nombre_donante' => $request->boolean('anonima') ? null : $request->nombre_donante,
            'metodo_pago' => $request->metodo_pago,
            'anonima' => $request->boolean('anonima'),
        ]);

        return redirect()->route('home')->with('success', '¡Gracias por tu donación! Hace una gran diferencia.');
    }
}

<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    public function index(Request $request)
    {
        $mascotas = Mascota::where('estado', 'disponible')
            ->when($request->especie, fn($q) => $q->where('especie', $request->especie))
            ->when($request->edad, fn($q) => $q->where('edad', $request->edad))
            ->when($request->tamano, fn($q) => $q->where('tamano', $request->tamano))
            ->when($request->buscar, fn($q) => $q->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->paginate(12);

        return view('cliente.mascotas.index', compact('mascotas'));
    }

    public function show(Mascota $mascota)
    {
        return view('cliente.mascotas.show', compact('mascota'));
    }
}

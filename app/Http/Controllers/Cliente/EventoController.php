<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::where('estado', 'activo')
            ->where('fecha', '>=', now())
            ->orderBy('fecha')
            ->paginate(9);

        return view('cliente.eventos.index', compact('eventos'));
    }

    public function show(Evento $evento)
    {
        $evento->load('participantes');
        $inscrito = auth()->check() && $evento->participantes->contains(auth()->id());
        return view('cliente.eventos.show', compact('evento', 'inscrito'));
    }

    public function inscribirse(Evento $evento)
    {
        if ($evento->cupos && $evento->participantes()->count() >= $evento->cupos) {
            return back()->with('error', 'Lo sentimos, este evento ya no tiene cupos disponibles.');
        }

        $evento->participantes()->syncWithoutDetaching([auth()->id()]);

        return back()->with('success', '¡Te has inscrito al evento exitosamente!');
    }
}

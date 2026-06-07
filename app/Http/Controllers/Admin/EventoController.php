<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::with('organizador')->latest('fecha')->paginate(10);
        return view('admin.eventos.index', compact('eventos'));
    }

    public function create()
    {
        return view('admin.eventos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'fecha' => 'required|date',
            'hora' => 'nullable|date_format:H:i',
            'lugar' => 'nullable|string|max:200',
            'cupos' => 'nullable|integer|min:1',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            $validated['imagen'] = $request->file('imagen')->store('eventos', 'public');
        }

        $validated['user_id'] = auth()->id();
        Evento::create($validated);

        return redirect()->route('admin.eventos.index')->with('success', 'Evento creado.');
    }

    public function show(Evento $evento)
    {
        $evento->load('participantes');
        return view('admin.eventos.show', compact('evento'));
    }

    public function edit(Evento $evento)
    {
        return view('admin.eventos.edit', compact('evento'));
    }

    public function update(Request $request, Evento $evento)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'fecha' => 'required|date',
            'hora' => 'nullable|date_format:H:i',
            'lugar' => 'nullable|string|max:200',
            'cupos' => 'nullable|integer|min:1',
            'estado' => 'required|in:activo,cancelado,finalizado',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            if ($evento->imagen) Storage::disk('public')->delete($evento->imagen);
            $validated['imagen'] = $request->file('imagen')->store('eventos', 'public');
        }

        $evento->update($validated);

        return redirect()->route('admin.eventos.show', $evento)->with('success', 'Evento actualizado.');
    }

    public function destroy(Evento $evento)
    {
        if ($evento->imagen) Storage::disk('public')->delete($evento->imagen);
        $evento->delete();
        return redirect()->route('admin.eventos.index')->with('success', 'Evento eliminado.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\HistorialMascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MascotaController extends Controller
{
    public function index()
    {
        $mascotas = Mascota::latest()->paginate(12);
        return view('admin.mascotas.index', compact('mascotas'));
    }

    public function create()
    {
        return view('admin.mascotas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:perro,gato,conejo,ave,otro',
            'raza' => 'nullable|string|max:100',
            'edad' => 'required|in:cachorro,joven,adulto,senior',
            'tamano' => 'nullable|in:pequeno,mediano,grande',
            'sexo' => 'required|in:macho,hembra',
            'descripcion' => 'nullable|string',
            'estado_salud' => 'nullable|string',
            'vacunado' => 'boolean',
            'esterilizado' => 'boolean',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mascotas', 'public');
        }

        $validated['vacunado'] = $request->boolean('vacunado');
        $validated['esterilizado'] = $request->boolean('esterilizado');

        $mascota = Mascota::create($validated);

        HistorialMascota::create([
            'mascota_id' => $mascota->id,
            'user_id' => auth()->id(),
            'tipo' => 'ingreso',
            'titulo' => 'Ingreso al refugio',
            'descripcion' => 'La mascota fue registrada en el sistema.',
            'fecha' => now(),
        ]);

        return redirect()->route('admin.mascotas.index')->with('success', 'Mascota registrada exitosamente.');
    }

    public function show(Mascota $mascota)
    {
        $historial = $mascota->historial()->with('responsable')->latest('fecha')->get();
        return view('admin.mascotas.show', compact('mascota', 'historial'));
    }

    public function edit(Mascota $mascota)
    {
        return view('admin.mascotas.edit', compact('mascota'));
    }

    public function update(Request $request, Mascota $mascota)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:perro,gato,conejo,ave,otro',
            'raza' => 'nullable|string|max:100',
            'edad' => 'required|in:cachorro,joven,adulto,senior',
            'tamano' => 'nullable|in:pequeno,mediano,grande',
            'sexo' => 'required|in:macho,hembra',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:disponible,en_proceso,adoptado,no_disponible',
            'estado_salud' => 'nullable|string',
            'vacunado' => 'boolean',
            'esterilizado' => 'boolean',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($mascota->foto) Storage::disk('public')->delete($mascota->foto);
            $validated['foto'] = $request->file('foto')->store('mascotas', 'public');
        }

        $validated['vacunado'] = $request->boolean('vacunado');
        $validated['esterilizado'] = $request->boolean('esterilizado');

        $mascota->update($validated);

        return redirect()->route('admin.mascotas.show', $mascota)->with('success', 'Mascota actualizada correctamente.');
    }

    public function destroy(Mascota $mascota)
    {
        if ($mascota->foto) Storage::disk('public')->delete($mascota->foto);
        $mascota->delete();
        return redirect()->route('admin.mascotas.index')->with('success', 'Mascota eliminada.');
    }
}

<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Adopcion;
use App\Models\Mascota;
use Illuminate\Http\Request;

class AdopcionController extends Controller
{
    public function create(Mascota $mascota)
    {
        if ($mascota->estado !== 'disponible') {
            return back()->with('error', 'Esta mascota ya no está disponible para adopción.');
        }

        $yaPostulado = Adopcion::where('user_id', auth()->id())
            ->where('mascota_id', $mascota->id)
            ->whereIn('estado', ['pendiente', 'aprobada'])
            ->exists();

        if ($yaPostulado) {
            return back()->with('error', 'Ya tienes una solicitud activa para esta mascota.');
        }

        return view('cliente.adopciones.create', compact('mascota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'motivo' => 'required|string|min:50',
            'tiene_espacio' => 'boolean',
            'tiene_otros_animales' => 'boolean',
            'experiencia_previa' => 'nullable|string',
        ]);

        $mascota = Mascota::findOrFail($request->mascota_id);

        Adopcion::create([
            'user_id' => auth()->id(),
            'mascota_id' => $request->mascota_id,
            'motivo' => $request->motivo,
            'tiene_espacio' => $request->boolean('tiene_espacio'),
            'tiene_otros_animales' => $request->boolean('tiene_otros_animales'),
            'experiencia_previa' => $request->experiencia_previa,
        ]);

        $mascota->update(['estado' => 'en_proceso']);

        return redirect()->route('cliente.adopciones.mis')->with('success', '¡Solicitud enviada! Te avisaremos cuando sea revisada.');
    }

    public function misAdopciones()
    {
        $adopciones = Adopcion::with('mascota')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('cliente.adopciones.mis', compact('adopciones'));
    }
}

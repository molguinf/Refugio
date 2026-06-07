<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopcion;
use App\Models\Mascota;
use App\Models\HistorialMascota;
use App\Models\Notificacion;
use Illuminate\Http\Request;

class AdopcionController extends Controller
{
    public function index()
    {
        $adopciones = Adopcion::with(['user', 'mascota'])
            ->latest()
            ->paginate(15);
        return view('admin.adopciones.index', compact('adopciones'));
    }

    public function create() { return redirect()->route('admin.adopciones.index'); }
    public function store(Request $request) { return redirect()->route('admin.adopciones.index'); }

    public function show($adopcion)
    {
        $adopcion = Adopcion::with(['user', 'mascota'])->findOrFail($adopcion);
        return view('admin.adopciones.show', compact('adopcion'));
    }

    public function edit($adopcion)
    {
        $adopcion = Adopcion::with(['user', 'mascota'])->findOrFail($adopcion);
        return view('admin.adopciones.edit', compact('adopcion'));
    }

    public function update(Request $request, $adopcion)
    {
        $adopcion = Adopcion::with(['user', 'mascota'])->findOrFail($adopcion);

        $request->validate([
            'estado' => 'required|in:pendiente,aprobada,rechazada,cancelada',
            'observaciones' => 'nullable|string',
        ]);

        $adopcion->update([
            'estado' => $request->estado,
            'observaciones' => $request->observaciones,
        ]);

        if ($request->estado === 'aprobada') {
            $adopcion->mascota?->update(['estado' => 'adoptado']);
            HistorialMascota::create([
                'mascota_id' => $adopcion->mascota_id,
                'user_id' => auth()->id(),
                'tipo' => 'adopcion',
                'titulo' => 'Adopción aprobada',
                'descripcion' => 'Adoptado por ' . ($adopcion->user?->name ?? 'usuario no disponible') . '.',
                'fecha' => now(),
            ]);
        } elseif ($request->estado === 'rechazada' && $adopcion->mascota?->estado === 'en_proceso') {
            $adopcion->mascota->update(['estado' => 'disponible']);
        }

        Notificacion::create([
            'user_id' => $adopcion->user_id,
            'titulo' => 'Actualización de tu solicitud de adopción',
            'mensaje' => 'Tu solicitud para adoptar a ' . ($adopcion->mascota?->nombre ?? 'la mascota solicitada') . " ha sido {$request->estado}.",
            'tipo' => 'adopcion',
        ]);

        return redirect()->route('admin.adopciones.show', $adopcion)->with('success', 'Solicitud actualizada.');
    }

    public function destroy($adopcion)
    {
        $adopcion = Adopcion::findOrFail($adopcion);
        $adopcion->delete();
        return redirect()->route('admin.adopciones.index')->with('success', 'Solicitud eliminada.');
    }
}

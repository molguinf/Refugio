<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Notificacion;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function index()
    {
        $notificaciones = Notificacion::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        Notificacion::where('user_id', auth()->id())->where('leida', false)->update(['leida' => true]);

        return view('cliente.perfil.index', compact('notificaciones'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
        ]);

        auth()->user()->update($request->only(['name', 'telefono', 'direccion']));

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
}

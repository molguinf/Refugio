<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donacion;
use Illuminate\Http\Request;

class DonacionController extends Controller
{
    public function index()
    {
        $donaciones = Donacion::with('user')->latest()->paginate(15);
        $total = Donacion::sum('monto');
        return view('admin.donaciones.index', compact('donaciones', 'total'));
    }

    public function create()
    {
        return view('admin.donaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'monto' => 'required|numeric|min:1',
            'tipo' => 'required|in:monetaria,especie',
            'descripcion' => 'nullable|string|max:255',
            'nombre_donante' => 'nullable|string|max:100',
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,otro',
            'anonima' => 'boolean',
        ]);

        $validated['anonima'] = $request->boolean('anonima');

        Donacion::create($validated);

        return redirect()->route('admin.donaciones.index')->with('success', 'Donación registrada.');
    }

    public function show($donacion)
    {
        $donacion = Donacion::with('user')->findOrFail($donacion);
        return view('admin.donaciones.show', compact('donacion'));
    }

    public function edit($donacion)
    {
        $donacion = Donacion::with('user')->findOrFail($donacion);
        return view('admin.donaciones.edit', compact('donacion'));
    }

    public function update(Request $request, $donacion)
    {
        $donacion = Donacion::findOrFail($donacion);

        $validated = $request->validate([
            'monto' => 'required|numeric|min:1',
            'tipo' => 'required|in:monetaria,especie',
            'descripcion' => 'nullable|string|max:255',
            'nombre_donante' => 'nullable|string|max:100',
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,otro',
            'anonima' => 'boolean',
        ]);

        $validated['anonima'] = $request->boolean('anonima');
        $donacion->update($validated);

        return redirect()->route('admin.donaciones.index')->with('success', 'Donación actualizada.');
    }

    public function destroy($donacion)
    {
        $donacion = Donacion::findOrFail($donacion);
        $donacion->delete();
        return redirect()->route('admin.donaciones.index')->with('success', 'Donación eliminada.');
    }
}

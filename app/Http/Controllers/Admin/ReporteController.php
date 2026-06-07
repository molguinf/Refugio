<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopcion;
use App\Models\Donacion;
use App\Models\Mascota;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
    {
        return view('admin.reportes.index');
    }

    public function mascotas(Request $request)
    {
        $mascotas = Mascota::query()
            ->when($request->estado, fn($q) => $q->where('estado', $request->estado))
            ->when($request->especie, fn($q) => $q->where('especie', $request->especie))
            ->get();

        return view('admin.reportes.mascotas', compact('mascotas'));
    }

    public function adopciones(Request $request)
    {
        $adopciones = Adopcion::with(['user', 'mascota'])
            ->when($request->estado, fn($q) => $q->where('estado', $request->estado))
            ->when($request->desde, fn($q) => $q->whereDate('created_at', '>=', $request->desde))
            ->when($request->hasta, fn($q) => $q->whereDate('created_at', '<=', $request->hasta))
            ->get();

        return view('admin.reportes.adopciones', compact('adopciones'));
    }

    public function donaciones(Request $request)
    {
        $donaciones = Donacion::with('user')
            ->when($request->desde, fn($q) => $q->whereDate('created_at', '>=', $request->desde))
            ->when($request->hasta, fn($q) => $q->whereDate('created_at', '<=', $request->hasta))
            ->get();

        $total = $donaciones->sum('monto');

        return view('admin.reportes.donaciones', compact('donaciones', 'total'));
    }
}

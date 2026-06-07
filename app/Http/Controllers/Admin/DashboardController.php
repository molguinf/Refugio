<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\Adopcion;
use App\Models\Donacion;
use App\Models\Evento;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'mascotas_disponibles' => Mascota::where('estado', 'disponible')->count(),
            'adopciones_pendientes' => Adopcion::where('estado', 'pendiente')->count(),
            'adopciones_aprobadas' => Adopcion::where('estado', 'aprobada')->count(),
            'donaciones_mes' => Donacion::whereMonth('created_at', now()->month)->sum('monto'),
            'total_usuarios' => User::where('rol', 'cliente')->count(),
            'eventos_activos' => Evento::where('estado', 'activo')->where('fecha', '>=', now())->count(),
        ];

        $adopciones_recientes = Adopcion::with(['user', 'mascota'])->latest()->take(5)->get();
        $mascotas_recientes = Mascota::latest()->take(6)->get();

        $donaciones_por_mes = Donacion::selectRaw('MONTH(created_at) as mes, SUM(monto) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return view('admin.dashboard', compact('stats', 'adopciones_recientes', 'mascotas_recientes', 'donaciones_por_mes'));
    }
}

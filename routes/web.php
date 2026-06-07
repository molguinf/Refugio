<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Cliente;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Redirige /dashboard según el rol
Route::get('/dashboard', function () {
    $rol = auth()->user()->rol;
    if ($rol === 'admin' || $rol === 'empleado') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('cliente.mascotas.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// ───────────────────────────── PANEL ADMIN / EMPLEADO ─────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'role:admin,empleado'])->group(function () {

    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('mascotas', Admin\MascotaController::class);
    Route::resource('adopciones', Admin\AdopcionController::class)
        ->parameters(['adopciones' => 'adopcion']);
    Route::resource('donaciones', Admin\DonacionController::class)
        ->parameters(['donaciones' => 'donacion']);
    Route::resource('eventos', Admin\EventoController::class);

    // Solo admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('usuarios', Admin\UserController::class);
        Route::get('reportes', [Admin\ReporteController::class, 'index'])->name('reportes.index');
        Route::get('reportes/mascotas', [Admin\ReporteController::class, 'mascotas'])->name('reportes.mascotas');
        Route::get('reportes/adopciones', [Admin\ReporteController::class, 'adopciones'])->name('reportes.adopciones');
        Route::get('reportes/donaciones', [Admin\ReporteController::class, 'donaciones'])->name('reportes.donaciones');
    });
});

// ───────────────────────────── ÁREA CLIENTE ─────────────────────────────
Route::prefix('catalogo')->name('cliente.')->group(function () {
    Route::get('mascotas', [Cliente\MascotaController::class, 'index'])->name('mascotas.index');
    Route::get('mascotas/{mascota}', [Cliente\MascotaController::class, 'show'])->name('mascotas.show');
    Route::get('eventos', [Cliente\EventoController::class, 'index'])->name('eventos.index');
    Route::get('eventos/{evento}', [Cliente\EventoController::class, 'show'])->name('eventos.show');
    Route::get('donaciones/nueva', [Cliente\DonacionController::class, 'create'])->name('donaciones.create');
    Route::post('donaciones', [Cliente\DonacionController::class, 'store'])->name('donaciones.store');

    // Requieren login
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('adopciones/solicitar/{mascota}', [Cliente\AdopcionController::class, 'create'])->name('adopciones.create');
        Route::post('adopciones', [Cliente\AdopcionController::class, 'store'])->name('adopciones.store');
        Route::get('mis-adopciones', [Cliente\AdopcionController::class, 'misAdopciones'])->name('adopciones.mis');
        Route::post('eventos/{evento}/inscribirse', [Cliente\EventoController::class, 'inscribirse'])->name('eventos.inscribirse');
        Route::get('perfil', [Cliente\PerfilController::class, 'index'])->name('perfil.index');
        Route::put('perfil', [Cliente\PerfilController::class, 'update'])->name('perfil.update');
    });
});

// Breeze profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

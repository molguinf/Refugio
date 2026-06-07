@extends('layouts.admin')
@section('title','Solicitud #' . $adopcion->id)
@section('page-title','Detalle de Solicitud')

@section('content')
<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Datos del solicitante</h6>
                <p><strong>Nombre:</strong> {{ $adopcion->user?->name ?? 'Usuario no disponible' }}</p>
                <p><strong>Email:</strong> {{ $adopcion->user?->email ?? '---' }}</p>
                <p><strong>Teléfono:</strong> {{ $adopcion->user?->telefono ?? '---' }}</p>
                <p><strong>Dirección:</strong> {{ $adopcion->user?->direccion ?? '---' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Mascota solicitada</h6>
                <p><strong>Nombre:</strong> {{ $adopcion->mascota?->nombre ?? 'Mascota no disponible' }}</p>
                <p><strong>Especie:</strong> {{ $adopcion->mascota?->especie ? ucfirst($adopcion->mascota->especie) : '---' }}</p>
                <p><strong>Edad:</strong> {{ $adopcion->mascota?->edad ? ucfirst($adopcion->mascota->edad) : '---' }}</p>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Formulario de adopción</h6>
                <p><strong>Motivo:</strong> {{ $adopcion->motivo }}</p>
                <p><strong>¿Tiene espacio?</strong> {{ $adopcion->tiene_espacio ? 'Sí' : 'No' }}</p>
                <p><strong>¿Tiene otros animales?</strong> {{ $adopcion->tiene_otros_animales ? 'Sí' : 'No' }}</p>
                <p><strong>Experiencia previa:</strong> {{ $adopcion->experiencia_previa ?? '—' }}</p>
                @if($adopcion->observaciones)
                    <p><strong>Observaciones del administrador:</strong> {{ $adopcion->observaciones }}</p>
                @endif
                <div class="mt-3">
                    Estado actual:
                    <span class="badge fs-6 bg-{{ $adopcion->estado === 'pendiente' ? 'warning text-dark' : ($adopcion->estado === 'aprobada' ? 'success' : 'danger') }}">
                        {{ ucfirst($adopcion->estado) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

@if($adopcion->estado === 'pendiente')
<div class="card shadow-sm mt-4" style="max-width:500px">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Actualizar estado</h6>
        <form action="{{ route('admin.adopciones.update', $adopcion->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="pendiente">Pendiente</option>
                    <option value="aprobada">Aprobar</option>
                    <option value="rechazada">Rechazar</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Guardar decisión</button>
        </form>
    </div>
</div>
@endif
<div class="mt-3">
    <a href="{{ route('admin.adopciones.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>
@endsection

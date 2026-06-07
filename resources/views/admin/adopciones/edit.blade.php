@extends('layouts.admin')
@section('title','Editar Solicitud')
@section('page-title','Editar Solicitud de Adopción')

@section('content')
<div class="card shadow-sm" style="max-width:500px">
    <div class="card-body">
        <p><strong>Mascota:</strong> {{ $adopcion->mascota?->nombre ?? 'Mascota no disponible' }}</p>
        <p><strong>Solicitante:</strong> {{ $adopcion->user?->name ?? 'Usuario no disponible' }}</p>
        <form action="{{ route('admin.adopciones.update', $adopcion->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    @foreach(['pendiente','aprobada','rechazada','cancelada'] as $s)
                        <option value="{{ $s }}" {{ $adopcion->estado === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="3">{{ $adopcion->observaciones }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('admin.adopciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

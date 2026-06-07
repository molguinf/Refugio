@extends('layouts.admin')
@section('title','Adopciones')
@section('page-title','Gestión de Adopciones')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between">
        <h6 class="fw-bold mb-0">Solicitudes de Adopción</h6>
        <small class="text-muted">{{ $adopciones->total() }} solicitudes</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Solicitante</th><th>Mascota</th><th>Estado</th><th>Fecha</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($adopciones as $a)
                <tr>
                    <td class="text-muted small">{{ $a->id }}</td>
                    <td>{{ $a->user?->name ?? '---' }}</td>
                    <td class="fw-semibold">{{ $a->mascota?->nombre ?? '---' }}</td>
                    <td>
                        <span class="badge bg-{{ $a->estado === 'pendiente' ? 'warning text-dark' : ($a->estado === 'aprobada' ? 'success' : ($a->estado === 'rechazada' ? 'danger' : 'secondary')) }}">
                            {{ ucfirst($a->estado) }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $a->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.adopciones.show', $a->id) }}" class="btn btn-sm btn-outline-info me-1">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if($a->estado === 'pendiente')
                        <a href="{{ route('admin.adopciones.edit', $a->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay solicitudes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $adopciones->links() }}</div>
</div>
@endsection

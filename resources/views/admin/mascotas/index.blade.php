@extends('layouts.admin')

@section('title', 'Mascotas')
@section('page-title', 'Gestión de Mascotas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Mascotas</h5>
        <small class="text-muted">{{ $mascotas->total() }} registros</small>
    </div>
    <a href="{{ route('admin.mascotas.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Nueva mascota
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Edad</th>
                    <th>Estado</th>
                    <th>Vacunado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mascotas as $mascota)
                <tr>
                    <td class="text-muted small">{{ $mascota->id }}</td>
                    <td class="fw-semibold">{{ $mascota->nombre }}</td>
                    <td>{{ ucfirst($mascota->especie) }}</td>
                    <td>{{ ucfirst($mascota->edad) }}</td>
                    <td>
                        <span class="badge bg-{{ $mascota->estado === 'disponible' ? 'success' : ($mascota->estado === 'adoptado' ? 'secondary' : 'warning text-dark') }}">
                            {{ ucfirst(str_replace('_', ' ', $mascota->estado)) }}
                        </span>
                    </td>
                    <td>
                        @if($mascota->vacunado)
                            <i class="bi bi-check-circle-fill text-success"></i>
                        @else
                            <i class="bi bi-x-circle text-danger"></i>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.mascotas.show', $mascota) }}" class="btn btn-sm btn-outline-info me-1">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.mascotas.edit', $mascota) }}" class="btn btn-sm btn-outline-warning me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.mascotas.destroy', $mascota) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar esta mascota?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay mascotas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $mascotas->links() }}</div>
</div>
@endsection

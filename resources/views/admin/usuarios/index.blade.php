@extends('layouts.admin')
@section('title','Usuarios')
@section('page-title','Gestión de Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h6 class="fw-bold mb-0">Usuarios ({{ $usuarios->total() }})</h6>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-person-plus me-1"></i>Nuevo usuario
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th>Registro</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($usuarios as $u)
                <tr>
                    <td class="text-muted small">{{ $u->id }}</td>
                    <td class="fw-semibold">{{ $u->name }}</td>
                    <td class="text-muted small">{{ $u->email }}</td>
                    <td>
                        <span class="badge bg-{{ $u->rol === 'admin' ? 'danger' : ($u->rol === 'empleado' ? 'warning text-dark' : 'info text-dark') }}">
                            {{ ucfirst($u->rol) }}
                        </span>
                    </td>
                    <td>
                        @if($u->activo)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.usuarios.edit', $u) }}" class="btn btn-sm btn-outline-warning me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.usuarios.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar usuario?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Sin usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $usuarios->links() }}</div>
</div>
@endsection

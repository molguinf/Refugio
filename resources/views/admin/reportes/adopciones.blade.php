@extends('layouts.admin')
@section('title','Reporte Adopciones')
@section('page-title','Reporte de Adopciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">{{ $adopciones->count() }} solicitudes</h6>
    <form method="GET" class="d-flex gap-2">
        <select name="estado" class="form-select form-select-sm">
            <option value="">Todos</option>
            @foreach(['pendiente','aprobada','rechazada','cancelada'] as $s)
                <option value="{{ $s }}" {{ request('estado') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <input type="date" name="desde" class="form-control form-control-sm" value="{{ request('desde') }}">
        <input type="date" name="hasta" class="form-control form-control-sm" value="{{ request('hasta') }}">
        <button class="btn btn-sm btn-outline-primary">Filtrar</button>
    </form>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Solicitante</th><th>Mascota</th><th>Estado</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                @forelse($adopciones as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->user->name ?? '—' }}</td>
                    <td class="fw-semibold">{{ $a->mascota->nombre ?? '—' }}</td>
                    <td><span class="badge bg-{{ $a->estado === 'aprobada' ? 'success' : ($a->estado === 'pendiente' ? 'warning text-dark' : 'danger') }}">{{ ucfirst($a->estado) }}</span></td>
                    <td class="text-muted small">{{ $a->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Sin resultados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

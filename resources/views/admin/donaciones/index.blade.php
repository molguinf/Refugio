@extends('layouts.admin')
@section('title','Donaciones')
@section('page-title','Gestión de Donaciones')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm text-center p-3">
            <i class="bi bi-gift-fill text-success fs-2 mb-2"></i>
            <h4 class="fw-bold text-success">Bs. {{ number_format($total, 2) }}</h4>
            <small class="text-muted">Total recaudado</small>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">Historial de Donaciones</h6>
    <a href="{{ route('admin.donaciones.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Registrar donación
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Donante</th><th>Monto</th><th>Tipo</th><th>Método</th><th>Fecha</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($donaciones as $d)
                <tr>
                    <td class="text-muted small">{{ $d->id }}</td>
                    <td>
                        @if($d->anonima) <em class="text-muted">Anónimo</em>
                        @elseif($d->nombre_donante) {{ $d->nombre_donante }}
                        @elseif($d->user) {{ $d->user->name }}
                        @else —
                        @endif
                    </td>
                    <td class="fw-semibold text-success">Bs. {{ number_format($d->monto, 2) }}</td>
                    <td>{{ ucfirst($d->tipo) }}</td>
                    <td>{{ ucfirst($d->metodo_pago) }}</td>
                    <td class="text-muted small">{{ $d->created_at?->format('d/m/Y') ?? '---' }}</td>
                    <td>
                        <a href="{{ route('admin.donaciones.show', $d->id) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay donaciones.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $donaciones->links() }}</div>
</div>
@endsection

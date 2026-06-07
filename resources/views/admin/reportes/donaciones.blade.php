@extends('layouts.admin')
@section('title','Reporte Donaciones')
@section('page-title','Reporte de Donaciones')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h4 class="fw-bold text-success">Bs. {{ number_format($total, 2) }}</h4>
            <small class="text-muted">Total en el período</small>
        </div>
    </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">{{ $donaciones->count() }} donaciones</h6>
    <form method="GET" class="d-flex gap-2">
        <input type="date" name="desde" class="form-control form-control-sm" value="{{ request('desde') }}">
        <input type="date" name="hasta" class="form-control form-control-sm" value="{{ request('hasta') }}">
        <button class="btn btn-sm btn-outline-success">Filtrar</button>
    </form>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Donante</th><th>Monto</th><th>Tipo</th><th>Método</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                @forelse($donaciones as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->anonima ? 'Anónimo' : ($d->nombre_donante ?? $d->user?->name ?? '—') }}</td>
                    <td class="fw-semibold text-success">Bs. {{ number_format($d->monto, 2) }}</td>
                    <td>{{ ucfirst($d->tipo) }}</td>
                    <td>{{ ucfirst($d->metodo_pago) }}</td>
                    <td class="text-muted small">{{ $d->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Sin resultados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

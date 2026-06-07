@extends('layouts.admin')
@section('title', $evento->titulo)
@section('page-title','Detalle del Evento')

@section('content')
<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold">{{ $evento->titulo }}</h5>
                <p class="text-muted">{{ $evento->descripcion }}</p>
                <p><i class="bi bi-calendar3 me-2 text-success"></i>{{ $evento->fecha->format('d/m/Y') }} {{ $evento->hora ?? '' }}</p>
                <p><i class="bi bi-geo-alt me-2 text-success"></i>{{ $evento->lugar ?? '—' }}</p>
                <p><i class="bi bi-people me-2 text-success"></i>{{ $evento->participantes->count() }} inscritos {{ $evento->cupos ? '/ ' . $evento->cupos . ' cupos' : '' }}</p>
                <span class="badge bg-{{ $evento->estado === 'activo' ? 'success' : 'secondary' }}">{{ ucfirst($evento->estado) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">Participantes inscritos</h6>
            </div>
            <div class="card-body p-0">
                @forelse($evento->participantes as $p)
                <div class="px-3 py-2 border-bottom">
                    <div class="fw-semibold small">{{ $p->name }}</div>
                    <small class="text-muted">{{ $p->email }}</small>
                </div>
                @empty
                <div class="text-center text-muted p-4">Sin inscritos aún.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
<div class="mt-3 d-flex gap-2">
    <a href="{{ route('admin.eventos.edit', $evento) }}" class="btn btn-warning btn-sm">
        <i class="bi bi-pencil me-1"></i>Editar
    </a>
    <a href="{{ route('admin.eventos.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
</div>
@endsection

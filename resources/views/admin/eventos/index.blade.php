@extends('layouts.admin')
@section('title','Eventos')
@section('page-title','Gestión de Eventos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h6 class="fw-bold mb-0">Eventos</h6>
    <a href="{{ route('admin.eventos.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nuevo evento
    </a>
</div>

<div class="row g-3">
    @forelse($eventos as $evento)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            @if($evento->imagen)
                <img src="{{ asset('storage/' . $evento->imagen) }}" class="card-img-top" style="height:150px;object-fit:cover" alt="{{ $evento->titulo }}">
            @else
                <div class="bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="height:150px">
                    <i class="bi bi-calendar-event-fill text-success fs-1"></i>
                </div>
            @endif
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0">{{ $evento->titulo }}</h6>
                    <span class="badge bg-{{ $evento->estado === 'activo' ? 'success' : ($evento->estado === 'cancelado' ? 'danger' : 'secondary') }}">
                        {{ ucfirst($evento->estado) }}
                    </span>
                </div>
                <p class="text-muted small mb-1"><i class="bi bi-calendar3 me-1"></i>{{ $evento->fecha->format('d/m/Y') }} {{ $evento->hora ?? '' }}</p>
                <p class="text-muted small mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $evento->lugar ?? '—' }}</p>
                <p class="text-muted small"><i class="bi bi-people me-1"></i>{{ $evento->participantes()->count() }}{{ $evento->cupos ? '/'.$evento->cupos : '' }} inscritos</p>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('admin.eventos.show', $evento) }}" class="btn btn-sm btn-outline-info">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{ route('admin.eventos.edit', $evento) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('admin.eventos.destroy', $evento) }}" method="POST" onsubmit="return confirm('¿Eliminar?')" class="ms-auto">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">No hay eventos registrados.</div>
    @endforelse
</div>
<div class="mt-3">{{ $eventos->links() }}</div>
@endsection

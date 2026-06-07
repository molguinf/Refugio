@extends('layouts.app')
@section('title','Mis Adopciones')

@section('content')
<div class="container py-5">
    <h3 class="fw-bold mb-4">Mis solicitudes de adopción</h3>

    @if($adopciones->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-house-heart text-muted" style="font-size:3rem"></i>
            <h5 class="mt-3 text-muted">No tienes solicitudes aún.</h5>
            <a href="{{ route('cliente.mascotas.index') }}" class="btn btn-primary text-white mt-2">Ver mascotas disponibles</a>
        </div>
    @else
    <div class="row g-3">
        @foreach($adopciones as $a)
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-start gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:55px;height:55px">
                        <i class="bi bi-heart-pulse-fill text-success fs-4"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="fw-bold mb-1">{{ $a->mascota->nombre ?? '—' }}</h6>
                            <span class="badge bg-{{ $a->estado === 'pendiente' ? 'warning text-dark' : ($a->estado === 'aprobada' ? 'success' : ($a->estado === 'rechazada' ? 'danger' : 'secondary')) }}">
                                {{ ucfirst($a->estado) }}
                            </span>
                        </div>
                        <small class="text-muted">{{ ucfirst($a->mascota->especie ?? '') }}</small>
                        <p class="text-muted small mb-0 mt-1">Solicitud enviada el {{ $a->created_at->format('d/m/Y') }}</p>
                        @if($a->observaciones)
                            <div class="alert alert-light mt-2 mb-0 py-1 px-2 small">
                                <strong>Nota del refugio:</strong> {{ $a->observaciones }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $adopciones->links() }}</div>
    @endif
</div>
@endsection

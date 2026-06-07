@extends('layouts.app')
@section('title','Eventos')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Próximos eventos</h2>

    @if($eventos->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-calendar-x text-muted" style="font-size:3rem"></i>
            <h5 class="mt-3 text-muted">No hay eventos próximos.</h5>
        </div>
    @else
    <div class="row g-4">
        @foreach($eventos as $evento)
        <div class="col-md-6 col-lg-4">
            <div class="card mascota-card h-100 shadow-sm">
                @if($evento->imagen)
                    <img src="{{ asset('storage/' . $evento->imagen) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $evento->titulo }}">
                @else
                    <div class="bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="height:180px">
                        <i class="bi bi-calendar-event-fill text-success fs-1"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="fw-bold mb-2">{{ $evento->titulo }}</h5>
                    <p class="text-muted small mb-2 text-truncate">{{ $evento->descripcion }}</p>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-calendar3 me-1 text-success"></i>{{ $evento->fecha->format('d/m/Y') }} {{ $evento->hora ?? '' }}
                    </p>
                    <p class="text-muted small">
                        <i class="bi bi-geo-alt me-1 text-success"></i>{{ $evento->lugar ?? 'Por definir' }}
                    </p>
                    @if($evento->cupos)
                        <small class="text-muted"><i class="bi bi-people me-1"></i>{{ $evento->cupos }} cupos disponibles</small>
                    @endif
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('cliente.eventos.show', $evento) }}" class="btn btn-outline-success btn-sm w-100">
                        Ver detalle e inscribirse
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $eventos->links() }}</div>
    @endif
</div>
@endsection

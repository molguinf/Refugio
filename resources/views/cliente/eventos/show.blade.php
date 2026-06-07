@extends('layouts.app')
@section('title', $evento->titulo)

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-7">
            @if($evento->imagen)
                <img src="{{ asset('storage/' . $evento->imagen) }}" alt="{{ $evento->titulo }}" class="img-fluid rounded-3 shadow mb-4">
            @endif
            <h2 class="fw-bold">{{ $evento->titulo }}</h2>
            <p class="text-muted">{{ $evento->descripcion }}</p>
            <div class="row g-3 mt-2">
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <i class="bi bi-calendar3 text-success mb-1"></i>
                        <small class="text-muted">Fecha</small>
                        <div class="fw-semibold">{{ $evento->fecha->format('d/m/Y') }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <i class="bi bi-clock text-success mb-1"></i>
                        <small class="text-muted">Hora</small>
                        <div class="fw-semibold">{{ $evento->hora ?? 'Por confirmar' }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <i class="bi bi-geo-alt text-success mb-1"></i>
                        <small class="text-muted">Lugar</small>
                        <div class="fw-semibold">{{ $evento->lugar ?? 'Por definir' }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <i class="bi bi-people text-success mb-1"></i>
                        <small class="text-muted">Inscritos</small>
                        <div class="fw-semibold">
                            {{ $evento->participantes->count() }}
                            @if($evento->cupos) / {{ $evento->cupos }} @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm p-4 text-center sticky-top" style="top:80px">
                @auth
                    @if($inscrito)
                        <i class="bi bi-check-circle-fill text-success fs-1 mb-3"></i>
                        <h5 class="fw-bold">¡Ya estás inscrito!</h5>
                        <p class="text-muted small">Te esperamos el {{ $evento->fecha->format('d/m/Y') }}.</p>
                    @else
                        <i class="bi bi-calendar-plus-fill text-success fs-1 mb-3"></i>
                        <h5 class="fw-bold">Inscríbete al evento</h5>
                        <p class="text-muted small">Es gratis y te esperamos.</p>
                        <form action="{{ route('cliente.eventos.inscribirse', $evento) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary text-white w-100">
                                <i class="bi bi-check-lg me-1"></i>Confirmar asistencia
                            </button>
                        </form>
                    @endif
                @else
                    <i class="bi bi-person-plus-fill text-muted fs-1 mb-3"></i>
                    <h5 class="fw-bold">¿Quieres asistir?</h5>
                    <p class="text-muted small">Inicia sesión para inscribirte.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary text-white w-100">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </div>
    <div class="mt-3">
        <a href="{{ route('cliente.eventos.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Ver todos los eventos
        </a>
    </div>
</div>
@endsection

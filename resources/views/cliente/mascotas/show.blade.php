@extends('layouts.app')
@section('title', $mascota->nombre)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('cliente.mascotas.index') }}" class="text-success">Mascotas</a></li>
            <li class="breadcrumb-item active">{{ $mascota->nombre }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-5">
            @if($mascota->foto)
                <img src="{{ asset('storage/' . $mascota->foto) }}" alt="{{ $mascota->nombre }}" class="img-fluid rounded-3 shadow">
            @else
                <div class="rounded-3 bg-success bg-opacity-10 d-flex align-items-center justify-content-center shadow" style="height:350px">
                    <i class="bi bi-heart-pulse-fill text-success" style="font-size:6rem"></i>
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="d-flex align-items-center gap-3 mb-3">
                <h2 class="fw-bold mb-0">{{ $mascota->nombre }}</h2>
                <span class="badge bg-success fs-6">Disponible</span>
            </div>
            <p class="text-muted">{{ $mascota->descripcion }}</p>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <small class="text-muted">Especie</small>
                        <div class="fw-semibold">{{ ucfirst($mascota->especie) }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <small class="text-muted">Edad</small>
                        <div class="fw-semibold">{{ ucfirst($mascota->edad) }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <small class="text-muted">Tamaño</small>
                        <div class="fw-semibold">{{ ucfirst($mascota->tamano ?? '—') }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card p-3 text-center">
                        <small class="text-muted">Sexo</small>
                        <div class="fw-semibold">{{ ucfirst($mascota->sexo) }}</div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mb-4">
                <span class="badge bg-{{ $mascota->vacunado ? 'success' : 'secondary' }} fs-6">
                    <i class="bi bi-{{ $mascota->vacunado ? 'check-circle' : 'x-circle' }} me-1"></i>
                    {{ $mascota->vacunado ? 'Vacunado' : 'Sin vacunar' }}
                </span>
                <span class="badge bg-{{ $mascota->esterilizado ? 'info text-dark' : 'secondary' }} fs-6">
                    {{ $mascota->esterilizado ? 'Esterilizado' : 'No esterilizado' }}
                </span>
            </div>

            @guest
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Inicia sesión</a> para solicitar la adopción.
                </div>
            @else
                <a href="{{ route('cliente.adopciones.create', $mascota) }}" class="btn btn-primary btn-lg text-white px-5">
                    <i class="bi bi-house-heart-fill me-2"></i>Quiero adoptar a {{ $mascota->nombre }}
                </a>
            @endguest
        </div>
    </div>
</div>
@endsection

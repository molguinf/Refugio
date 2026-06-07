@extends('layouts.app')
@section('title','Catálogo de Mascotas')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Mascotas disponibles para adopción</h2>

    <form method="GET" class="card p-3 mb-4 shadow-sm">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Buscar por nombre</label>
                <input type="text" name="buscar" class="form-control" placeholder="Ej: Max" value="{{ request('buscar') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Especie</label>
                <select name="especie" class="form-select">
                    <option value="">Todas</option>
                    @foreach(['perro','gato','conejo','ave','otro'] as $e)
                        <option value="{{ $e }}" {{ request('especie') == $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Edad</label>
                <select name="edad" class="form-select">
                    <option value="">Todas</option>
                    @foreach(['cachorro','joven','adulto','senior'] as $ed)
                        <option value="{{ $ed }}" {{ request('edad') == $ed ? 'selected' : '' }}>{{ ucfirst($ed) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Tamaño</label>
                <select name="tamano" class="form-select">
                    <option value="">Todos</option>
                    @foreach(['pequeno','mediano','grande'] as $t)
                        <option value="{{ $t }}" {{ request('tamano') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary text-white w-100">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('cliente.mascotas.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </div>
    </form>

    @if($mascotas->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-search text-muted" style="font-size:3rem"></i>
            <h5 class="mt-3 text-muted">No encontramos mascotas con esos filtros.</h5>
            <a href="{{ route('cliente.mascotas.index') }}" class="btn btn-outline-success mt-2">Ver todas</a>
        </div>
    @else
    <div class="row g-4">
        @foreach($mascotas as $mascota)
        <div class="col-sm-6 col-lg-4">
            <div class="card mascota-card h-100">
                @if($mascota->foto)
                    <img src="{{ asset('storage/' . $mascota->foto) }}" alt="{{ $mascota->nombre }}">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-success bg-opacity-10" style="height:220px">
                        <i class="bi bi-{{ $mascota->especie === 'gato' ? 'emoji-smile-fill' : 'emoji-laughing-fill' }} text-success" style="font-size:4rem"></i>
                    </div>
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h5 class="fw-bold mb-0">{{ $mascota->nombre }}</h5>
                        <span class="badge bg-success">Disponible</span>
                    </div>
                    <p class="text-muted small mb-2">
                        {{ ucfirst($mascota->especie) }} · {{ $mascota->raza ?? 'Mestizo' }} · {{ ucfirst($mascota->edad) }}
                    </p>
                    <p class="text-muted small mb-3 text-truncate">{{ $mascota->descripcion }}</p>
                    <div class="d-flex gap-1 mb-3">
                        @if($mascota->vacunado)
                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                <i class="bi bi-check2 me-1"></i>Vacunado
                            </span>
                        @endif
                        @if($mascota->esterilizado)
                            <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                <i class="bi bi-check2 me-1"></i>Esterilizado
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('cliente.mascotas.show', $mascota) }}" class="btn btn-outline-success btn-sm flex-grow-1">
                        Ver más
                    </a>
                    @auth
                    <a href="{{ route('cliente.adopciones.create', $mascota) }}" class="btn btn-primary btn-sm text-white flex-grow-1">
                        <i class="bi bi-house-heart me-1"></i>Adoptar
                    </a>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $mascotas->appends(request()->query())->links() }}</div>
    @endif
</div>
@endsection

@extends('layouts.admin')

@section('title', $mascota->nombre)
@section('page-title', 'Detalle de Mascota')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm text-center p-3">
            @if($mascota->foto)
                <img src="{{ asset('storage/' . $mascota->foto) }}" alt="{{ $mascota->nombre }}" class="img-fluid rounded mb-3" style="height:220px;object-fit:cover">
            @else
                <div class="rounded bg-success bg-opacity-10 d-flex align-items-center justify-content-center mb-3" style="height:220px">
                    <i class="bi bi-heart-pulse-fill text-success" style="font-size:4rem"></i>
                </div>
            @endif
            <h4 class="fw-bold">{{ $mascota->nombre }}</h4>
            <p class="text-muted">{{ ucfirst($mascota->especie) }} · {{ $mascota->raza ?? 'Mestizo' }}</p>
            <span class="badge fs-6 bg-{{ $mascota->estado === 'disponible' ? 'success' : ($mascota->estado === 'adoptado' ? 'secondary' : 'warning text-dark') }}">
                {{ ucfirst(str_replace('_',' ',$mascota->estado)) }}
            </span>
            <div class="mt-3 d-flex gap-2 justify-content-center">
                <a href="{{ route('admin.mascotas.edit', $mascota) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
                <form action="{{ route('admin.mascotas.destroy', $mascota) }}" method="POST" onsubmit="return confirm('¿Eliminar?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Información</h6>
                <div class="row g-2">
                    <div class="col-6"><small class="text-muted">Edad</small><div>{{ ucfirst($mascota->edad) }}</div></div>
                    <div class="col-6"><small class="text-muted">Tamaño</small><div>{{ ucfirst($mascota->tamano ?? '—') }}</div></div>
                    <div class="col-6"><small class="text-muted">Sexo</small><div>{{ ucfirst($mascota->sexo) }}</div></div>
                    <div class="col-6"><small class="text-muted">Vacunado</small>
                        <div>
                            @if($mascota->vacunado)<span class="text-success fw-semibold">Sí</span>
                            @else <span class="text-danger fw-semibold">No</span> @endif
                        </div>
                    </div>
                    <div class="col-6"><small class="text-muted">Esterilizado</small>
                        <div>
                            @if($mascota->esterilizado)<span class="text-success fw-semibold">Sí</span>
                            @else <span class="text-danger fw-semibold">No</span> @endif
                        </div>
                    </div>
                    <div class="col-12 mt-2"><small class="text-muted">Descripción</small>
                        <p>{{ $mascota->descripcion ?? '—' }}</p>
                    </div>
                    @if($mascota->estado_salud)
                    <div class="col-12"><small class="text-muted">Estado de salud</small>
                        <p>{{ $mascota->estado_salud }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">Historial</h6>
            </div>
            <div class="card-body p-0">
                @forelse($historial as $h)
                <div class="d-flex gap-3 p-3 border-bottom">
                    <div class="text-center" style="min-width:60px">
                        <small class="text-muted">{{ $h->fecha->format('d/m/y') }}</small>
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $h->titulo }}</div>
                        <small class="text-muted">{{ $h->descripcion }}</small>
                    </div>
                    <span class="ms-auto badge bg-secondary">{{ ucfirst($h->tipo) }}</span>
                </div>
                @empty
                <div class="text-center text-muted p-4">Sin historial.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

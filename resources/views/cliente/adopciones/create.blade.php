@extends('layouts.app')
@section('title', 'Solicitar Adopción')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h3 class="fw-bold mb-1">Formulario de Adopción</h3>
            <p class="text-muted mb-4">Cuéntanos por qué quieres adoptar a <strong>{{ $mascota->nombre }}</strong>.</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="card shadow-sm p-4">
                <form action="{{ route('cliente.adopciones.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mascota_id" value="{{ $mascota->id }}">

                    <div class="d-flex align-items-center gap-3 p-3 bg-success bg-opacity-10 rounded-3 mb-4">
                        <i class="bi bi-heart-pulse-fill text-success fs-2"></i>
                        <div>
                            <div class="fw-bold">{{ $mascota->nombre }}</div>
                            <small class="text-muted">{{ ucfirst($mascota->especie) }} · {{ $mascota->raza ?? 'Mestizo' }} · {{ ucfirst($mascota->edad) }}</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">¿Por qué deseas adoptar a {{ $mascota->nombre }}? *</label>
                        <textarea name="motivo" class="form-control" rows="4" placeholder="Mínimo 50 caracteres..." required minlength="50">{{ old('motivo') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">¿Tienes experiencia previa con mascotas?</label>
                        <textarea name="experiencia_previa" class="form-control" rows="2" placeholder="Cuéntanos tu experiencia...">{{ old('experiencia_previa') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="tiene_espacio" value="0">
                            <input class="form-check-input" type="checkbox" name="tiene_espacio" value="1" id="espacio" {{ old('tiene_espacio') ? 'checked' : '' }}>
                            <label class="form-check-label" for="espacio">Tengo espacio adecuado en mi hogar para la mascota</label>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="hidden" name="tiene_otros_animales" value="0">
                            <input class="form-check-input" type="checkbox" name="tiene_otros_animales" value="1" id="otros" {{ old('tiene_otros_animales') ? 'checked' : '' }}>
                            <label class="form-check-label" for="otros">Ya tengo otras mascotas en casa</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary text-white px-4">
                            <i class="bi bi-send me-1"></i>Enviar solicitud
                        </button>
                        <a href="{{ route('cliente.mascotas.show', $mascota) }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

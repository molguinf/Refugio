@extends('layouts.admin')

@section('title', 'Editar Mascota')
@section('page-title', 'Editar Mascota')

@section('content')
<div class="card shadow-sm" style="max-width:700px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.mascotas.update', $mascota) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $mascota->nombre) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Especie *</label>
                    <select name="especie" class="form-select" required>
                        @foreach(['perro','gato','conejo','ave','otro'] as $esp)
                            <option value="{{ $esp }}" {{ old('especie', $mascota->especie) == $esp ? 'selected' : '' }}>{{ ucfirst($esp) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Raza</label>
                    <input type="text" name="raza" class="form-control" value="{{ old('raza', $mascota->raza) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Edad *</label>
                    <select name="edad" class="form-select" required>
                        @foreach(['cachorro','joven','adulto','senior'] as $e)
                            <option value="{{ $e }}" {{ old('edad', $mascota->edad) == $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tamaño</label>
                    <select name="tamano" class="form-select">
                        <option value="">—</option>
                        @foreach(['pequeno','mediano','grande'] as $t)
                            <option value="{{ $t }}" {{ old('tamano', $mascota->tamano) == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Sexo *</label>
                    <select name="sexo" class="form-select" required>
                        <option value="macho" {{ old('sexo', $mascota->sexo) == 'macho' ? 'selected' : '' }}>Macho</option>
                        <option value="hembra" {{ old('sexo', $mascota->sexo) == 'hembra' ? 'selected' : '' }}>Hembra</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estado</label>
                    <select name="estado" class="form-select">
                        @foreach(['disponible','en_proceso','adoptado','no_disponible'] as $s)
                            <option value="{{ $s }}" {{ old('estado', $mascota->estado) == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nueva foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    @if($mascota->foto)
                        <small class="text-muted">Foto actual guardada</small>
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $mascota->descripcion) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Estado de salud</label>
                    <textarea name="estado_salud" class="form-control" rows="2">{{ old('estado_salud', $mascota->estado_salud) }}</textarea>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input type="hidden" name="vacunado" value="0">
                        <input class="form-check-input" type="checkbox" name="vacunado" value="1" id="vacunado" {{ old('vacunado', $mascota->vacunado) ? 'checked' : '' }}>
                        <label class="form-check-label" for="vacunado">Vacunado</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input type="hidden" name="esterilizado" value="0">
                        <input class="form-check-input" type="checkbox" name="esterilizado" value="1" id="esterilizado" {{ old('esterilizado', $mascota->esterilizado) ? 'checked' : '' }}>
                        <label class="form-check-label" for="esterilizado">Esterilizado</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-check-lg me-1"></i>Actualizar
                </button>
                <a href="{{ route('admin.mascotas.show', $mascota) }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

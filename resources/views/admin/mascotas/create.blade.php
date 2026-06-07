@extends('layouts.admin')

@section('title', 'Nueva Mascota')
@section('page-title', 'Registrar Nueva Mascota')

@section('content')
<div class="card shadow-sm" style="max-width:700px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.mascotas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Especie *</label>
                    <select name="especie" class="form-select" required>
                        <option value="">Seleccionar...</option>
                        @foreach(['perro','gato','conejo','ave','otro'] as $esp)
                            <option value="{{ $esp }}" {{ old('especie') == $esp ? 'selected' : '' }}>{{ ucfirst($esp) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Raza</label>
                    <input type="text" name="raza" class="form-control" value="{{ old('raza') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Edad *</label>
                    <select name="edad" class="form-select" required>
                        @foreach(['cachorro','joven','adulto','senior'] as $e)
                            <option value="{{ $e }}" {{ old('edad') == $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tamaño</label>
                    <select name="tamano" class="form-select">
                        <option value="">—</option>
                        @foreach(['pequeno','mediano','grande'] as $t)
                            <option value="{{ $t }}" {{ old('tamano') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Sexo *</label>
                    <select name="sexo" class="form-select" required>
                        <option value="macho" {{ old('sexo') == 'macho' ? 'selected' : '' }}>Macho</option>
                        <option value="hembra" {{ old('sexo') == 'hembra' ? 'selected' : '' }}>Hembra</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Estado de salud</label>
                    <textarea name="estado_salud" class="form-control" rows="2">{{ old('estado_salud') }}</textarea>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input type="hidden" name="vacunado" value="0">
                        <input class="form-check-input" type="checkbox" name="vacunado" value="1" id="vacunado" {{ old('vacunado') ? 'checked' : '' }}>
                        <label class="form-check-label" for="vacunado">Vacunado</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input type="hidden" name="esterilizado" value="0">
                        <input class="form-check-input" type="checkbox" name="esterilizado" value="1" id="esterilizado" {{ old('esterilizado') ? 'checked' : '' }}>
                        <label class="form-check-label" for="esterilizado">Esterilizado</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-check-lg me-1"></i>Guardar
                </button>
                <a href="{{ route('admin.mascotas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

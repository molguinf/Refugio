@extends('layouts.admin')
@section('title','Editar Evento')
@section('page-title','Editar Evento')

@section('content')
<div class="card shadow-sm" style="max-width:600px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.eventos.update', $evento) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Título *</label>
                <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $evento->titulo) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $evento->descripcion) }}</textarea>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Fecha *</label>
                    <input type="date" name="fecha" class="form-control" value="{{ old('fecha', $evento->fecha->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hora</label>
                    <input type="time" name="hora" class="form-control" value="{{ old('hora', $evento->hora) }}">
                </div>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Lugar</label>
                    <input type="text" name="lugar" class="form-control" value="{{ old('lugar', $evento->lugar) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Cupos</label>
                    <input type="number" name="cupos" class="form-control" min="1" value="{{ old('cupos', $evento->cupos) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estado</label>
                    <select name="estado" class="form-select">
                        @foreach(['activo','cancelado','finalizado'] as $s)
                            <option value="{{ $s }}" {{ old('estado', $evento->estado) == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nueva imagen</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('admin.eventos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

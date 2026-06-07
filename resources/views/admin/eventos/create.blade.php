@extends('layouts.admin')
@section('title','Nuevo Evento')
@section('page-title','Crear Evento')

@section('content')
<div class="card shadow-sm" style="max-width:600px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.eventos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Título *</label>
                <input type="text" name="titulo" class="form-control" value="{{ old('titulo') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Fecha *</label>
                    <input type="date" name="fecha" class="form-control" value="{{ old('fecha') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hora</label>
                    <input type="time" name="hora" class="form-control" value="{{ old('hora') }}">
                </div>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Lugar</label>
                    <input type="text" name="lugar" class="form-control" value="{{ old('lugar') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cupos</label>
                    <input type="number" name="cupos" class="form-control" min="1" value="{{ old('cupos') }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Imagen</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Crear evento</button>
                <a href="{{ route('admin.eventos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

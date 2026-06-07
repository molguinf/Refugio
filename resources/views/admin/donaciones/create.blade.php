@extends('layouts.admin')
@section('title','Registrar Donación')
@section('page-title','Registrar Donación')

@section('content')
<div class="card shadow-sm" style="max-width:500px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.donaciones.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Monto (Bs.) *</label>
                <input type="number" name="monto" class="form-control" step="0.01" min="1" value="{{ old('monto') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="monetaria">Monetaria</option>
                    <option value="especie">En especie</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre del donante</label>
                <input type="text" name="nombre_donante" class="form-control" value="{{ old('nombre_donante') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Método de pago</label>
                <select name="metodo_pago" class="form-select">
                    @foreach(['efectivo','transferencia','tarjeta','otro'] as $m)
                        <option value="{{ $m }}">{{ ucfirst($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Descripción</label>
                <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion') }}">
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="hidden" name="anonima" value="0">
                    <input class="form-check-input" type="checkbox" name="anonima" value="1" id="anonima">
                    <label class="form-check-label" for="anonima">Donación anónima</label>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Registrar</button>
                <a href="{{ route('admin.donaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

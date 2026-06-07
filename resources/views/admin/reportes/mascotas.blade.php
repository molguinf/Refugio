@extends('layouts.admin')
@section('title','Reporte Mascotas')
@section('page-title','Reporte de Mascotas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">{{ $mascotas->count() }} mascotas encontradas</h6>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <select name="estado" class="form-select form-select-sm">
                <option value="">Todos los estados</option>
                @foreach(['disponible','en_proceso','adoptado','no_disponible'] as $s)
                    <option value="{{ $s }}" {{ request('estado') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <select name="especie" class="form-select form-select-sm">
                <option value="">Todas las especies</option>
                @foreach(['perro','gato','conejo','ave','otro'] as $e)
                    <option value="{{ $e }}" {{ request('especie') == $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-success">Filtrar</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nombre</th><th>Especie</th><th>Raza</th><th>Edad</th><th>Estado</th><th>Vacunado</th></tr>
            </thead>
            <tbody>
                @foreach($mascotas as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td class="fw-semibold">{{ $m->nombre }}</td>
                    <td>{{ ucfirst($m->especie) }}</td>
                    <td>{{ $m->raza ?? '—' }}</td>
                    <td>{{ ucfirst($m->edad) }}</td>
                    <td><span class="badge bg-{{ $m->estado === 'disponible' ? 'success' : 'secondary' }}">{{ ucfirst(str_replace('_',' ',$m->estado)) }}</span></td>
                    <td>{{ $m->vacunado ? '✓' : '✗' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

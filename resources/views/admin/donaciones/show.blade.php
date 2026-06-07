@extends('layouts.admin')
@section('title','Donación #' . $donacion->id)
@section('page-title','Detalle de Donación')

@section('content')
<div class="card shadow-sm" style="max-width:500px">
    <div class="card-body p-4">
        <h5 class="fw-bold text-success mb-4">Bs. {{ number_format($donacion->monto, 2) }}</h5>
        <p><strong>Donante:</strong>
            @if($donacion->anonima) <em>Anónimo</em>
            @elseif($donacion->nombre_donante) {{ $donacion->nombre_donante }}
            @elseif($donacion->user) {{ $donacion->user->name }}
            @else — @endif
        </p>
        <p><strong>Tipo:</strong> {{ ucfirst($donacion->tipo) }}</p>
        <p><strong>Método:</strong> {{ ucfirst($donacion->metodo_pago) }}</p>
        <p><strong>Descripción:</strong> {{ $donacion->descripcion ?? '—' }}</p>
        <p><strong>Fecha:</strong> {{ $donacion->created_at?->format('d/m/Y H:i') ?? '---' }}</p>
        <a href="{{ route('admin.donaciones.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title','Hacer una donación')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="text-center mb-4">
                <i class="bi bi-heart-fill text-danger" style="font-size:3rem"></i>
                <h3 class="fw-bold mt-2">Apoya el refugio</h3>
                <p class="text-muted">Tu donación ayuda a cuidar a los animales mientras esperan un hogar.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="card shadow-sm p-4">
                <form action="{{ route('cliente.donaciones.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Monto (Bs.) *</label>
                        <input type="number" name="monto" class="form-control form-control-lg" min="1" step="0.01" placeholder="0.00" value="{{ old('monto') }}" required>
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
                        <label class="form-label fw-semibold">Tu nombre (opcional)</label>
                        <input type="text" name="nombre_donante" class="form-control" value="{{ old('nombre_donante', auth()->user()?->name) }}" placeholder="Para mostrarte en el reconocimiento">
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="hidden" name="anonima" value="0">
                            <input class="form-check-input" type="checkbox" name="anonima" value="1" id="anonima" {{ old('anonima') ? 'checked' : '' }}>
                            <label class="form-check-label" for="anonima">Hacer donación de forma anónima</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary text-white w-100 btn-lg">
                        <i class="bi bi-gift-fill me-2"></i>Donar ahora
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

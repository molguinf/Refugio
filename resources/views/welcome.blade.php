@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<section class="py-5 text-center" style="background: linear-gradient(135deg, #e8f5e9 0%, #f1f8e9 100%);">
    <div class="container py-4">
        <h1 class="display-4 fw-bold text-success mb-3">Encuentra a tu compañero ideal</h1>
        <p class="lead text-muted mb-4">Cientos de animales esperan un hogar amoroso.<br>Adoptar es el acto más noble que puedes hacer.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('cliente.mascotas.index') }}" class="btn btn-primary btn-lg text-white px-4">
                <i class="bi bi-search-heart me-2"></i>Ver mascotas disponibles
            </a>
            <a href="{{ route('cliente.donaciones.create') }}" class="btn btn-outline-success btn-lg px-4">
                <i class="bi bi-gift me-2"></i>Hacer una donación
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="card p-4">
                    <i class="bi bi-heart-fill text-danger fs-1 mb-3"></i>
                    <h3 class="fw-bold text-success">+200</h3>
                    <p class="text-muted mb-0">Mascotas adoptadas</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4">
                    <i class="bi bi-people-fill text-primary fs-1 mb-3"></i>
                    <h3 class="fw-bold text-success">+500</h3>
                    <p class="text-muted mb-0">Familias felices</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4">
                    <i class="bi bi-gift-fill text-warning fs-1 mb-3"></i>
                    <h3 class="fw-bold text-success">+100</h3>
                    <p class="text-muted mb-0">Donantes solidarios</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4">
                    <i class="bi bi-calendar-check-fill text-info fs-1 mb-3"></i>
                    <h3 class="fw-bold text-success">+50</h3>
                    <p class="text-muted mb-0">Eventos realizados</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">¿Cómo funciona?</h2>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:70px;height:70px;font-size:1.5rem;">1</div>
                <h5 class="fw-semibold">Explora el catálogo</h5>
                <p class="text-muted">Navega entre nuestras mascotas disponibles y usa los filtros para encontrar al compañero perfecto.</p>
            </div>
            <div class="col-md-4">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:70px;height:70px;font-size:1.5rem;">2</div>
                <h5 class="fw-semibold">Solicita la adopción</h5>
                <p class="text-muted">Completa el formulario de adopción contándonos sobre ti y tu hogar.</p>
            </div>
            <div class="col-md-4">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:70px;height:70px;font-size:1.5rem;">3</div>
                <h5 class="fw-semibold">¡Dale un hogar!</h5>
                <p class="text-muted">Tras la aprobación, tu nuevo compañero llega a casa para siempre.</p>
            </div>
        </div>
    </div>
</section>
@endsection

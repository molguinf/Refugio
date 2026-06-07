@extends('layouts.app')
@section('title','Mi Perfil')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-center p-4">
                <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width:80px;height:80px">
                    <i class="bi bi-person-fill text-success fs-1"></i>
                </div>
                <h5 class="fw-bold">{{ auth()->user()->name }}</h5>
                <p class="text-muted small">{{ auth()->user()->email }}</p>
                <span class="badge bg-info text-dark">{{ ucfirst(auth()->user()->rol) }}</span>
            </div>

            <div class="card shadow-sm mt-3 p-3">
                <h6 class="fw-semibold mb-3">Actualizar datos</h6>
                @if($errors->any())
                    <div class="alert alert-danger alert-sm">
                        <ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('cliente.perfil.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nombre</label>
                        <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', auth()->user()->name) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Teléfono</label>
                        <input type="text" name="telefono" class="form-control form-control-sm" value="{{ old('telefono', auth()->user()->telefono) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Dirección</label>
                        <input type="text" name="direccion" class="form-control form-control-sm" value="{{ old('direccion', auth()->user()->direccion) }}">
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100">Guardar cambios</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-bell-fill text-success me-2"></i>Mis notificaciones
                    </h6>
                </div>
                <div class="card-body p-0">
                    @forelse($notificaciones as $n)
                    <div class="d-flex align-items-start gap-3 px-3 py-3 border-bottom">
                        <div class="rounded-circle bg-{{ $n->tipo === 'adopcion' ? 'success' : ($n->tipo === 'donacion' ? 'warning' : 'info') }} bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px">
                            <i class="bi bi-{{ $n->tipo === 'adopcion' ? 'house-heart' : ($n->tipo === 'donacion' ? 'gift' : 'bell') }}-fill text-{{ $n->tipo === 'adopcion' ? 'success' : ($n->tipo === 'donacion' ? 'warning' : 'info') }}"></i>
                        </div>
                        <div>
                            <div class="fw-semibold small">{{ $n->titulo }}</div>
                            <p class="text-muted small mb-0">{{ $n->mensaje }}</p>
                            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-bell-slash fs-2 mb-2 d-block"></i>
                        No tienes notificaciones.
                    </div>
                    @endforelse
                </div>
                @if($notificaciones->hasPages())
                    <div class="card-footer bg-white">{{ $notificaciones->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

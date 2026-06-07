@extends('layouts.admin')
@section('title','Reportes')
@section('page-title','Centro de Reportes')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm text-center p-4">
            <i class="bi bi-heart-pulse-fill text-success fs-1 mb-3"></i>
            <h5 class="fw-bold">Reporte de Mascotas</h5>
            <p class="text-muted small">Listado de mascotas por estado y especie.</p>
            <a href="{{ route('admin.reportes.mascotas') }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-text me-1"></i>Generar
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm text-center p-4">
            <i class="bi bi-house-heart-fill text-primary fs-1 mb-3"></i>
            <h5 class="fw-bold">Reporte de Adopciones</h5>
            <p class="text-muted small">Historial de solicitudes y adopciones aprobadas.</p>
            <a href="{{ route('admin.reportes.adopciones') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-file-earmark-text me-1"></i>Generar
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm text-center p-4">
            <i class="bi bi-gift-fill text-warning fs-1 mb-3"></i>
            <h5 class="fw-bold">Reporte de Donaciones</h5>
            <p class="text-muted small">Resumen de ingresos y donantes.</p>
            <a href="{{ route('admin.reportes.donaciones') }}" class="btn btn-outline-warning btn-sm">
                <i class="bi bi-file-earmark-text me-1"></i>Generar
            </a>
        </div>
    </div>
</div>
@endsection

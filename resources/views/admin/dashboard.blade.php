@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 p-3">
                    <i class="bi bi-heart-pulse-fill text-success fs-3"></i>
                </div>
                <div>
                    <div class="fw-bold fs-3">{{ $stats['mascotas_disponibles'] }}</div>
                    <small class="text-muted">Mascotas disponibles</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-hourglass-split text-warning fs-3"></i>
                </div>
                <div>
                    <div class="fw-bold fs-3">{{ $stats['adopciones_pendientes'] }}</div>
                    <small class="text-muted">Adopciones pendientes</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-info bg-opacity-10 p-3">
                    <i class="bi bi-gift-fill text-info fs-3"></i>
                </div>
                <div>
                    <div class="fw-bold fs-3">Bs. {{ number_format($stats['donaciones_mes'], 0) }}</div>
                    <small class="text-muted">Donaciones este mes</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-people-fill text-primary fs-3"></i>
                </div>
                <div>
                    <div class="fw-bold fs-3">{{ $stats['total_usuarios'] }}</div>
                    <small class="text-muted">Clientes registrados</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-semibold mb-0">Donaciones por mes ({{ now()->year }})</h6>
            </div>
            <div class="card-body">
                <canvas id="donacionesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0">Solicitudes recientes</h6>
                <a href="{{ route('admin.adopciones.index') }}" class="btn btn-sm btn-outline-success">Ver todas</a>
            </div>
            <div class="card-body p-0">
                @forelse($adopciones_recientes as $adopcion)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                    <i class="bi bi-house-heart-fill text-success fs-5"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold small text-truncate">{{ $adopcion->mascota->nombre ?? '—' }}</div>
                        <small class="text-muted">{{ $adopcion->user->name ?? '—' }}</small>
                    </div>
                    <span class="badge bg-{{ $adopcion->estado === 'pendiente' ? 'warning text-dark' : ($adopcion->estado === 'aprobada' ? 'success' : 'danger') }}">
                        {{ ucfirst($adopcion->estado) }}
                    </span>
                </div>
                @empty
                <div class="text-center text-muted p-4">No hay solicitudes aún.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-semibold mb-0">Últimas mascotas registradas</h6>
        <a href="{{ route('admin.mascotas.create') }}" class="btn btn-sm btn-success">
            <i class="bi bi-plus-lg me-1"></i>Nueva mascota
        </a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($mascotas_recientes as $mascota)
            <div class="col-sm-6 col-md-4 col-lg-2">
                <a href="{{ route('admin.mascotas.show', $mascota) }}" class="text-decoration-none">
                    <div class="card text-center p-2">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mx-auto mb-2" style="width:50px;height:50px">
                            <i class="bi bi-{{ $mascota->especie === 'gato' ? 'emoji-smile' : 'emoji-laughing' }}-fill text-success"></i>
                        </div>
                        <div class="fw-semibold small">{{ $mascota->nombre }}</div>
                        <small class="text-muted">{{ ucfirst($mascota->especie) }}</small>
                        <span class="badge mt-1 bg-{{ $mascota->estado === 'disponible' ? 'success' : 'secondary' }}">
                            {{ ucfirst($mascota->estado) }}
                        </span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
const datos = @json($donaciones_por_mes);
const labels = datos.map(d => meses[d.mes - 1]);
const values = datos.map(d => d.total);

new Chart(document.getElementById('donacionesChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Bs. Donado',
            data: values,
            backgroundColor: 'rgba(46,125,50,.7)',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endpush

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — Mundo Mascota</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-width: 250px; --primary: #2e7d32; --primary-dark: #1b5e20; }
        body { background: #f4f6f9; }
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--primary-dark);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: .3s;
        }
        #sidebar .brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }
        #sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: .6rem 1.2rem;
            border-radius: 6px;
            margin: 2px 8px;
            font-size: .9rem;
        }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background: rgba(255,255,255,.15);
            color: #fff;
        }
        #sidebar .nav-section {
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,.4);
            padding: 1rem 1.2rem .3rem;
        }
        #content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: .75rem 1.5rem;
        }
        .badge-notif { font-size: .65rem; }
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div id="sidebar">
    <div class="brand d-flex align-items-center gap-2">
        <i class="bi bi-heart-fill text-warning fs-4"></i>
        <div>
            <div class="text-white fw-bold">Mundo Mascota</div>
            <small class="text-white-50">Panel Administrativo</small>
        </div>
    </div>
    <nav class="pt-2">
        <div class="nav-section">Principal</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-section">Gestión</div>
        <a href="{{ route('admin.mascotas.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.mascotas.*') ? 'active' : '' }}">
            <i class="bi bi-heart-pulse-fill"></i> Mascotas
        </a>
        <a href="{{ route('admin.adopciones.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.adopciones.*') ? 'active' : '' }}">
            <i class="bi bi-house-heart-fill"></i> Adopciones
        </a>
        <a href="{{ route('admin.donaciones.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.donaciones.*') ? 'active' : '' }}">
            <i class="bi bi-gift-fill"></i> Donaciones
        </a>
        <a href="{{ route('admin.eventos.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.eventos.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event-fill"></i> Eventos
        </a>

        @if(auth()->user()->isAdmin())
        <div class="nav-section">Administración</div>
        <a href="{{ route('admin.usuarios.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Usuarios
        </a>
        <a href="{{ route('admin.reportes.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.reportes.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph-fill"></i> Reportes
        </a>
        @endif

        <div class="nav-section">Cuenta</div>
        <a href="{{ route('cliente.mascotas.index') }}" class="nav-link d-flex align-items-center gap-2" target="_blank">
            <i class="bi bi-eye-fill"></i> Ver sitio público
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link d-flex align-items-center gap-2 border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Cerrar sesión
            </button>
        </form>
    </nav>
</div>

<div id="content">
    <div class="topbar d-flex align-items-center justify-content-between">
        <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
        <h6 class="mb-0 fw-semibold text-muted">@yield('page-title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ auth()->user()->name }}</span>
            <span class="badge bg-{{ auth()->user()->rol === 'admin' ? 'danger' : 'warning text-dark' }}">
                {{ ucfirst(auth()->user()->rol) }}
            </span>
        </div>
    </div>

    <div class="p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

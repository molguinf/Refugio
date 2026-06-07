<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mundo Mascota') — Refugio de Animales</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary: #2e7d32; --primary-light: #e8f5e9; }
        body { background: #fafafa; }
        .navbar-brand .logo-text { color: var(--primary); font-weight: 700; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #1b5e20; border-color: #1b5e20; }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); color: #fff; }
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background: var(--primary) !important; }
        .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,.07); border-radius: 12px; }
        footer { background: #1b5e20; }
        .mascota-card img { height: 220px; object-fit: cover; border-radius: 12px 12px 0 0; }
        .mascota-card { transition: .3s; }
        .mascota-card:hover { transform: translateY(-4px); }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-heart-fill text-success fs-4"></i>
            <span class="logo-text fs-5">Mundo Mascota</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cliente.mascotas.*') ? 'fw-semibold text-success' : '' }}"
                       href="{{ route('cliente.mascotas.index') }}">
                        <i class="bi bi-heart-pulse-fill me-1"></i>Mascotas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cliente.eventos.*') ? 'fw-semibold text-success' : '' }}"
                       href="{{ route('cliente.eventos.index') }}">
                        <i class="bi bi-calendar-event me-1"></i>Eventos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cliente.donaciones.*') ? 'fw-semibold text-success' : '' }}"
                       href="{{ route('cliente.donaciones.create') }}">
                        <i class="bi bi-gift me-1"></i>Donar
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm text-white">Registrarse</a>
                @else
                    @if(auth()->user()->rol !== 'cliente')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                        </a>
                    @endif
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('cliente.adopciones.mis') }}">
                                <i class="bi bi-house-heart me-2"></i>Mis adopciones
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('cliente.perfil.index') }}">
                                <i class="bi bi-person me-2"></i>Mi perfil
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-left me-2"></i>Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="text-white py-4 mt-5">
    <div class="container text-center">
        <i class="bi bi-heart-fill text-warning me-2"></i>
        <strong>Mundo Mascota</strong> — Refugio de animales
        <div class="text-white-50 small mt-1">Cada adopción cambia una vida</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Change.org</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<!-- ===== MENÚ DEL ADMIN ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('admin.home') }}">
            <span class="text-danger">change.org</span> · Admin
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuAdmin">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.home', 'adminpetitions.*') ? 'active' : '' }}"
                       href="{{ route('admin.petitions.index') }}"><i class="bi bi-megaphone"></i> Peticiones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admincategories.*') ? 'active' : '' }}"
                       href="{{ route('admincategorias.index') }}"><i class="bi bi-tags"></i> Categorías</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('adminusers.*') ? 'active' : '' }}"
                       href="{{ route('adminusers.index') }}"><i class="bi bi-people"></i> Usuarios</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="nav-link text-light"><i class="bi bi-box-arrow-up-right"></i> Ver la web</a>
                <span class="text-light"><i class="bi bi-person-circle"></i> {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- ===== CONTENIDO ===== -->
<main class="flex-grow-1 container py-4">

    <!-- Mensajes flash -->
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center text-muted small py-3 mt-auto">
    Panel de administración · Change.org
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change.org</title>

    <!-- Bootstrap + iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Tus estilos: public/css/estilos.css -->
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ===== MENÚ ===== -->
<nav class="navbar navbar-expand-lg bg-white">
    <div class="container">
        <a class="logo" href="{{ route('home') }}">change.org</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item"><a class="nav-link" href="{{ route('petitions.create') }}">Iniciar una petición</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('petitions.mine') }}">Mis peticiones</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('petitions.peticionesfirmadas') }}">Firmadas</a></li>
                @endauth
                <li class="nav-item"><a class="nav-link" href="{{ route('petitions.index') }}">Explorar</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2 pb-3 pb-lg-0">
                <a href="#" class="nav-link px-2"><i class="bi bi-search"></i></a>

                @auth
                    <!-- Desplegable del usuario: foto + nombre -->
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                           data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-4"></i>
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if (Auth::user()->role_id == 2)
                                <li><a class="dropdown-item fw-bold" href="{{ route('admin.home') }}">
                                    <i class="bi bi-speedometer2"></i> Panel de administración</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i> Editar perfil</a></li>
                            <li><a class="dropdown-item" href="{{ route('petitions.mine') }}">
                                <i class="bi bi-list-ul"></i> Mis peticiones</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('register') }}" class="nav-link px-2">Registrarse</a>
                    <a href="{{ route('login') }}" class="btn btn-borde btn-sm px-3">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- ===== CONTENIDO DE CADA PÁGINA ===== -->
<main class="flex-grow-1">

    <!-- Mensajes flash (se ven una sola vez, en cualquier página) -->
    @if (session('error') || session('success'))
        <div class="container mt-3">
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
        </div>
    @endif

    @yield('content')
</main>

<!-- ===== PIE DE PÁGINA ===== -->
<footer class="py-5 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <h6>Acerca de</h6>
                <ul class="list-unstyled">
                    <li><a href="#">Sobre nosotros</a></li>
                    <li><a href="#">Impacto</a></li>
                    <li><a href="#">Empleo</a></li>
                    <li><a href="#">Equipo</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6>Comunidad</h6>
                <ul class="list-unstyled">
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Prensa</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6>Ayuda</h6>
                <ul class="list-unstyled">
                    <li><a href="#">Ayuda</a></li>
                    <li><a href="#">Guías</a></li>
                    <li><a href="#">Privacidad</a></li>
                    <li><a href="#">Condiciones</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6>Redes sociales</h6>
                <div class="d-flex gap-3 fs-5">
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

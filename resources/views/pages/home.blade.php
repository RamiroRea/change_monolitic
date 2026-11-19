@extends('layouts.public')

@section('content')

    <!-- ===== PORTADA ===== -->
    <header class="hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9">
                    <h1>La plataforma mundial para el cambio</h1>
                    <p class="fs-5 texto-gris mt-3">
                        <span class="contador">612.430.881</span> personas pasando a la acción.
                        <a href="{{ route('peticiones.index') }}" class="text-decoration-underline">Victorias cada día.</a>
                    </p>
                    <a href="{{ route('peticiones.create') }}" class="btn btn-rojo btn-lg px-5 py-3 mt-3">
                        Iniciar una petición
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ===== VICTORIAS RECIENTES ===== -->
    <section class="py-5 seccion-gris">
        <div class="container">
            <h2 class="fw-bold mb-4">Victorias recientes</h2>
            <div class="row g-4">

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('peticiones.index') }}" class="card tarjeta-victoria h-100 text-decoration-none">
                        <img src="{{ asset('img/parque.jpg') }}" class="card-img-top" alt="Parque">
                        <div class="card-body">
                            <span class="etiqueta-victoria"><i class="bi bi-check-lg"></i> Victoria confirmada</span>
                            <h3 class="h6 fw-bold mt-3">El ayuntamiento salva el parque del barrio y lo convierte en zona verde protegida</h3>
                            <p class="small texto-gris mb-0">48.210 firmas</p>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('peticiones.index') }}" class="card tarjeta-victoria h-100 text-decoration-none">
                        <img src="{{ asset('img/aula.jpg') }}" class="card-img-top" alt="Escuela">
                        <div class="card-body">
                            <span class="etiqueta-victoria"><i class="bi bi-check-lg"></i> Victoria confirmada</span>
                            <h3 class="h6 fw-bold mt-3">Instalan aire acondicionado en las aulas de un colegio público</h3>
                            <p class="small texto-gris mb-0">22.987 firmas</p>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('peticiones.index') }}" class="card tarjeta-victoria h-100 text-decoration-none">
                        <img src="{{ asset('img/refugio.jpg') }}" class="card-img-top" alt="Perro">
                        <div class="card-body">
                            <span class="etiqueta-victoria"><i class="bi bi-check-lg"></i> Victoria confirmada</span>
                            <h3 class="h6 fw-bold mt-3">Se aprueba un refugio municipal para animales abandonados</h3>
                            <p class="small texto-gris mb-0">105.344 firmas</p>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== CÓMO FUNCIONA ===== -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-5">Cómo funciona</h2>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="paso-numero">1</div>
                    <h3 class="h5 fw-bold">Inicia una petición</h3>
                    <p class="texto-gris">Cuenta qué quieres cambiar y a quién se lo pides.</p>
                </div>
                <div class="col-12 col-md-4">
                    <div class="paso-numero">2</div>
                    <h3 class="h5 fw-bold">Consigue apoyos</h3>
                    <p class="texto-gris">Comparte la petición con amigos, familia y redes sociales.</p>
                </div>
                <div class="col-12 col-md-4">
                    <div class="paso-numero">3</div>
                    <h3 class="h5 fw-bold">Logra el cambio</h3>
                    <p class="texto-gris">Entrega las firmas a quien decide y celebra la victoria.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== DESCUBRE PETICIONES ===== -->
    <section class="py-5 seccion-gris">
        <div class="container">
            <h2 class="fw-bold mb-3">Descubre peticiones</h2>
            <div class="mb-4">
                <a href="{{ route('peticiones.index') }}" class="tema activo">Popular</a>
                <a href="{{ route('peticiones.index') }}" class="tema">Medio ambiente</a>
                <a href="{{ route('peticiones.index') }}" class="tema">Animales</a>
                <a href="{{ route('peticiones.index') }}" class="tema">Educación</a>
                <a href="{{ route('peticiones.index') }}" class="tema">Salud</a>
                <a href="{{ route('peticiones.index') }}" class="tema">Derechos humanos</a>
            </div>

            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-peticion h-100">
                        <img src="{{ asset('img/bus.jpg') }}" alt="Autobús">
                        <div class="p-3">
                            <h3>Más frecuencia de autobuses nocturnos en mi ciudad</h3>
                            <p class="small texto-gris mb-2">Iniciada por Laura M.</p>
                            <div class="progress mb-1"><div class="progress-bar" style="width: 64%"></div></div>
                            <p class="small mb-0"><strong>6.412</strong> firmas · objetivo 10.000</p>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-peticion h-100">
                        <img src="{{ asset('img/bosque.jpg') }}" alt="Bosque">
                        <div class="p-3">
                            <h3>Protejamos el bosque de ribera del río</h3>
                            <p class="small texto-gris mb-2">Iniciada por Asociación Vecinal Río Verde</p>
                            <div class="progress mb-1"><div class="progress-bar" style="width: 82%"></div></div>
                            <p class="small mb-0"><strong>41.030</strong> firmas · objetivo 50.000</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('peticiones.index') }}" class="btn btn-borde px-4">Ver más peticiones</a>
            </div>
        </div>
    </section>

@endsection

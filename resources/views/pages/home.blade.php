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

    <!-- ===== VICTORIAS RECIENTES (peticiones aceptadas) ===== -->
    <section class="py-5 seccion-gris">
        <div class="container">
            <h2 class="fw-bold mb-4">Peticiones recientes</h2>
            <div class="row g-4">

                @forelse ($victorias as $petition)
                    @php $foto = $petition->files->first(); @endphp

                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="{{ route('peticiones.show', $petition->id) }}" class="card tarjeta-victoria h-100 text-decoration-none">
                            @if ($foto)
                                <img src="{{ asset($foto->file_path) }}" class="card-img-top"
                                     style="height: 180px; object-fit: cover;" alt="{{ $petition->titulo }}">
                            @endif
                            <div class="card-body">
                                <h3 class="h6 fw-bold mt-3">{{ $petition->titulo }}</h3>
                                <p class="small texto-gris mb-0">{{ number_format($petition->firmantes, 0, ',', '.') }} firmas</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="texto-gris">Todavía no hay peticiones. ¡Inicia una petición!</p>
                @endforelse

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
    <section id="descubre" class="py-5 seccion-gris">
        <div class="container">
            <h2 class="fw-bold mb-3">Descubre peticiones</h2>

            <!-- Botones: Popular + una por categoría -->
            <div class="mb-4">
                <a href="{{ route('home') }}#descubre"
                   class="tema {{ $categoriaId ? '' : 'activo' }}">Popular</a>

                @foreach ($categories as $category)
                    <a href="{{ route('home', ['categoria' => $category->id]) }}#descubre"
                       class="tema {{ $categoriaId == $category->id ? 'activo' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>

            <!-- Tarjetas -->
            @php $objetivo = 300000; @endphp
            <div class="row g-4">
                @forelse ($destacadas as $petition)
                    @php
                        $foto = $petition->files->first();
                        $porcentaje = min(100, $petition->firmantes / $objetivo * 100);
                    @endphp

                    <div class="col-12 col-md-6">
                        <a href="{{ route('peticiones.show', $petition->id) }}" class="tarjeta-peticion h-100">
                            @if ($foto)
                                <img src="{{ asset($foto->file_path) }}" alt="{{ $petition->titulo }}"
                                     style="height: 180px; object-fit: cover;">
                            @endif
                            <div class="p-3">
                                <h3>{{ $petition->titulo }}</h3>
                                <p class="small texto-gris mb-2">Iniciada por {{ $petition->user->name ?? 'Anónimo' }}</p>
                                <div class="progress mb-1">
                                    <div class="progress-bar" style="width: {{ $porcentaje }}%"></div>
                                </div>
                                <p class="small mb-0">
                                    <strong>{{ number_format($petition->firmantes, 0, ',', '.') }}</strong> firmas
                                    · objetivo {{ number_format($objetivo, 0, ',', '.') }}
                                </p>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="texto-gris">No hay peticiones en esta categoría todavía.</p>
                @endforelse
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('peticiones.index') }}" class="btn btn-borde px-4">Ver más peticiones</a>
            </div>
        </div>
    </section>

@endsection

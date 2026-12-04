@extends('layouts.public')

@section('content')
<div class="container my-4">

    <div class="card">
        <div class="card-body">
            <div class="row">

                <!-- Imágenes (de la tabla files) -->
                <div class="col-12 col-lg-4 mb-4 mb-lg-0">

                    @if ($petition->files->count() > 1)
                        <!-- Varias imágenes: carrusel -->
                        <div id="galeria" class="carousel slide">
                            <div class="carousel-inner rounded">
                                @foreach ($petition->files as $foto)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <img src="{{ asset($foto->file_path) }}" class="d-block w-100" alt="{{ $petition->titulo }}">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#galeria" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#galeria" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>

                        <!-- Miniaturas: al pulsar una, el carrusel va a esa imagen -->
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            @foreach ($petition->files as $foto)
                                <img src="{{ asset($foto->file_path) }}" class="img-thumbnail"
                                     style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                                     data-bs-target="#galeria" data-bs-slide-to="{{ $loop->index }}">
                            @endforeach
                        </div>

                    @elseif ($petition->files->count() == 1)
                        <!-- Una sola imagen -->
                        <img class="img-fluid rounded" src="{{ asset($petition->files->first()->file_path) }}" alt="{{ $petition->titulo }}">
                    @endif

                </div>

                <!-- Texto -->
                <div class="col-12 col-lg-8">
                    <h2 class="card-title">{{ $petition->titulo }}</h2>
                    <p class="text-muted mb-1">Para: {{ $petition->destinatario }}</p>
                    <p class="text-muted">
                        Categoría: {{ $petition->category->name ?? '—' }}
                        · Creada por: {{ $petition->user->name ?? '—' }}
                        · Estado: {{ $petition->estado }}
                    </p>
                    <p class="card-text">{{ $petition->descripcion }}</p>

                    <p>
                        <strong>{{ $petition->firmantes }} personas han firmado</strong>
                        <span class="text-muted">de un objetivo de 300.000 firmas</span>
                    </p>

                    <!-- Firmar -->
                    <form action="{{ route('peticiones.firmar', $petition->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">Firma esta petición</button>
                    </form>

                    <!-- Editar y borrar: solo el creador -->
                    @auth
                        @if (Auth::id() == $petition->user_id)
                            <a href="{{ route('peticiones.edit', $petition->id) }}" class="btn btn-outline-primary ms-2">Editar</a>

                            @if ($petition->firmas()->exists())
                                <button type="button" class="btn btn-outline-secondary ms-2" disabled
                                        title="No se puede borrar: ya tiene firmas">Borrar</button>
                            @else
                                <form action="{{ route('peticiones.delete', $petition->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger ms-2"
                                            onclick="return confirm('¿Seguro que quieres borrarla?')">Borrar</button>
                                </form>
                            @endif
                        @endif
                    @endauth
                </div>

            </div>
        </div>
    </div>

    <a href="{{ route('peticiones.index') }}" class="btn btn-outline-secondary mt-3">← Volver</a>

</div>
@endsection

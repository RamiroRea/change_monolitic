@extends('layouts.public')

@section('content')
<div class="container my-4">

    @php $foto = $petition->files->first(); @endphp

    <div class="card">
        <div class="card-body">
            <div class="row">

                <!-- Imagen (de la tabla files) -->
                <div class="col-12 col-lg-4 mb-4 mb-lg-0">
                    @if ($foto)
                        <img class="img-fluid rounded" src="{{ asset($foto->file_path) }}" alt="{{ $petition->titulo }}">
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

                            <form action="{{ route('peticiones.delete', $petition->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger ms-2"
                                        onclick="return confirm('¿Seguro que quieres borrarla?')">Borrar</button>
                            </form>
                        @endif
                    @endauth
                </div>

            </div>
        </div>
    </div>

    <a href="{{ route('peticiones.index') }}" class="btn btn-outline-secondary mt-3">← Volver</a>

</div>
@endsection

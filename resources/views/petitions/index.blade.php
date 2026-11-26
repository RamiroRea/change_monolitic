@extends('layouts.public')

@section('content')
<div class="container my-4">

    <h1 class="mb-4">{{ $heading ?? 'Descubrir peticiones' }}</h1>

    @if ($petitions->isEmpty())
        <p class="text-muted">No hay peticiones todavía.</p>
    @endif

    @foreach ($petitions as $petition)
        @php $foto = $petition->files->first(); @endphp

        <div class="card mb-3">
            <div class="card-body">
                <div class="row">

                    <!-- Imagen (de la tabla files) -->
                    <div class="col-12 col-lg-3 mb-3 mb-lg-0">
                        @if ($foto)
                            <img class="img-fluid rounded" src="{{ asset($foto->file_path) }}" alt="{{ $petition->titulo }}">
                        @endif
                    </div>

                    <!-- Texto -->
                    <div class="col-12 col-lg-9">
                        @if ($petition->estado == 'pendiente')
                            <span class="badge bg-warning text-dark mb-2">Pendiente</span>
                        @endif
                        <h4 class="card-title">{{ $petition->titulo }}</h4>
                        <p class="card-text">{{ Str::limit($petition->descripcion, 200) }}</p>
                        <p>
                            <strong>{{ $petition->firmantes }} personas han firmado</strong>
                            <span class="text-muted">de un objetivo de 300.000 firmas</span>
                        </p>
                        <a href="{{ route('peticiones.show', $petition->id) }}" class="btn btn-danger">Entrar</a>
                    </div>

                </div>
            </div>
        </div>
    @endforeach

    <!-- Paginación -->
    <div class="d-flex justify-content-center">
        {{ $petitions->links() }}
    </div>

</div>
@endsection

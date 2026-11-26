@extends('layouts.public')

@section('content')
    <div class="container my-4">

        <h1 class="mb-4">Peticiones que has firmado</h1>

        @if ($petitions->isEmpty())
            <div class="alert alert-info">
                Todavía no has firmado ninguna petición.
                <a href="{{ route('peticiones.index') }}">Descubre peticiones</a>
            </div>
        @endif

        @foreach ($petitions as $petition)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">

                        <!-- Imagen -->
                        <div class="col-12 col-lg-3 mb-3 mb-lg-0">
                            @if ($petition->image)
                                <img class="img-fluid rounded"
                                     src="{{ asset('peticiones/' . $petition->image) }}"
                                     alt="{{ $petition->titulo }}">
                            @endif
                        </div>

                        <!-- Texto -->
                        <div class="col-12 col-lg-9">
                        <span class="badge bg-success mb-2">
                            <i class="bi bi-check-lg"></i> Firmada
                            @if ($petition->pivot->created_at)
                                el {{ $petition->pivot->created_at->format('d/m/Y') }}
                            @endif
                        </span>

                            <h4 class="card-title">{{ $petition->titulo }}</h4>
                            <p class="card-text">{{ Str::limit($petition->descripcion, 200) }}</p>
                            <p>
                                <strong>{{ $petition->firmantes ?? 0 }} personas han firmado</strong>
                                <span class="text-muted">de un objetivo de 300.000 firmas</span>
                            </p>
                            <a href="{{ route('peticiones.show', $petition->id) }}" class="btn btn-danger">Ver petición</a>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

        <div class="d-flex justify-content-center">
            {{ $petitions->links() }}
        </div>

    </div>
@endsection

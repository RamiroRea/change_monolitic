@extends('layouts.public')

@section('content')
<div class="container text-center my-5 py-5">
    <h1 class="display-1 fw-bold text-danger">404</h1>
    <h2 class="mb-3">Esta página no existe</h2>
    <p class="text-muted mb-4">Puede que la dirección esté mal escrita o que la petición se haya borrado.</p>
    <a href="{{ route('home') }}" class="btn btn-danger me-2">Ir al inicio</a>
    <a href="{{ route('peticiones.index') }}" class="btn btn-outline-secondary">Ver peticiones</a>
</div>
@endsection

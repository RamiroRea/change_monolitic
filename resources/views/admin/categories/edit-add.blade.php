@extends('layouts.admin')

{{-- Un solo formulario para crear y editar: si $category es null, es una categoría nueva --}}

@section('content')
<a href="{{ route('admincategories.index') }}" class="btn btn-sm btn-outline-secondary mb-3">← Volver</a>

<h1 class="h3 mb-4">{{ $category ? 'Editar categoría' : 'Nueva categoría' }}</h1>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ $category ? route('admincategories.update', $category->id) : route('admincategories.store') }}" method="POST">
            @csrf
            @if ($category)
                @method('PUT')
            @endif

            <div class="mb-4">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $category->name ?? '') }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger">{{ $category ? 'Guardar cambios' : 'Crear categoría' }}</button>
        </form>
    </div>
</div>
@endsection

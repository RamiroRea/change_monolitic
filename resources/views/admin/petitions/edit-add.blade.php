@extends('layouts.admin')

{{-- Un solo formulario para crear y editar: si $petition es null, es una petición nueva --}}

@section('content')
<a href="{{ route('admin.petitions.index') }}" class="btn btn-sm btn-outline-secondary mb-3">← Volver</a>

<h1 class="h3 mb-4">{{ $petition ? 'Editar petición' : 'Nueva petición' }}</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ $petition ? route('admin.petitions.update', $petition->id) : route('admin.petitions.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if ($petition)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" id="titulo" name="titulo"
                       class="form-control @error('titulo') is-invalid @enderror"
                       value="{{ old('titulo', $petition->titulo ?? '') }}">
                @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="destinatario" class="form-label">¿A quién va dirigida?</label>
                <input type="text" id="destinatario" name="destinatario"
                       class="form-control @error('destinatario') is-invalid @enderror"
                       value="{{ old('destinatario', $petition->destinatario ?? '') }}">
                @error('destinatario') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <!-- Categoría: sale seleccionada la que tiene la petición -->
                <div class="col-md-6 mb-3">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select id="categoria_id" name="categoria_id"
                            class="form-select @error('categoria_id') is-invalid @enderror">
                        <option value="">-- Elige una --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('categoria_id', $petition->categoria_id ?? '') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Estado: solo el admin puede elegirlo -->
                <div class="col-md-6 mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror">
                        <option value="pendiente" @selected(old('estado', $petition->estado ?? 'pendiente') == 'pendiente')>Pendiente</option>
                        <option value="aceptada" @selected(old('estado', $petition->estado ?? '') == 'aceptada')>Aceptada</option>
                    </select>
                    @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="6"
                          class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $petition->descripcion ?? '') }}</textarea>
                @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="files" class="form-label">
                    {{ $petition ? 'Cambiar imágenes (opcional, máximo 5, de 5 MB cada una)' : 'Imágenes (mínimo 1, máximo 5, de 5 MB cada una)' }}
                </label>

                @if ($petition && $petition->files->count() > 0)
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @foreach ($petition->files as $foto)
                            <img src="{{ asset($foto->file_path) }}" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
                        @endforeach
                    </div>
                    <div class="form-text mb-2">Si eliges imágenes nuevas, sustituirán a estas.</div>
                @endif

                <input type="file" id="files" name="files[]" multiple accept="image/*"
                       class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror">
                @error('files') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @error('files.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger">{{ $petition ? 'Guardar cambios' : 'Crear petición' }}</button>
        </form>
    </div>
</div>
@endsection

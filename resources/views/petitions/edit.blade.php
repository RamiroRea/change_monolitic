@extends('layouts.public')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <h1 class="mb-4">Editar petición</h1>

            <form action="{{ route('peticiones.update', $petition->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" id="titulo" name="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $petition->titulo) }}">
                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="destinatario" class="form-label">¿A quién va dirigida?</label>
                    <input type="text" id="destinatario" name="destinatario"
                           class="form-control @error('destinatario') is-invalid @enderror"
                           value="{{ old('destinatario', $petition->destinatario) }}">
                    @error('destinatario') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select id="categoria_id" name="categoria_id"
                            class="form-select @error('categoria_id') is-invalid @enderror">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('categoria_id', $petition->categoria_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="6"
                              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $petition->descripcion) }}</textarea>
                    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="files" class="form-label">Cambiar imágenes (opcional, máximo 5, de 5 MB cada una)</label>

                    <!-- Imágenes actuales -->
                    @if ($petition->files->count() > 0)
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @foreach ($petition->files as $foto)
                                <img src="{{ asset($foto->file_path) }}" class="img-thumbnail"
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            @endforeach
                        </div>
                        <div class="form-text mb-2">Si eliges imágenes nuevas, sustituirán a estas.</div>
                    @endif

                    <input type="file" id="files" name="files[]" multiple accept="image/*"
                           class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror">
                    @error('files') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @error('files.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-danger">Guardar cambios</button>
                <a href="{{ route('peticiones.show', $petition->id) }}" class="btn btn-outline-secondary ms-2">Cancelar</a>
            </form>

        </div>
    </div>
</div>
@endsection

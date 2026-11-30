@extends('layouts.public')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <h1 class="mb-4">Inicia una petición</h1>

            <!-- enctype es OBLIGATORIO para subir archivos -->
            <form action="{{ route('peticiones.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" id="titulo" name="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo') }}">
                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="destinatario" class="form-label">¿A quién va dirigida?</label>
                    <input type="text" id="destinatario" name="destinatario"
                           class="form-control @error('destinatario') is-invalid @enderror"
                           value="{{ old('destinatario') }}">
                    @error('destinatario') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select id="categoria_id" name="categoria_id"
                            class="form-select @error('categoria_id') is-invalid @enderror">
                        <option value="">-- Elige una --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('categoria_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="6"
                              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion') }}</textarea>
                    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="files" class="form-label">Imágenes (mínimo 1, máximo 5, de 5 MB cada una)</label>
                    <!-- files[] + multiple: permite elegir varias imágenes a la vez -->
                    <input type="file" id="files" name="files[]" multiple accept="image/*"
                           class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror">
                    @error('files') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @error('files.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-danger">Publicar petición</button>
            </form>

        </div>
    </div>
</div>
@endsection

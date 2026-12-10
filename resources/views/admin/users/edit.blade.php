@extends('layouts.admin')

@section('content')
<a href="{{ route('adminusers.index') }}" class="btn btn-sm btn-outline-secondary mb-3">← Volver</a>

<h1 class="h3 mb-4">Editar usuario</h1>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('adminusers.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $user->email) }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="role_id" class="form-label">Rol</label>
                <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                    <option value="1" @selected(old('role_id', $user->role_id) == 1)>Usuario</option>
                    <option value="2" @selected(old('role_id', $user->role_id) == 2)>Administrador</option>
                </select>
                @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger">Guardar cambios</button>
        </form>
    </div>
</div>
@endsection

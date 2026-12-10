@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Peticiones</h1>
        <a href="{{ route('admin.petitions.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Nueva petición</a>
    </div>

    <!-- Filtro por estado -->
    <div class="btn-group mb-3">
        <a href="{{ route('admin.petitions.index') }}" class="btn btn-sm {{ $estado ? 'btn-outline-secondary' : 'btn-secondary' }}">Todas</a>
        <a href="{{ route('admin.petitions.index', ['estado' => 'pendiente']) }}"
           class="btn btn-sm {{ $estado == 'pendiente' ? 'btn-secondary' : 'btn-outline-secondary' }}">Pendientes</a>
        <a href="{{ route('admin.petitions.index', ['estado' => 'aceptada']) }}"
           class="btn btn-sm {{ $estado == 'aceptada' ? 'btn-secondary' : 'btn-outline-secondary' }}">Aceptadas</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Creada por</th>
                    <th class="text-end">Firmas</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($petitions as $petition)
                    <tr>
                        <td>{{ $petition->id }}</td>
                        <td>{{ Str::limit($petition->titulo, 40) }}</td>
                        <td>{{ $petition->category->name ?? '—' }}</td>
                        <td>{{ $petition->user->name ?? '—' }}</td>
                        <td class="text-end">{{ $petition->firmantes }}</td>
                        <td>
                            <!-- Botón que cambia el estado (pendiente <-> aceptada) -->
                            <form action="{{ route('admin.petitions.estado', $petition->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" title="Cambiar estado"
                                        class="btn btn-sm {{ $petition->estado == 'aceptada' ? 'btn-success' : 'btn-warning' }}">
                                    {{ ucfirst($petition->estado) }} <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.petitions.show', $petition->id) }}" class="btn btn-sm btn-outline-secondary" title="Ver"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.petitions.edit', $petition->id) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.petitions.delete', $petition->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Borrar"
                                        onclick="return confirm('¿Seguro que quieres borrar esta petición?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No hay peticiones.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $petitions->links() }}
    </div>
@endsection

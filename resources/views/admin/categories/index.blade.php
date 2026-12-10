@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Categorías</h1>
    <a href="{{ route('admincategories.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Nueva categoría</a>
</div>

<div class="card">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th class="text-end">Peticiones</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td class="text-end">{{ $category->petitions_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admincategories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>

                        @if ($category->petitions_count > 0)
                            <!-- Con peticiones no se puede borrar -->
                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                    title="No se puede borrar: tiene peticiones"><i class="bi bi-trash"></i></button>
                        @else
                            <form action="{{ route('admincategories.delete', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Borrar"
                                        onclick="return confirm('¿Seguro que quieres borrar esta categoría?')"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No hay categorías.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $categories->links() }}
</div>
@endsection

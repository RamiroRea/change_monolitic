@extends('layouts.admin')

@section('content')
<h1 class="h3 mb-3">Usuarios</h1>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th class="text-end">Creadas</th>
                    <th class="text-end">Firmadas</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->role_id == 2)
                                <span class="badge bg-danger">Admin</span>
                            @else
                                <span class="badge bg-secondary">Usuario</span>
                            @endif
                        </td>
                        <td class="text-end">{{ $user->petitions_count }}</td>
                        <td class="text-end">{{ $user->firmas_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('adminusers.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>

                            @if ($user->id == Auth::id() || $user->firmas_count > 0 || $user->petitions_count > 0)
                                <!-- No se puede borrar: es uno mismo, o tiene firmas o peticiones -->
                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                        title="No se puede borrar"><i class="bi bi-trash"></i></button>
                            @else
                                <form action="{{ route('adminusers.delete', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Borrar"
                                            onclick="return confirm('¿Seguro que quieres borrar este usuario?')"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No hay usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $users->links() }}
</div>
@endsection

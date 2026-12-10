@extends('layouts.admin')

@section('content')
<a href="{{ route('admin.petitions.index') }}" class="btn btn-sm btn-outline-secondary mb-3">← Volver</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <h1 class="h3">{{ $petition->titulo }}</h1>
            <span class="badge {{ $petition->estado == 'aceptada' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($petition->estado) }}</span>
        </div>

        <p class="text-muted mb-1">Para: {{ $petition->destinatario }}</p>
        <p class="text-muted">
            Categoría: {{ $petition->category->name ?? '—' }}
            · Creada por: {{ $petition->user->name ?? '—' }}
            · {{ $petition->created_at?->format('d/m/Y') }}
        </p>
        <p>{{ $petition->descripcion }}</p>

        <!-- Imágenes -->
        @if ($petition->files->count() > 0)
            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach ($petition->files as $foto)
                    <img src="{{ asset($foto->file_path) }}" class="img-thumbnail" style="width: 160px; height: 120px; object-fit: cover;">
                @endforeach
            </div>
        @endif

        <a href="{{ route('admin.petitions.edit', $petition->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
    </div>
</div>

<!-- Quién la ha firmado (tabla petition_user) -->
<h2 class="h5">Firmas ({{ $petition->firmas->count() }})</h2>
<div class="card">
    <ul class="list-group list-group-flush">
        @forelse ($petition->firmas as $user)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $user->name }} <span class="text-muted small">({{ $user->email }})</span></span>
                <span class="text-muted small">{{ $user->pivot->created_at?->format('d/m/Y H:i') }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">Nadie ha firmado todavía.</li>
        @endforelse
    </ul>
</div>
@endsection

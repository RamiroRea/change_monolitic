@extends('layouts.admin')
@section('content')
    <style>
        .imagen{
            width: 100%;
            height: 100%;
        }
    </style>
    <div class="container">
        <h2 class="py-5 text-center">petitiones Creadas</h2>
        <div class="mb-3">
            <a href="{{ route('admin.petitions.create') }}" class="btn btn-success">Agregar Petición</a>
        </div>

        <div class="">
            @foreach($petitions as $petition)
                <div class="card flex-row m-auto mb-2">

                    <div class="w-25">
                        <img class="card-img-left imagen" src="{{asset('/petitions/'. $petition->files()->first()->name)}}"/>
                    </div>

                    <div class="card-body my-auto mx-4">
                        <h4 class="card-title h5 h4-sm">{{$petition->titulo}}</h4>
                        <p class="card-text">{{$petition->descripcion}}</p>

                        <p class="card-text"><strong>Destinatario:</strong> {{$petition->destinatario}}</p>
                        <p class="card-text"><strong>Firmantes:</strong> {{$petition->firmantes}}</p>
                        <p class="card-text"><strong>Estado:</strong> {{$petition->estado}}</p>
                        <a href="{{ route('admin.petitions.show', $petition->id) }}" class="btn btn-danger">Ver detalle</a>
                        <a href="{{ route('admin.petitions.edit', $petition->id) }}" class="btn btn-danger">Update</a>
                        <form method="post" action="{{ route('admin.petitions.delete', $petition->id)}}">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <button onclick="return confirm('Are you sure?')" type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>

            @endforeach
            {!! $petitions->links() !!}
        </div>

    </div>

@endsection




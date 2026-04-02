@extends('layouts.app')

@section('content')
    <div class="d-flex">

        @include('components.sidebar')

        <div class="flex-grow-1">

            @include('components.topbar')

            <main class="p-4">

                <div class="d-flex justify-content-between mb-3">
                    <h4>Registro de Personas</h4>

                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPersona">

                        <i class="bi bi-person-add"></i> Nuevo

                    </button>
                </div>
                <form method="GET" action="{{ route('registrador.personas.index') }}">

                    <div class="row mb-3">

                        <div class="col-md-4">

                            <input type="text" name="buscar" class="form-control"
                                placeholder="Buscar por DNI, nombre o apellido..." value="{{ request('buscar') }}">

                        </div>

                        <div class="col-md-2">
                            <button class="btn btn-primary">
                                <i class="bi bi-search me-2"></i>Buscar
                            </button>
                        </div>

                    </div>

                </form>
                @include('components.alert-errors')

                <table class="table table-striped table-hover">

                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>DNI</th>
                            <th>Nombres </th>
                            <th>Apellidos</th>
                            <th>Genero</th>
                            <th>Estado</th>
                            <th width="150">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($personas as $persona)
                            <tr>

                                <td>{{ $personas->firstItem() + $loop->index }}</td>
                                <td>{{ $persona->dni }}</td>
                                <td>{{ $persona->p_nombre }} {{ $persona->s_nombre }}</td>
                                <td>{{ $persona->p_apellido }} {{ $persona->s_apellido }}</td>
                                <td>{{ $persona->genero->tipo_genero ?? '' }}</td>
                                <td>
                                    @switch($persona->estado->estado ?? '')
                                        @case('Vivo')
                                            <span class="badge bg-success">Vivo</span>
                                        @break

                                        @case('Fallecido')
                                            <span class="badge bg-danger">Fallecido</span>
                                        @break

                                        @default
                                            <span class="badge bg-secondary">Sin estado</span>
                                    @endswitch
                                </td>


                                <td>

                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEditar2{{ $persona->id_persona }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>

                                    <form action="{{ route('registrador.personas.destroy', $persona->id_persona) }}"
                                        method="POST" style="display:inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Eliminar usuario?')">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>

                                    </form>

                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>
                <div class="mt-3">
                    {{ $personas->links() }}
                </div>
            </main>

        </div>

    </div>
@include('registrador.personas.modal-insert')
@foreach ($personas as $persona)
        @include('registrador.personas.modal-editar')
    @endforeach
@endsection

@extends('layouts.app')

@section('content')
    <div class="d-flex">

        @include('components.sidebar')

        <div class="flex-grow-1">

            @include('components.topbar')

            <main class="p-4">

                <div class="d-flex justify-content-between mb-3">
                    <h4>Registro de Nacimientos</h4>

                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNacimiento">

                        <i class="bi bi-person-add"></i> Nuevo

                    </button>
                </div>
                <form method="GET" action="{{ route('registrador.nacimiento.index') }}">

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
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle text-center">

                        <thead">
                            <tr>
                                <th>N°</th>
                                <th>Fecha de Nacimiento</th>
                                <th>Nacido </th>
                                <th>Padre</th>
                                <th>Madre</th>
                                <th>Lugar de Nacimiento</th>
                                <th>Declarante</th>
                                <th width="100">Acciones</th>
                            </tr>
                            </thead>

                            <tbody>

                                @foreach ($nacimientos as $nacimiento)
                                    <tr>

                                        <td>{{ $nacimientos->firstItem() + $loop->index }}</td>
                                        <td>{{ $nacimiento->fecha_nacimiento }}</td>
                                        <td>{{ $nacimiento->personaNino->p_nombre ?? ('' ?? '') }}
                                            {{ $nacimiento->personaNino->s_nombre ?? '' }}
                                            {{ $nacimiento->personaNino->p_apellido ?? '' }}
                                            {{ $nacimiento->personaNino->s_apellido ?? '' }}
                                        </td>
                                        <td>{{ $nacimiento->personaPadre->p_nombre ?? '' }}
                                            {{ $nacimiento->personaPadre->s_nombre ?? '' }}
                                            {{ $nacimiento->personaPadre->p_apellido ?? '' }}
                                            {{ $nacimiento->personaPadre->s_apellido ?? '' }}
                                        </td>
                                        <td>{{ $nacimiento->personaMadre->p_nombre ?? '' }}
                                            {{ $nacimiento->personaMadre->s_nombre ?? '' }}
                                            {{ $nacimiento->personaMadre->p_apellido ?? '' }}
                                            {{ $nacimiento->personaPadre->s_apellido ?? '' }}
                                        </td>
                                        <td>{{ $nacimiento->lugarocurrencia->lugar ?? '' }} </td>
                                        <td>{{ $nacimiento->personaDeclarante->p_nombre ?? '' }}
                                            {{ $nacimiento->personaDeclarante->s_nombre ?? '' }}
                                            {{ $nacimiento->personaDeclarante->p_apellido ?? '' }}
                                            {{ $nacimiento->personaDeclarante->s_apellido ?? '' }}
                                        </td>

                                        <td>

                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalEditar2{{ $nacimiento->id_acta }}">
                                                <i class="bi bi-pencil-fill"></i>
                                            </button>

                                            <form
                                                action="{{ route('registrador.personas.destroy', $nacimiento->id_acta) }}"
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
                </div>
                <div class="mt-3">
                    {{ $nacimientos->links() }}
                </div>
            </main>

        </div>

    </div>
   @include('registrador.nacimiento.modal-insertar') {{--
@foreach ($personas as $persona)
        @include('registrador.personas.modal-editar')
    @endforeach --}}
@endsection

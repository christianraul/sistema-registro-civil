@extends('layouts.dashboard-admin')
@section('title', 'Registro Usuario')
{{--@extends('layouts.app')--}}

@section('content')

    <div class="panel-usuarios-container">
        <h3 class="panel-title">Panel de Usuarios</h3>


            <div class="table-header-actions">
                <div class="search-container">
                    <div>
                        <form action="{{route('admin.usuarios.index')}}" method="GET">
                            <input type="text" name="buscar" class="form-control input-search-custom" placeholder="Buscar email..."
                                   value="{{ request('buscar') }}">
                            <button class="btn-search-blue">
                                <i class="bi bi-search mr-2"></i> Buscar</button>
                        </form>
                    </div>
                    <div>
                        <button class="btn-add-new" onclick="openModal('modalRegistro')">
                            <i class="bi bi-person-fill-add mr-2"></i> Nuevo
                        </button>
                    </div>
                </div>
            </div>


    </div>
        @include('components.ui.alert-errors')
        <h4 class="section-title">Actividad Reciente</h4>
        <div class="table-card">
            <table class="main-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>EMAIL</th>
                    <th>Nombres</th>
                    <th>Cargo</th>
                    <th>Roles</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($personales as $personal)
                    <tr>

                        <td>{{ $personal->id_personal }}</td>
                        <td>{{ $personal->usuario->email ?? '' }}</td>
                        <td>{{ $personal->persona->primer_nombre ?? '' }}
                            {{ $personal->persona->segundo_nombre ?? '' }}
                            {{ $personal->persona->primer_apellido ?? '' }}
                            {{ $personal->persona->segundo_apellido ?? '' }}
                        </td>
                        <td>{{ $personal->cargo->nombre ?? '' }}</td>
                        <td>{{ $personal->usuario->rol->nombre ?? '' }}</td>
                        <td class="acciones-tabla">
                            <button type="button" class="btn-action btn-edit" onclick="abrirEditar('{{$personal->id_personal }}',
                            '{{ $personal->usuario->email ?? '' }}',
                            '{{ $personal->usuario->rol->nombre ?? '' }}')">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            {{--<button class="btn-action btn-edit" data-bs-toggle="modal"
                                    data-bs-target="#modalEditar{{ $personal->id_personal }}">
                                <i class="bi bi-pencil-fill"></i>
                            </button>--}}
                            <form action="{{ route('admin.usuarios.destroy', $personal->id_personal) }}"
                                  method="POST" style="display:inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn-action btn-delete"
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
        <div class="paginacion-tabla-usuario">
            {{ $personales->links() }}
        </div>
@endsection
@push('modals')
    @include('admin.usuarios.modal')
    @include('admin.usuarios.modal-edit')
@endpush



    {{--<div class="d-flex">

        @include('components.sidebar')

        <div class="flex-grow-1">

            @include('components.topbar')

            <main class="p-4">

                <div class="d-flex justify-content-between mb-3">
                    <h4>Registradores</h4>

                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUsuario">

                        <i class="bi bi-person-add"></i> Nuevo

                    </button>
                </div>
                <form method="GET" action="{{ route('admin.usuarios.index') }}">

                    <div class="row mb-3">

                        <div class="col-md-4">

                            <input type="text" name="buscar" class="form-control" placeholder="Buscar usuario..."
                                value="{{ request('buscar') }}">

                        </div>

                        <div class="col-md-2">
                            <button class="btn btn-primary">
                               <i class="bi bi-search me-2"></i> Buscar
                            </button>
                        </div>

                    </div>

                </form>
                @include('components.alert-errors')

                <table class="table table-striped table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Usuario</th>
                            <th width="150">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($usuarios as $usuario)
                            <tr>

                                <td>{{ $usuario->id_usuario }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->rol->tipo ?? '' }}</td>
                                <td>

                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalEditar{{ $usuario->id_usuario }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>

                                    <form action="{{ route('admin.usuarios.destroy', $usuario->id_usuario) }}"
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

            </main>

        </div>

    </div>

    @include('admin.usuarios.modal')
    @foreach ($usuarios as $usuario)
        @include('admin.usuarios.modal-edit')
    @endforeach--}}


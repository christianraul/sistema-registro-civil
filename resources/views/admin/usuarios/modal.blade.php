<div id="modalRegistro" class="modal-overlay">
    <div class="modal-dialog-animated">
        <div class="modal-header-blue">
            <span class="modal-title"><i class="bi bi-person-fill-add mr-2"></i> Registro de Nuevo Usuario</span>
            <button class="close-modal" onclick="closeModal('modalRegistro')">×</button>
        </div>

        <form method="POST" action="{{ route('admin.usuarios.store') }}" id="formRegistroUsuario" class="modal-body">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="label-input"><b>Cargo</b></label>
                    <select id="id_cargo" name="id_cargo" class="form-control">
                        <option value="">-- Seleccionar --</option>
                        @foreach ($cargos as $cargo)
                            <option value="{{ $cargo->id_cargo }}">
                                {{ $cargo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <br>
                <label class="label-input"><b>Nombres del Usuario</b></label>
                <br>
                <div class="grupo-busqueda-ajustado">
                    <select id="id_persona" name="id_persona" class="form-control select2-buscable select-cargo" style="width: 100%;">
                        <option value="">-- Seleccionar --</option>
                        @foreach ($personas as $persona)
                            <option value="{{ $persona->id_persona }}">
                                {{ $persona->primer_nombre }}
                                {{ $persona->segundo_nombre }}
                                {{ $persona->primer_apellido }}
                                {{ $persona->segundo_apellido }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn-lupa-institucional">
                        <i class="bi bi-person-plus-fill"></i>
                    </button>
                </div>
                <div class="form-group">
                    <label class="label-input"><b>Email</b></label>
                    <input type="email" id="reg-email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="label-input"><b>Contraseña</b></label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="label-input"><b>Rol</b></label>
                    <select id="id_rol" name="id_rol" class="form-control">
                        <option value="">-- Seleccionar --</option>
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->id_rol }}">
                                {{ $rol->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer-btns">
                <button type="button" class="btn-cancel" onclick="closeModal('modalRegistro')">Cancelar</button>
                <button type="submit" class="btn-confirm-blue">Guardar Usuario</button>
            </div>
        </form>
    </div>
</div>



{{--

<div class="modal fade" id="modalUsuario">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST" action="{{ route('admin.usuarios.store') }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Nuevo Registrador</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="mb-2"><b>Email</b></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2"><b>Contraseña</b></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2"><b>Rol</b></label>

                        <select name="id_rol_fk" class="form-control">

                            @foreach ($roles as $rol)
                                <option value="{{ $rol->id_rol }}">
                                    {{ $rol->tipo }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button class="btn btn-success">
                        Guardar
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
--}}

<div id="modalEditar" class="modal-overlay">
    <div class="modal-dialog-animated">
        <div class="modal-header-blue" style="background-color: #0000a5; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; border-top-left-radius: 8px; border-top-right-radius: 8px;">
            <h5 style="margin: 0; font-size: 1.2rem;">Actualizar Datos de Usuario</h5>
            <button type="button" class="close-modal" onclick="closeModal('modalEditar')" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>

        <div class="modal-body" style="padding: 20px; background-color: #f9f9f9;">
            <form id="formEditar" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 15px;">
                    <label style="display: block; color: #0000a5; font-weight: bold; margin-bottom: 5px;">Correo Electrónico</label>
                    <input type="email" name="email" id="edit_email" class="form-control"
                           style="width: 100%; border: 1px solid #0000a5; border-radius: 6px; padding: 10px;" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; color: #0000a5; font-weight: bold; margin-bottom: 5px;">Nombres</label>
                    <input type="text" name="usuario" id="edit_usuario" class="form-control"
                           style="width: 100%; border: 1px solid #0000a5; border-radius: 6px; padding: 10px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #0000a5; font-weight: bold; margin-bottom: 5px;">Cargo / Rol</label>
                    <select name="rol" id="edit_rol" class="form-control" style="width: 100%; border: 1px solid #0000a5; border-radius: 6px; padding: 10px;">
                        <option value="Administrador">Administrador</option>
                        <option value="Registrador">Registrador</option>
                        <option value="Consulta">Consulta</option>
                    </select>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #ddd; padding-top: 15px;">
                    <button type="button" onclick="closeModal('modalEditar')"
                            style="background-color: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                        Cancelar
                    </button>
                    <button type="submit"
                            style="background-color: #006b44; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold;">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


@foreach ($personales as $persona)

    {{--<div class="modal fade" id="modalEditar{{ $usuario->id_usuario }}" tabindex="-1">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form action="{{ route('admin.usuarios.update', $usuario->id_usuario) }}" method="POST">

                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="mb-2"><b>Editar Email:</b></label>
                            <input type="email" name="email" value="{{ $usuario->email }}" class="form-control">
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-success">
                                Actualizar
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>--}}
@endforeach

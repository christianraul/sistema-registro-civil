<div id="modalRegistro" class="modal-overlay">
    <div class="modal-container modal-large">
        <div class="modal-header-blue">
            <span class="modal-title">📝 Registro de Nuevo Usuario</span>
            <button class="close-modal" onclick="closeModal('modalRegistro')">×</button>
        </div>

        <form id="formRegistroUsuario" class="modal-body">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>DNI</label>
                    <input type="text" id="reg-dni" placeholder="8 dígitos" maxlength="8" required>
                </div>
                <div class="form-group">
                    <label>Cargo / Rol</label>
                    <select id="reg-rol">
                        <option value="Registrador">Registrador</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nombres</label>
                    <input type="text" id="reg-nombres" placeholder="Nombres completos" required>
                </div>
                <div class="form-group">
                    <label>Apellido Paterno</label>
                    <input type="text" id="reg-paterno" placeholder="Primer apellido" required>
                </div>
                <div class="form-group">
                    <label>Apellido Materno</label>
                    <input type="text" id="reg-materno" placeholder="Segundo apellido" required>
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" id="reg-pass" placeholder="********" required>
                </div>
            </div>

            <div class="modal-footer-btns">
                <button type="button" class="btn-cancel" onclick="closeModal('modalRegistro')">Cancelar</button>
                <button type="submit" class="btn-confirm-blue">Guardar Usuario</button>
            </div>
        </form>
    </div>
</div>

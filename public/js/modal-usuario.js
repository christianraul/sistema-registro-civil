// --- TUS FUNCIONES EXISTENTES (Mantenlas así) ---
function openModal(id) {
    const el = document.getElementById(id);
    if (el) {
        el.classList.add('active');
        document.body.style.overflow = 'hidden'; // Bloquea el scroll del fondo
    }
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (el) {
        el.classList.remove('active');
        // Solo devuelve el scroll si no hay otros modales abiertos
        if (!document.querySelector('.modal-overlay.active')) {
            document.body.style.overflow = 'auto';
        }
    }
}

/**
 * Esta función prepara el modal con los datos del usuario seleccionado
 */
window.abrirEditar = function(id, email, rol, usuario, cargo) {
    const form = document.getElementById('formEditar');

    if (!form) {
        console.error('No existe #formEditar');
        return;
    }

    form.action = '/usuarios/' + id;

    document.getElementById('edit_email').value = email;
    document.getElementById('edit_rol').value = rol;
    document.getElementById('edit_usuario').value = usuario;
    document.getElementById('edit_cargo').value=cargo;

    openModal('modalEditar');
};

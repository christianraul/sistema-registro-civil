function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('mini');

    // Si cerramos el sidebar, cerramos todos los submenús abiertos
    if (sidebar.classList.contains('mini')) {
        const openMenus = document.querySelectorAll('.has-submenu.open');
        openMenus.forEach(menu => menu.classList.remove('open'));
    }
}

function toggleSubmenu(menuId) {
    const sidebar = document.getElementById('sidebar');
    const menu = document.getElementById(menuId);

    // Si está en modo mini, primero lo expandimos para que se vea el despliegue
    if (sidebar.classList.contains('mini')) {
        sidebar.classList.remove('mini');
    }

    // Cerramos los otros submenús para que solo uno esté abierto a la vez (opcional)
    const allMenus = document.querySelectorAll('.has-submenu');
    allMenus.forEach(m => {
        if (m.id !== menuId) m.classList.remove('open');
    });

    // Alternamos el estado del menú actual
    menu.classList.toggle('open');
}

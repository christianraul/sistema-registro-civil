$(document).ready(function() {
    $('.select-cargo').select2({
        dropdownParent: $('#modalRegistro'), // IMPORTANTE: Para que se vea dentro del modal
        placeholder: "-- Buscar Usuario --",
        allowClear: true,
        width: '100%',
        // No añadimos 'ajax' porque los datos ya están en el HTML
    });
});

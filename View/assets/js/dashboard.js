// Interacciones del panel principal
$(function () {
    // Marcar la vista actual en la navegación.
    $('.sidebar-menu-link').each(function () {
        var activo = new URL(this.href).pathname === window.location.pathname;
        $(this).toggleClass('active', activo);
        if (activo) $(this).attr('aria-current', 'page');
    });

    $('#desktop-sidebar-toggle').on('click', function () {
        var minimizado = document.body.classList.toggle('sidebar-minimized');
        $(this).attr('aria-label', minimizado ? 'Mostrar menú' : 'Ocultar menú');
        $(this).find('i').attr('class', minimizado ? 'bi bi-chevron-bar-right' : 'bi bi-chevron-bar-left');
    });

    // Pedir confirmación antes de cerrar sesión
    $('#formCerrarSesion').on('submit', function (evento) {
        if ($(this).data('confirmado')) return;
        evento.preventDefault();
        var formulario = this;
        Swal.fire({
            text: '¿Desea cerrar sesión?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b493c',
            cancelButtonColor: '#85776a',
            confirmButtonText: 'Cerrar sesión',
            cancelButtonText: 'Cancelar'
        }).then(function (resultado) {
            if (resultado.isConfirmed) {
                if ($(formulario).find('input[name="btnCerrarSesion"]').length === 0) {
                    $('<input>', { type: 'hidden', name: 'btnCerrarSesion', value: '1' }).appendTo(formulario);
                }
                $(formulario).data('confirmado', true);
                formulario.submit();
            }
        });
    });

});

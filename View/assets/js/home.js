$(document).on('click', '.btn-ver-mas', function () {
    const boton = $(this);
    $('#modalPlatoNombre').text(boton.attr('data-nombre'));
    $('#modalPlatoDescripcion').text(boton.attr('data-descripcion'));
    $('#modalPlatoImagen').attr('src', boton.attr('data-imagen')).attr('alt', boton.attr('data-nombre'));
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPlato')).show();
});

$(document).on('click', '.btn-agregar-carrito, .btn-quitar-carrito, .btn-cantidad-carrito, .btn-vaciar-carrito', function () {
    const boton = $(this);
    const esQuitar = boton.hasClass('btn-quitar-carrito');
    const esCantidad = boton.hasClass('btn-cantidad-carrito');
    const esVaciar = boton.hasClass('btn-vaciar-carrito');
    if (esVaciar && !window.confirm('¿Deseas quitar todos los platos del carrito?')) return;
    const datos = {
        platoId: boton.attr('data-id'),
        action: esVaciar ? 'btnVaciarCarrito' : esQuitar ? 'btnQuitarPlatoCarrito' : esCantidad ? 'btnActualizarCantidad' : 'btnAgregarPlatoCarrito',
        tokenCarrito: $('#datosCarrito').attr('data-token')
    };
    if (esCantidad) datos.cantidad = boton.closest('tr').find('.cantidad-carrito').val();
    boton.prop('disabled', true);
    $.ajax({
        url: '../../Controller/CarritoController.php',
        type: 'POST', dataType: 'json', data: datos,
        success: function (respuesta) {
            if (respuesta.success) location.reload();
            else mostrarErrorCarrito(respuesta.mensaje);
        },
        error: function (xhr) {
            mostrarErrorCarrito(xhr.responseJSON && xhr.responseJSON.mensaje ? xhr.responseJSON.mensaje : 'No se pudo actualizar el carrito. Intente nuevamente.');
        },
        complete: function () { boton.prop('disabled', false); }
    });
});

function mostrarErrorCarrito(mensaje) {
    $('#mensajeCarrito').text(mensaje).removeClass('d-none');
}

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
    const datos = {
        platoId: boton.attr('data-id'),
        action: esVaciar ? 'btnVaciarCarrito' : esQuitar ? 'btnQuitarPlatoCarrito' : esCantidad ? 'btnActualizarCantidad' : 'btnAgregarPlatoCarrito',
        tokenCarrito: $('#datosCarrito').attr('data-token')
    };
    if (esCantidad) datos.cantidad = boton.closest('tr').find('.cantidad-carrito').val();

    if (esVaciar) {
        Swal.fire({
            text: '¿Deseas quitar todos los platos del carrito?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b493c',
            cancelButtonColor: '#85776a',
            confirmButtonText: 'Aceptar',
            cancelButtonText: 'Cancelar'
        }).then(function (resultado) {
            if (resultado.isConfirmed) EjecutarAccionCarrito(datos, boton);
        });
        return;
    }

    EjecutarAccionCarrito(datos, boton);
});

function EjecutarAccionCarrito(datos, boton) {
    boton.prop('disabled', true);
    $.ajax({
        url: '../../Controller/CarritoController.php',
        type: 'POST', dataType: 'json', data: datos,
        success: function (respuesta) {
            if (respuesta.success) location.reload();
            else MostrarErrorCarrito(respuesta.mensaje);
        },
        error: function (xhr) {
            MostrarErrorCarrito(xhr.responseJSON && xhr.responseJSON.mensaje ? xhr.responseJSON.mensaje : 'No se pudo actualizar el carrito. Intente nuevamente.');
        },
        complete: function () { boton.prop('disabled', false); }
    });
}

function MostrarErrorCarrito(mensaje) {
    Swal.fire({
        text: mensaje,
        icon: 'error',
        confirmButtonColor: '#3b493c',
        confirmButtonText: 'Aceptar'
    });
}

// ----- Filtros del catálogo: búsqueda por nombre + disponibilidad -----
function AplicarFiltrosCatalogo() {
    const texto = $('#txtBuscarPlato').val().trim().toLowerCase();
    const disponibilidad = $('#selDisponibilidad').val();
    let visibles = 0;

    $('.plato-catalogo').each(function () {
        const coincideNombre = $(this).attr('data-nombre').includes(texto);
        const estaDisponible = $(this).attr('data-disponible') === '1';
        const coincideDisponibilidad =
            disponibilidad === 'todos' ||
            (disponibilidad === 'disponibles' && estaDisponible) ||
            (disponibilidad === 'agotados' && !estaDisponible);

        const mostrar = coincideNombre && coincideDisponibilidad;
        $(this).toggleClass('d-none', !mostrar);
        if (mostrar) visibles++;
    });

    $('#sinResultadosCatalogo').toggleClass('d-none', visibles > 0);
}

$('#txtBuscarPlato').on('input', AplicarFiltrosCatalogo);
$('#selDisponibilidad').on('change', AplicarFiltrosCatalogo);

$('#selOrdenPlatos').on('change', function () {
    const orden = $(this).val();
    const platos = $('.plato-catalogo').get().sort(function (a, b) {
        if (orden === 'nombre') return $(a).attr('data-nombre').localeCompare($(b).attr('data-nombre'), 'es');
        if (orden === 'precioAsc') return $(a).attr('data-precio') - $(b).attr('data-precio');
        if (orden === 'precioDesc') return $(b).attr('data-precio') - $(a).attr('data-precio');
        return $(a).attr('data-orden') - $(b).attr('data-orden');
    });
    $('#catalogoPlatos').append(platos);
});
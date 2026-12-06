$(function () {
    if ($('#tablaPedidos').length && $.fn.DataTable) {
        const tabla = $('#tablaPedidos').DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'desc']],
            language: { url: '../assets/json/datatables-es.json' },
            columnDefs: [{ targets: -1, orderable: false, searchable: false }]
        });

        $('#selFiltroEstado').on('change', function () {
            const estado = $(this).val();
            tabla.column(5).search(estado ? '^' + estado + '$' : '', true, false).draw();
        });
    }

    $.validator.addMethod('fechaEvento', function (value, element) {
        if (this.optional(element)) return true;
        const partes = value.split('T');
        const hora = partes[1] || '';
        return partes[0] >= $(element).attr('data-fecha-minima') && hora >= '07:00' && hora <= '21:00';
    }, 'Seleccione una fecha con al menos 2 días de anticipación, entre 7:00 a. m. y 9:00 p. m.');

    $.validator.addMethod('telefono', function (value, element) {
        return this.optional(element) || /^\d{4}-?\d{4}$/.test(value);
    }, 'Ingrese un teléfono de 8 dígitos');

    $('#txtTelefono').on('input', function () {
        const digitos = this.value.replace(/\D/g, '').substring(0, 8);
        this.value = digitos.length > 4 ? digitos.substring(0, 4) + '-' + digitos.substring(4) : digitos;
    });

    $('#txtNotas').on('input', function () {
        $('#contadorNotas').text(this.value.length);
    }).trigger('input');

    $('#pedidoForm').validate({
        rules: {
            txtFechaEvento: { required: true, fechaEvento: true },
            txtTelefono: { required: true, telefono: true },
            txtDireccion: { required: true, minlength: 10, maxlength: 250 },
            txtNotas: { maxlength: 500 }
        },
        messages: {
            txtFechaEvento: { required: 'La fecha del evento es obligatoria', min: 'El evento debe programarse con al menos 2 días de anticipación' },
            txtTelefono: { required: 'El teléfono es obligatorio' },
            txtDireccion: { required: 'La dirección es obligatoria', minlength: 'Ingrese al menos 10 caracteres' },
            txtNotas: { maxlength: 'Máximo 500 caracteres' }
        },
        errorElement: 'div',
        errorClass: 'login-error-message',
        errorPlacement: function (error, element) { error.insertAfter(element.closest('.login-input-group')); },
        highlight: function (element) { $(element).addClass('login-input-invalid'); },
        unhighlight: function (element) { $(element).removeClass('login-input-invalid'); },
        submitHandler: function (form) {
            $(form).find('button[type="submit"]').prop('disabled', true);
            form.submit();
        }
    });
});

$(document).on('click', '.btn-detalle-pedido', function () {
    const pedidoId = $(this).attr('data-id');
    $('#modalPedidoTitulo').text('Pedido #' + pedidoId);
    $('#modalPedidoCargando').text('Cargando detalle…').removeClass('d-none');
    $('#modalPedidoContenido').addClass('d-none');
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPedido')).show();

    EnviarAccionPedido({ action: 'btnDetallePedido', pedidoId: pedidoId }, function (respuesta) {
        $.each(respuesta.pedido, function (campo, valor) {
            $('#modalPedidoContenido [data-campo="' + campo + '"]').text(valor === '' ? '—' : valor);
        });
        const cuerpoDetalle = $('#modalPedidoDetalle').empty();
        $.each(respuesta.detalle, function (indice, linea) {
            cuerpoDetalle.append($('<tr>').append(
                $('<td>').text(linea.nombre),
                $('<td>').text(linea.cantidad),
                $('<td class="text-nowrap">').text(linea.precio),
                $('<td class="text-nowrap">').text(linea.subtotal)
            ));
        });
        $('#modalPedidoCargando').addClass('d-none');
        $('#modalPedidoContenido').removeClass('d-none');
    }, function (mensaje) {
        $('#modalPedidoCargando').text(mensaje);
    });
});

$(document).on('click', '.btn-cancelar-pedido', function () {
    const pedidoId = $(this).attr('data-id');
    Swal.fire({
        text: '¿Desea cancelar el pedido #' + pedidoId + '? Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3b493c',
        cancelButtonColor: '#85776a',
        confirmButtonText: 'Sí, cancelar',
        cancelButtonText: 'Volver'
    }).then(function (resultado) {
        if (!resultado.isConfirmed) return;
        EnviarAccionPedido({ action: 'btnCancelarPedido', pedidoId: pedidoId }, function (respuesta) {
            MostrarResultadoPedido(true, respuesta.mensaje);
        }, function (mensaje) {
            MostrarResultadoPedido(false, mensaje);
        });
    });
});

$(document).on('change', '.select-estado-pedido', function () {
    const select = $(this);
    const pedidoId = select.attr('data-id');
    const estadoNuevo = select.val();
    let texto = '¿Cambiar el pedido #' + pedidoId + ' a "' + select.find('option:selected').text() + '"? Se notificará al cliente por correo.';
    if (estadoNuevo === '4') texto += ' Al cancelarlo se devuelve el inventario de sus platos.';
    if (estadoNuevo === '3' || estadoNuevo === '4') texto += ' Después ya no podrá modificarse.';

    Swal.fire({
        text: texto,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b493c',
        cancelButtonColor: '#85776a',
        confirmButtonText: 'Cambiar estado',
        cancelButtonText: 'Cancelar'
    }).then(function (resultado) {
        if (!resultado.isConfirmed) {
            select.val(select.attr('data-actual'));
            return;
        }
        select.prop('disabled', true);
        Swal.fire({ text: 'Actualizando y notificando al cliente…', allowOutsideClick: false, didOpen: function () { Swal.showLoading(); } });
        EnviarAccionPedido({ action: 'btnCambiarEstado', pedidoId: pedidoId, estadoId: estadoNuevo }, function (respuesta) {
            MostrarResultadoPedido(true, respuesta.mensaje);
        }, function (mensaje) {
            select.val(select.attr('data-actual')).prop('disabled', false);
            MostrarResultadoPedido(false, mensaje);
        });
    });
});

function EnviarAccionPedido(datos, exito, error) {
    datos.tokenPedido = $('#datosPedido').attr('data-token');
    $.ajax({
        url: '../../Controller/PedidoController.php',
        type: 'POST',
        dataType: 'json',
        data: datos,
        success: function (respuesta) {
            if (respuesta.success) exito(respuesta);
            else error(respuesta.mensaje);
        },
        error: function (xhr) {
            error(xhr.responseJSON && xhr.responseJSON.mensaje ? xhr.responseJSON.mensaje : 'No se pudo completar la solicitud. Intente nuevamente.');
        }
    });
}

function MostrarResultadoPedido(exito, mensaje) {
    Swal.fire({
        text: mensaje,
        icon: exito ? 'success' : 'error',
        confirmButtonColor: '#3b493c',
        confirmButtonText: 'Aceptar'
    }).then(function () {
        if (exito) location.reload();
    });
}

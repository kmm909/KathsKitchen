$(function () {
    if (!$('#cuerpoCalendario').length) return;

    const nombresMes = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    const hoy = new Date();
    const fechaHoy = FormatearFechaCalendario(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
    let mesVisible = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
    let eventos = [];

    EnviarAccionPedido({ action: 'btnEventosCalendario' }, function (respuesta) {
        eventos = respuesta.eventos;
        DibujarCalendario();
    }, function (mensaje) {
        $('#mensajeCalendario').text(mensaje).removeClass('d-none');
        DibujarCalendario();
    });

    $('#btnMesAnterior').on('click', function () {
        mesVisible = new Date(mesVisible.getFullYear(), mesVisible.getMonth() - 1, 1);
        DibujarCalendario();
    });

    $('#btnMesSiguiente').on('click', function () {
        mesVisible = new Date(mesVisible.getFullYear(), mesVisible.getMonth() + 1, 1);
        DibujarCalendario();
    });

    $('#btnMesActual').on('click', function () {
        mesVisible = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
        DibujarCalendario();
    });

    // Filtro por estado: al cambiar un checkbox se vuelve a dibujar el mes (sin recargar la página).
    $('.filtro-estado').on('change', DibujarCalendario);

    function EstadosActivos() {
        return $('.filtro-estado:checked').map(function () { return this.value; }).get();
    }

    function DibujarCalendario() {
        const anio = mesVisible.getFullYear();
        const mes = mesVisible.getMonth();
        const diasDelMes = new Date(anio, mes + 1, 0).getDate();
        const espaciosInicio = (mesVisible.getDay() + 6) % 7;
        const cuerpo = $('#cuerpoCalendario').empty();
        const lista = $('#listaEventosMes').empty();
        let fila = $('<tr>');

        $('#tituloCalendario').text(nombresMes[mes] + ' ' + anio);

        const estadosActivos = EstadosActivos();

        for (let i = 0; i < espaciosInicio; i++) {
            fila.append($('<td class="dia-vacio">'));
        }

        for (let dia = 1; dia <= diasDelMes; dia++) {
            const fecha = FormatearFechaCalendario(anio, mes, dia);
            const celda = $('<td>').append($('<span class="numero-dia">').text(dia));
            if (fecha === fechaHoy) celda.addClass('dia-hoy');

            $.each(eventos, function (indice, evento) {
                if (evento.fecha !== fecha) return;
                if (estadosActivos.indexOf(String(evento.estadoId)) === -1) return;
                celda.append(CrearBotonEvento(evento, evento.hora + ' · #' + evento.id + ' ' + evento.cliente));
                lista.append($('<li>').append(CrearBotonEvento(evento, dia + ' de ' + nombresMes[mes].toLowerCase() + ', ' + evento.hora + ' · #' + evento.id + ' ' + evento.cliente)));
            });

            fila.append(celda);
            if ((espaciosInicio + dia) % 7 === 0) {
                cuerpo.append(fila);
                fila = $('<tr>');
            }
        }

        if (fila.children().length) {
            while (fila.children().length < 7) {
                fila.append($('<td class="dia-vacio">'));
            }
            cuerpo.append(fila);
        }

        if (!lista.children().length) {
            lista.append($('<li class="menu-table-note">').text('No hay eventos en este mes.'));
        }
    }

    function CrearBotonEvento(evento, texto) {
        return $('<button type="button" class="btn-detalle-pedido evento-calendario">')
            .addClass('estado-pedido-' + evento.estadoId)
            .attr('data-id', evento.id)
            .attr('title', evento.estado)
            .attr('aria-label', texto + ', ' + evento.estado)
            .text(texto);
    }

    function FormatearFechaCalendario(anio, mes, dia) {
        return anio + '-' + (mes < 9 ? '0' : '') + (mes + 1) + '-' + (dia < 10 ? '0' : '') + dia;
    }
});
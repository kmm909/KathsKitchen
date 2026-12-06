<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Model/PedidoModel.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Controller/ConfigController.php';

date_default_timezone_set('America/Costa_Rica');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$esAjaxPedido = isset($_POST['action']);
if (!isset($_SESSION['ConsecutivoUsuario'])) {
    if ($esAjaxPedido) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'mensaje' => 'Inicie sesión nuevamente.']);
    } else {
        header('Location: /KathsKitchen/View/Inicio/login.php');
    }
    exit();
}

if (!isset($_SESSION['TokenPedido'])) {
    $_SESSION['TokenPedido'] = bin2hex(random_bytes(32));
}

function EsAdministrador()
{
    return (int) ($_SESSION['ConsecutivoRol'] ?? 0) === 2;
}

function FormatearMonto($monto)
{
    return '₡' . number_format((float) $monto, 2, ',', '.');
}

function FormatearFecha($fecha)
{
    return date('d/m/Y h:i a', strtotime($fecha));
}

function FechaMinimaEvento()
{
    return date('Y-m-d', strtotime('+2 days'));
}

function ConsultarMisPedidos()
{
    return ConsultarPedidosModel(0, $_SESSION['ConsecutivoUsuario']);
}

function ConsultarPedidosAdmin()
{
    return ConsultarPedidosModel(0, 0);
}

function ConsultarEstadosPedido()
{
    return ConsultarEstadosPedidoModel();
}

function ConsultarPanelAdmin()
{
    $resumen = ConsultarResumenAdminModel();
    $ventas = ConsultarVentasMensualesModel();
    $pedidos = ConsultarPedidosModel(0, 0);
    if ($resumen === null || $ventas === null || $pedidos === null) {
        return null;
    }

    $nombresMes = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    $grafico = [];
    $mes = new DateTime('first day of this month');
    $mes->modify('-5 months');
    for ($i = 0; $i < 6; $i++) {
        $grafico[$mes->format('Y-m')] = ['mes' => $nombresMes[$mes->format('n') - 1] . ' ' . $mes->format('Y'), 'ventas' => 0];
        $mes->modify('+1 month');
    }
    foreach ($ventas as $fila) {
        if (isset($grafico[$fila['Mes']])) {
            $grafico[$fila['Mes']]['ventas'] = (float) $fila['Ventas'];
        }
    }

    $proximos = array_filter($pedidos, function ($pedido) {
        return (int) $pedido['ConsecutivoEstado'] <= 2 && strtotime($pedido['FechaEvento']) >= time();
    });
    usort($proximos, function ($a, $b) {
        return strcmp($a['FechaEvento'], $b['FechaEvento']);
    });

    return ['resumen' => $resumen, 'grafico' => array_values($grafico), 'proximos' => array_slice($proximos, 0, 5)];
}

function ConsultarEventosCalendario()
{
    $pedidos = ConsultarPedidosModel(0, 0);
    if ($pedidos === null) {
        return null;
    }
    usort($pedidos, function ($a, $b) {
        return strcmp($a['FechaEvento'], $b['FechaEvento']);
    });
    $eventos = [];
    foreach ($pedidos as $pedido) {
        $eventos[] = [
            'id' => (int) $pedido['Consecutivo'],
            'fecha' => date('Y-m-d', strtotime($pedido['FechaEvento'])),
            'hora' => date('h:i a', strtotime($pedido['FechaEvento'])),
            'cliente' => $pedido['Nombre'],
            'estadoId' => (int) $pedido['ConsecutivoEstado'],
            'estado' => $pedido['NombreEstado']
        ];
    }
    return $eventos;
}

function NotificarPedido($consecutivoPedido, $titulo, $mensaje)
{
    try {
        $pedido = ConsultarPedidosModel($consecutivoPedido, 0)[0] ?? null;
        $detalle = ConsultarDetallePedidoModel($consecutivoPedido);
        if (!$pedido || !$detalle) {
            return false;
        }
        $lineas = [];
        foreach ($detalle as $linea) {
            $lineas[] = $linea['Cantidad'] . ' x ' . $linea['Nombre'] . ' — ' . FormatearMonto($linea['Subtotal']);
        }
        $plantilla = CargarPlantillaCorreo('Pedido.html', [
            '{{TITULO}}' => $titulo,
            '{{MENSAJE}}' => $mensaje,
            '{{NOMBRE}}' => $pedido['Nombre'],
            '{{PEDIDO}}' => $pedido['Consecutivo'],
            '{{ESTADO}}' => $pedido['NombreEstado'],
            '{{FECHAEVENTO}}' => FormatearFecha($pedido['FechaEvento']),
            '{{DIRECCION}}' => $pedido['Direccion'],
            '{{DETALLE}}' => implode("\n", $lineas),
            '{{TOTAL}}' => FormatearMonto($pedido['Total'])
        ]);
        return EnviarCorreoElectronico($titulo . ' #' . $pedido['Consecutivo'], $plantilla, $pedido['CorreoElectronico']);
    } catch (Throwable $exc) {
        RegistrarFalloCorreo($exc, 'NotificarPedido');
        return false;
    }
}

function ConfirmarPedido()
{
    $fechaTexto = trim((string) ($_POST['txtFechaEvento'] ?? ''));
    $direccion = trim((string) ($_POST['txtDireccion'] ?? ''));
    $telefono = preg_replace('/\D/', '', (string) ($_POST['txtTelefono'] ?? ''));
    $notas = trim((string) ($_POST['txtNotas'] ?? ''));
    $fechaEvento = DateTime::createFromFormat('!Y-m-d\TH:i', $fechaTexto);

    if (!$fechaEvento || $fechaEvento->format('Y-m-d\TH:i') !== $fechaTexto) {
        $_POST['mensaje'] = 'Seleccione una fecha y hora válidas para el evento.';
    } elseif ($fechaEvento->format('Y-m-d') < FechaMinimaEvento() || $fechaEvento > new DateTime('+1 year')) {
        $_POST['mensaje'] = 'El evento debe programarse con al menos 2 días de anticipación y máximo un año.';
    } elseif ($fechaEvento->format('Hi') < '0700' || $fechaEvento->format('Hi') > '2100') {
        $_POST['mensaje'] = 'El horario de servicio es de 7:00 a. m. a 9:00 p. m.';
    } elseif (mb_strlen($direccion) < 10 || mb_strlen($direccion) > 250) {
        $_POST['mensaje'] = 'Ingrese la dirección del evento (entre 10 y 250 caracteres).';
    } elseif (!preg_match('/^\d{8}$/', $telefono)) {
        $_POST['mensaje'] = 'Ingrese un número de teléfono de 8 dígitos.';
    } elseif (mb_strlen($notas) > 500) {
        $_POST['mensaje'] = 'Las notas admiten un máximo de 500 caracteres.';
    } else {
        $telefono = substr($telefono, 0, 4) . '-' . substr($telefono, 4);
        $pedido = RegistrarPedidoModel($_SESSION['ConsecutivoUsuario'], $fechaEvento->format('Y-m-d H:i:s'), $direccion, $telefono, $notas);
        if ($pedido) {
            $correoEnviado = NotificarPedido($pedido, 'Pedido recibido', 'Recibimos su pedido de catering. Le avisaremos por este medio cuando sea confirmado.');
            $_SESSION['mensajePedido'] = 'Su pedido #' . $pedido . ' fue registrado. ' . ($correoEnviado
                ? 'Le enviamos el detalle por correo electrónico.'
                : 'No se pudo enviar el correo de confirmación, pero puede consultar el detalle aquí.');
            header('Location: /KathsKitchen/View/Pedido/misPedidos.php');
            exit();
        }
        $_POST['mensaje'] = 'No se pudo registrar el pedido. Verifique la disponibilidad de los platos de su carrito.';
    }
}

function ProcesarAccionPedido($action)
{
    $esAdmin = EsAdministrador();

    if ($action === 'btnEventosCalendario' && $esAdmin) {
        $eventos = ConsultarEventosCalendario();
        if ($eventos === null) {
            http_response_code(500);
            return ['success' => false, 'mensaje' => 'No se pudieron cargar los eventos. Recargue la página.'];
        }
        return ['success' => true, 'eventos' => $eventos];
    }

    $pedidoId = filter_var($_POST['pedidoId'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $pedido = $pedidoId ? (ConsultarPedidosModel($pedidoId, $esAdmin ? 0 : $_SESSION['ConsecutivoUsuario'])[0] ?? null) : null;
    if (!$pedido) {
        http_response_code(404);
        return ['success' => false, 'mensaje' => 'No se encontró el pedido.'];
    }

    if ($action === 'btnDetallePedido') {
        $detalle = ConsultarDetallePedidoModel($pedidoId);
        if ($detalle === null) {
            http_response_code(500);
            return ['success' => false, 'mensaje' => 'No se pudo consultar el detalle del pedido.'];
        }
        $lineas = [];
        foreach ($detalle as $linea) {
            $lineas[] = [
                'nombre' => $linea['Nombre'],
                'imagen' => $linea['Imagen'],
                'cantidad' => (int) $linea['Cantidad'],
                'precio' => FormatearMonto($linea['PrecioUnitario']),
                'subtotal' => FormatearMonto($linea['Subtotal'])
            ];
        }
        return ['success' => true, 'pedido' => [
            'consecutivo' => (int) $pedido['Consecutivo'],
            'cliente' => $pedido['Nombre'],
            'correo' => $pedido['CorreoElectronico'],
            'estado' => $pedido['NombreEstado'],
            'estadoId' => (int) $pedido['ConsecutivoEstado'],
            'fechaPedido' => FormatearFecha($pedido['FechaPedido']),
            'fechaEvento' => FormatearFecha($pedido['FechaEvento']),
            'direccion' => $pedido['Direccion'],
            'telefono' => $pedido['Telefono'],
            'notas' => $pedido['Notas'],
            'total' => FormatearMonto($pedido['Total'])
        ], 'detalle' => $lineas];
    }

    if ($action === 'btnCancelarPedido' && !$esAdmin) {
        $cancelado = ActualizarEstadoPedidoModel($pedidoId, 4, $_SESSION['ConsecutivoUsuario']);
        return ['success' => $cancelado, 'mensaje' => $cancelado ? 'El pedido fue cancelado.' : 'Solo se pueden cancelar pedidos pendientes.'];
    }

    if ($action === 'btnCambiarEstado' && $esAdmin) {
        $estado = filter_var($_POST['estadoId'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
        if (!$estado || !ActualizarEstadoPedidoModel($pedidoId, $estado, 0)) {
            return ['success' => false, 'mensaje' => 'No se pudo cambiar el estado. Los pedidos entregados o cancelados ya no se modifican.'];
        }
        $correoEnviado = NotificarPedido($pedidoId, 'Actualización de su pedido', 'El estado de su pedido de catering cambió. Estos son los datos actualizados:');
        return ['success' => true, 'mensaje' => $correoEnviado
            ? 'Estado actualizado. Se notificó al cliente por correo.'
            : 'Estado actualizado, pero no se pudo enviar el correo al cliente.'];
    }

    http_response_code(400);
    return ['success' => false, 'mensaje' => 'La solicitud no es válida.'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($esAjaxPedido || isset($_POST['btnConfirmarPedido']))) {
    if (!hash_equals($_SESSION['TokenPedido'], (string) ($_POST['tokenPedido'] ?? ''))) {
        http_response_code(403);
        if ($esAjaxPedido) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'mensaje' => 'Recargue la página e intente nuevamente.']);
            exit();
        }
        $_POST['mensaje'] = 'Recargue la página e intente nuevamente.';
    } elseif ($esAjaxPedido) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(ProcesarAccionPedido((string) $_POST['action']));
        exit();
    } else {
        ConfirmarPedido();
    }
}

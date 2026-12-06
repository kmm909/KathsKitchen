<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Model/ConfigModel.php';

function RegistrarPedidoModel($consecutivoUsuario, $fechaEvento, $direccion, $telefono, $notas)
{
    $context = null;
    try {
        $context = Conectar();
        $consecutivoUsuario = (int) $consecutivoUsuario;
        $statement = $context->prepare('CALL spRegistrarPedido(?, ?, ?, ?, ?)');
        $statement->bind_param('issss', $consecutivoUsuario, $fechaEvento, $direccion, $telefono, $notas);
        $statement->execute();
        $pedido = (int) $statement->get_result()->fetch_row()[0];
        $statement->close();
        return $pedido;
    } catch (Exception $exc) {
        RegistrarError($exc, 'RegistrarPedidoModel');
        return 0;
    } finally {
        if ($context !== null) Cerrar($context);
    }
}

function ConsultarPedidosModel($consecutivoPedido, $consecutivoUsuario)
{
    $consecutivoPedido = (int) $consecutivoPedido;
    $consecutivoUsuario = (int) $consecutivoUsuario;
    return ConsultarFilasPedidoModel("CALL spConsultarPedidos($consecutivoPedido, $consecutivoUsuario)", 'ConsultarPedidosModel');
}

function ConsultarDetallePedidoModel($consecutivoPedido)
{
    $consecutivoPedido = (int) $consecutivoPedido;
    return ConsultarFilasPedidoModel("CALL spConsultarDetallePedido($consecutivoPedido)", 'ConsultarDetallePedidoModel');
}

function ConsultarEstadosPedidoModel()
{
    return ConsultarFilasPedidoModel('CALL spConsultarEstadosPedido()', 'ConsultarEstadosPedidoModel');
}

function ConsultarResumenAdminModel()
{
    $filas = ConsultarFilasPedidoModel('CALL spConsultarResumenAdmin()', 'ConsultarResumenAdminModel');
    return $filas === null ? null : $filas[0];
}

function ConsultarVentasMensualesModel()
{
    return ConsultarFilasPedidoModel('CALL spConsultarVentasMensuales()', 'ConsultarVentasMensualesModel');
}

function ActualizarEstadoPedidoModel($consecutivoPedido, $consecutivoEstado, $consecutivoUsuario)
{
    $context = null;
    try {
        $context = Conectar();
        $consecutivoPedido = (int) $consecutivoPedido;
        $consecutivoEstado = (int) $consecutivoEstado;
        $consecutivoUsuario = (int) $consecutivoUsuario;
        $response = $context->query("CALL spActualizarEstadoPedido($consecutivoPedido, $consecutivoEstado, $consecutivoUsuario)");
        return (bool) $response->fetch_row()[0];
    } catch (Exception $exc) {
        RegistrarError($exc, 'ActualizarEstadoPedidoModel');
        return false;
    } finally {
        if ($context !== null) Cerrar($context);
    }
}

function ConsultarFilasPedidoModel($sql, $accion)
{
    $context = null;
    try {
        $context = Conectar();
        $response = $context->query($sql);
        $data = [];
        while ($row = $response->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    } catch (Exception $exc) {
        RegistrarError($exc, $accion);
        return null;
    } finally {
        if ($context !== null) Cerrar($context);
    }
}

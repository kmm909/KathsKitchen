<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Model/ConfigModel.php';

function ConsultarPlatoCarritoModel($consecutivoUsuario)
{
    try {
        $context = Conectar();
        $consecutivoUsuario = (int) $consecutivoUsuario;
        $response = $context->query("CALL spConsultarPlatoCarrito('$consecutivoUsuario')");
        $data = [];
        while ($row = $response->fetch_assoc()) {
            $data[] = $row;
        }
        Cerrar($context);
        return $data;
    } catch (Exception $exc) {
        RegistrarErrorCarrito($exc, 'ConsultarPlatoCarritoModel');
        return null;
    }
}

function ConsultarResumenCarritoModel($consecutivoUsuario)
{
    try {
        $context = Conectar();
        $consecutivoUsuario = (int) $consecutivoUsuario;
        $response = $context->query("CALL spConsultarResumenCarrito('$consecutivoUsuario')");
        $data = $response->fetch_assoc();
        Cerrar($context);
        return $data;
    } catch (Exception $exc) {
        RegistrarErrorCarrito($exc, 'ConsultarResumenCarritoModel');
        return null;
    }
}

function AgregarPlatoCarritoModel($consecutivoUsuario, $platoId, $cantidad)
{
    return EjecutarCambioCarritoModel('spRegistrarPlatoCarrito', $consecutivoUsuario, $platoId, $cantidad);
}

function ActualizarCantidadCarritoModel($consecutivoUsuario, $platoId, $cantidad)
{
    return EjecutarCambioCarritoModel('spActualizarCantidadCarrito', $consecutivoUsuario, $platoId, $cantidad);
}

function EliminarPlatoCarritoModel($consecutivoUsuario, $platoId)
{
    return EjecutarCambioCarritoModel('spEliminarPlatoCarrito', $consecutivoUsuario, $platoId);
}

function EliminarPlatoCarritoCompletoModel($consecutivoUsuario)
{
    return EjecutarCambioCarritoModel('spEliminarPlatoCarritoCompleto', $consecutivoUsuario);
}

function EjecutarCambioCarritoModel($procedimiento, $consecutivoUsuario, $platoId = null, $cantidad = null)
{
    $context = null;
    try {
        $context = Conectar();
        $parametros = [(int) $consecutivoUsuario];
        if ($platoId !== null) $parametros[] = (int) $platoId;
        if ($cantidad !== null) $parametros[] = (int) $cantidad;
        $sql = 'CALL ' . $procedimiento . '(' . implode(',', $parametros) . ')';
        $response = $context->query($sql);
        return (bool) $response->fetch_row()[0];
    } catch (Exception $exc) {
        RegistrarErrorCarrito($exc, $procedimiento);
        return false;
    } finally {
        if ($context !== null) Cerrar($context);
    }
}

function RegistrarErrorCarrito($exc, $accion)
{
    try {
        RegistrarError($exc, $accion);
    } catch (Throwable $errorBitacora) {
        error_log('KathsKitchen: fallo en ' . $accion . '; codigo ' . $exc->getCode());
    }
}

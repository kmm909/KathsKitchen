<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Model/ConfigModel.php';

/**
 * Drena los resultados pendientes que deja una llamada CALL en MySQL,
 * para evitar el error "Commands out of sync" en la siguiente consulta.
 */
if (!function_exists('LimpiarResultadosPendientes')) {
    function LimpiarResultadosPendientes($context)
    {
        while ($context->more_results() && $context->next_result()) {
            $resultadoExtra = $context->store_result();
            if ($resultadoExtra) {
                $resultadoExtra->free();
            }
        }
    }
}

/**
 * Consulta los datos de un usuario por su consecutivo.
 */
function ConsultarUsuarioModel($consecutivo)
{
    try {
        $context = Conectar();

        $sql = 'CALL spConsultarUsuario(?)';
        $statement = $context->prepare($sql);
        $statement->bind_param('i', $consecutivo);
        $statement->execute();
        $resultado = $statement->get_result();
        $usuario = $resultado->fetch_assoc();

        $resultado->free();
        $statement->close();
        LimpiarResultadosPendientes($context);
        Cerrar($context);
        return $usuario;
    } catch (Exception $exc) {
        RegistrarError($exc, 'ConsultarUsuarioModel');
        return null;
    }
}

/**
 * Actualiza los datos personales (identificacion, nombre y correo) de un usuario.
 */
function ActualizarDatosCuentaModel($consecutivoUsuario, $identificacion, $nombre, $correoElectronico)
{
    try {
        $context = Conectar();

        $sql = 'CALL spActualizarDatosCuenta(?, ?, ?, ?)';
        $statement = $context->prepare($sql);
        $statement->bind_param('isss', $consecutivoUsuario, $identificacion, $nombre, $correoElectronico);
        $statement->execute();
        $resultado = $statement->get_result();
        $actualizado = (bool) $resultado->fetch_row()[0];

        $resultado->free();
        $statement->close();
        LimpiarResultadosPendientes($context);
        Cerrar($context);
        return $actualizado;
    } catch (Exception $exc) {
        RegistrarError($exc, 'ActualizarDatosCuentaModel');
        return false;
    }
}
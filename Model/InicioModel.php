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
 * Registra un usuario nuevo. La contrasena se guarda siempre como hash (bcrypt).
 */
function RegistroModel($identificacion, $nombre, $correoElectronico, $contrasenna)
{
    try {
        $context = Conectar();

        $contrasennaHash = password_hash($contrasenna, PASSWORD_DEFAULT);

        $sql = 'CALL spRegistrarUsuario(?, ?, ?, ?)';
        $statement = $context->prepare($sql);
        $statement->bind_param('ssss', $identificacion, $nombre, $correoElectronico, $contrasennaHash);
        $registrado = $statement->execute();

        $statement->close();
        LimpiarResultadosPendientes($context);
        Cerrar($context);
        return $registrado;
    } catch (Exception $exc) {
        RegistrarError($exc, 'RegistroModel');
        return false;
    }
}

/**
 * Valida el inicio de sesion. El procedimiento devuelve el usuario por su
 * identificacion (incluido el hash) y la contrasena se verifica aqui con
 * password_verify. Devuelve los datos del usuario (sin el hash) o null.
 */
function InicioSesionModel($identificacion, $contrasenna)
{
    try {
        $context = Conectar();

        $sql = 'CALL spIniciarSesionUsuario(?)';
        $statement = $context->prepare($sql);
        $statement->bind_param('s', $identificacion);
        $statement->execute();
        $resultado = $statement->get_result();
        $usuario = $resultado->fetch_assoc();

        $resultado->free();
        $statement->close();
        LimpiarResultadosPendientes($context);
        Cerrar($context);

        if ($usuario === null || !password_verify($contrasenna, $usuario['Contrasenna'])) {
            return null;
        }

        unset($usuario['Contrasenna']);
        return $usuario;
    } catch (Exception $exc) {
        RegistrarError($exc, 'InicioSesionModel');
        return null;
    }
}

/**
 * Consulta un usuario activo por su identificacion (sin la contrasena).
 */
function ConsultarIdentificacionModel($identificacion)
{
    try {
        $context = Conectar();

        $sql = 'CALL spConsultarIdentificacion(?)';
        $statement = $context->prepare($sql);
        $statement->bind_param('s', $identificacion);
        $statement->execute();
        $resultado = $statement->get_result();
        $usuario = $resultado->fetch_assoc();

        $resultado->free();
        $statement->close();
        LimpiarResultadosPendientes($context);
        Cerrar($context);
        return $usuario;
    } catch (Exception $exc) {
        RegistrarError($exc, 'ConsultarIdentificacionModel');
        return null;
    }
}

/**
 * Consulta el hash de contrasena de un usuario (para verificarlo en PHP).
 */
function ConsultarContrasennaUsuarioModel($consecutivo, $context)
{
    $sql = 'CALL spConsultarContrasennaUsuario(?)';
    $statement = $context->prepare($sql);
    $statement->bind_param('i', $consecutivo);
    $statement->execute();
    $resultado = $statement->get_result();
    $fila = $resultado->fetch_assoc();

    $resultado->free();
    $statement->close();
    LimpiarResultadosPendientes($context);
    return $fila ? $fila['Contrasenna'] : null;
}

/**
 * Actualiza la contrasena de un usuario (la guarda como hash).
 * - Si se envia $contrasennaActual, primero se verifica con password_verify
 *   (flujo de cambio de contrasena). Si no coincide, no actualiza.
 * - Si $contrasennaActual es null, actualiza directo (flujo de recuperacion).
 * - Si se recibe $context, comparte la conexion/transaccion (recuperacion).
 */
function ActualizarContrasennaModel($consecutivo, $contrasennaNueva, $contrasennaActual, $context = null)
{
    $cerrarConexion = $context === null;
    try {
        if ($cerrarConexion) {
            $context = Conectar();
        }

        if ($contrasennaActual !== null) {
            $hashActual = ConsultarContrasennaUsuarioModel($consecutivo, $context);
            if ($hashActual === null || !password_verify($contrasennaActual, $hashActual)) {
                return false;
            }
        }

        $contrasennaHash = password_hash($contrasennaNueva, PASSWORD_DEFAULT);

        $sql = 'CALL spActualizarContrasenna(?, ?)';
        $statement = $context->prepare($sql);
        $statement->bind_param('is', $consecutivo, $contrasennaHash);
        $statement->execute();
        $resultado = $statement->get_result();
        $actualizado = (bool) $resultado->fetch_row()[0];

        $resultado->free();
        $statement->close();
        LimpiarResultadosPendientes($context);
        return $actualizado;
    } catch (Exception $exc) {
        if (!$cerrarConexion) {
            throw $exc;
        }
        RegistrarError($exc, 'ActualizarContrasennaModel');
        return false;
    } finally {
        if ($cerrarConexion && $context !== null) {
            Cerrar($context);
        }
    }
}
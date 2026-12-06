<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Model/CarritoModel.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Model/MenuModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['ConsecutivoUsuario'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'mensaje' => 'Inicie sesión nuevamente.']);
    } else {
        header('Location: /KathsKitchen/View/Inicio/login.php');
    }
    exit();
}

if (!isset($_SESSION['TokenCarrito'])) {
    $_SESSION['TokenCarrito'] = bin2hex(random_bytes(32));
}

function ConsultarCatalogo()
{
    return ConsultarMenuAdminModel(false);
}

function ObtenerCarritoPlatos()
{
    $datos = ConsultarPlatoCarritoModel($_SESSION['ConsecutivoUsuario']);
    if ($datos === null) throw new RuntimeException('No se pudo consultar el carrito.');
    $carrito = [];
    foreach ($datos as $item) $carrito[(int) $item['ConsecutivoPlato']] = (int) $item['Cantidad'];
    return $carrito;
}

function ConsultarResumenCarrito()
{
    $response = ConsultarResumenCarritoModel($_SESSION['ConsecutivoUsuario']);
    $_SESSION['CantidadTotal'] = (int) ($response['CantidadTotal'] ?? 0);
    $_SESSION['PrecioTotal'] = (float) ($response['PrecioTotal'] ?? 0);
    return $response;
}

function ConsultarCarrito()
{
    $datos = [];
    $total = 0;
    $cantidadTotal = 0;
    $filas = ConsultarPlatoCarritoModel($_SESSION['ConsecutivoUsuario']);
    if ($filas === null) return null;
    foreach ($filas as $plato) {
        $platoId = (int) $plato['ConsecutivoPlato'];
        $cantidad = (int) $plato['Cantidad'];
        $disponible = $plato['Disponible'] && (int) $plato['Inventario'] >= $cantidad;
        $subtotal = (int) round((float) $plato['Precio'] * 100) * $cantidad;
        $datos[] = ['id' => (int) $platoId, 'plato' => $plato, 'cantidad' => $cantidad, 'disponible' => (bool) $disponible, 'subtotal' => $subtotal / 100];
        $total += $subtotal;
        $cantidadTotal += $cantidad;
    }
    return ['datos' => $datos, 'cantidad' => $cantidadTotal, 'total' => $total / 100];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        if (!hash_equals($_SESSION['TokenCarrito'], (string) ($_POST['tokenCarrito'] ?? ''))) {
            http_response_code(403);
            throw new InvalidArgumentException('Recargue la página e intente nuevamente.');
        }
        $action = $_POST['action'];
        $id = filter_var($_POST['platoId'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!in_array($action, ['btnAgregarPlatoCarrito', 'btnQuitarPlatoCarrito', 'btnActualizarCantidad', 'btnVaciarCarrito'], true)
            || ($action !== 'btnVaciarCarrito' && !$id)) {
            throw new InvalidArgumentException('La solicitud no es válida.');
        }
        $usuario = $_SESSION['ConsecutivoUsuario'];
        if ($action === 'btnVaciarCarrito') {
            $response = EliminarPlatoCarritoCompletoModel($usuario);
            $mensaje = 'Carrito vaciado correctamente.';
        } elseif ($action === 'btnQuitarPlatoCarrito') {
            $response = EliminarPlatoCarritoModel($usuario, $id);
            $mensaje = 'Plato eliminado del carrito.';
        } else {
            $cantidad = $action === 'btnAgregarPlatoCarrito'
                ? 1
                : filter_var($_POST['cantidad'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
            if (!$cantidad) throw new InvalidArgumentException('Ingrese una cantidad entera mayor a 0.');
            $response = $action === 'btnAgregarPlatoCarrito'
                ? AgregarPlatoCarritoModel($usuario, $id, $cantidad)
                : ActualizarCantidadCarritoModel($usuario, $id, $cantidad);
            $mensaje = 'Carrito actualizado correctamente.';
        }
        if (!$response) throw new InvalidArgumentException('No se pudo actualizar el carrito. Verifique la disponibilidad del plato e intente nuevamente.');
        $resumen = ConsultarResumenCarrito();
        echo json_encode(['success' => true, 'mensaje' => $mensaje, 'cantidad' => $_SESSION['CantidadTotal'], 'total' => $_SESSION['PrecioTotal']]);
    } catch (InvalidArgumentException $exc) {
        if (http_response_code() !== 403) http_response_code(400);
        echo json_encode(['success' => false, 'mensaje' => $exc->getMessage()]);
    } catch (Throwable $exc) {
        http_response_code(500);
        echo json_encode(['success' => false, 'mensaje' => 'No se pudo actualizar el carrito. Intente nuevamente.']);
    }
    exit();
}

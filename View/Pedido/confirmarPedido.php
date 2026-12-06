<?php
include_once '../layoutInterno.php';
ValidarVistaCliente();
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Controller/PedidoController.php';
$resumen = ConsultarCarrito();
if ($resumen !== null && !$resumen['datos']) {
    header('Location: ../Carrito/carrito.php');
    exit();
}
$fechaMinima = FechaMinimaEvento();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar pedido | Kath's Kitchen</title>
    <?php IncludeCSS(); ?>
</head>
<body>
    <?php MostrarSidebar(); ?>
    <div class="main-wrapper">
        <?php MostrarHeader(); ?>
        <main class="app-contenido">
            <div class="page-header">
                <div><span class="page-eyebrow">KATH'S KITCHEN · CATERING</span><h1 class="page-title">Confirmar pedido</h1><p class="app-subtitulo">Indique los datos del evento. El pedido queda pendiente hasta que lo confirmemos.</p></div>
                <a class="home-account-link" href="../Carrito/carrito.php"><i class="bi bi-arrow-left"></i>Volver al carrito</a>
            </div>
            <?php if ($resumen === null) { ?>
                <div class="alert alert-secondary" role="alert">No se pudo cargar el carrito. Intente nuevamente.</div>
            <?php } else { ?>
            <div class="row g-4 align-items-start">
                <div class="col-12 col-xl-7">
                    <section class="card p-4">
                        <h2 class="card-title mb-4">Datos del evento</h2>
                        <form action="" method="POST" id="pedidoForm" novalidate>
                            <input type="hidden" name="tokenPedido" value="<?php echo htmlspecialchars($_SESSION['TokenPedido'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="btnConfirmarPedido" value="1">
                            <?php if (isset($_POST['mensaje'])) { ?>
                                <div class="alert alert-secondary" role="alert"><?php echo htmlspecialchars($_POST['mensaje'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php } ?>
                            <div class="row">
                                <div class="col-md-7 login-form-group">
                                    <label class="login-form-label" for="txtFechaEvento">Fecha y hora del evento</label>
                                    <div class="login-input-group"><input type="datetime-local" class="login-input" id="txtFechaEvento" name="txtFechaEvento" min="<?php echo $fechaMinima; ?>T07:00" value="<?php echo htmlspecialchars($_POST['txtFechaEvento'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-fecha-minima="<?php echo $fechaMinima; ?>" required></div>
                                    <p class="menu-table-note mt-2 mb-0">Mínimo 2 días de anticipación. Horario de 7:00 a. m. a 9:00 p. m.</p>
                                </div>
                                <div class="col-md-5 login-form-group">
                                    <label class="login-form-label" for="txtTelefono">Teléfono de contacto</label>
                                    <div class="login-input-group"><input type="tel" class="login-input" id="txtTelefono" name="txtTelefono" maxlength="9" placeholder="8888-8888" value="<?php echo htmlspecialchars($_POST['txtTelefono'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required></div>
                                </div>
                            </div>
                            <div class="login-form-group">
                                <label class="login-form-label" for="txtDireccion">Dirección del evento</label>
                                <div class="login-input-group"><textarea class="login-input" id="txtDireccion" name="txtDireccion" rows="2" maxlength="250" placeholder="Provincia, cantón y señas exactas" required><?php echo htmlspecialchars($_POST['txtDireccion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea></div>
                            </div>
                            <div class="login-form-group">
                                <label class="login-form-label" for="txtNotas">Notas para la cocina (opcional)</label>
                                <div class="login-input-group"><textarea class="login-input" id="txtNotas" name="txtNotas" rows="3" maxlength="500" placeholder="Alergias, preferencias o indicaciones de entrega"><?php echo htmlspecialchars($_POST['txtNotas'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea></div>
                                <p class="menu-table-note mt-2 mb-0 text-end"><span id="contadorNotas">0</span>/500</p>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button class="btn-login" type="submit"><i class="bi bi-bag-check me-2"></i>Confirmar pedido</button>
                            </div>
                        </form>
                    </section>
                </div>
                <aside class="col-12 col-xl-5">
                    <section class="card p-4">
                        <h2 class="card-title mb-3">Resumen</h2>
                        <ul class="list-unstyled resumen-pedido">
                            <?php foreach ($resumen['datos'] as $item) { ?>
                                <li>
                                    <span><?php echo (int) $item['cantidad']; ?> × <?php echo htmlspecialchars($item['plato']['Nombre'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="text-nowrap"><?php echo FormatearMonto($item['subtotal']); ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                        <div class="resumen-pedido-total">
                            <span><?php echo (int) $resumen['cantidad']; ?> presentaciones</span>
                            <strong><?php echo FormatearMonto($resumen['total']); ?></strong>
                        </div>
                    </section>
                </aside>
            </div>
            <?php } ?>
        </main>
        <?php MostrarFooter(); ?>
    </div>
    <?php IncludeJS(); ?>
    <script src="../assets/js/pedido.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/View/assets/js/pedido.js'); ?>"></script>
</body>
</html>

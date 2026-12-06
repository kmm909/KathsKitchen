<?php
include_once '../layoutInterno.php';
ValidarVistaCliente();
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Controller/PedidoController.php';
$datos = ConsultarMisPedidos();
$mensajePedido = $_SESSION['mensajePedido'] ?? null;
unset($_SESSION['mensajePedido']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis pedidos | Kath's Kitchen</title>
    <?php IncludeMenuCSS(); IncludeCSS(); ?>
</head>
<body>
    <?php MostrarSidebar(); ?>
    <div class="main-wrapper">
        <?php MostrarHeader(); ?>
        <main class="app-contenido">
            <div class="page-header">
                <div><span class="page-eyebrow">KATH'S KITCHEN · CATERING</span><h1 class="page-title">Mis pedidos</h1><p class="app-subtitulo">Consulte el estado de sus pedidos. Puede cancelar los que aún están pendientes.</p></div>
                <a class="home-account-link" href="../Inicio/home.php"><i class="bi bi-grid"></i>Ver platos</a>
            </div>
            <?php if ($mensajePedido) { ?>
                <div class="alert alert-secondary" role="status"><?php echo htmlspecialchars($mensajePedido, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>
            <div class="card p-4">
                <?php if ($datos === null) { ?>
                    <div class="alert alert-secondary mb-0" role="alert">No se pudieron cargar sus pedidos. Intente nuevamente.</div>
                <?php } elseif (!$datos) { ?>
                    <p class="mb-0">Todavía no tiene pedidos. Agregue platos al carrito y confirme su primer pedido.</p>
                <?php } else { ?>
                    <table id="tablaPedidos" class="table align-middle w-100 menu-table">
                        <thead><tr><th>#</th><th>Fecha del evento</th><th>Presentaciones</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead>
                        <tbody>
                        <?php foreach ($datos as $pedido) { ?>
                            <tr>
                                <td><?php echo (int) $pedido['Consecutivo']; ?></td>
                                <td data-order="<?php echo htmlspecialchars($pedido['FechaEvento'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo FormatearFecha($pedido['FechaEvento']); ?></td>
                                <td><?php echo (int) $pedido['Presentaciones']; ?></td>
                                <td class="text-nowrap" data-order="<?php echo (float) $pedido['Total']; ?>"><?php echo FormatearMonto($pedido['Total']); ?></td>
                                <td><span class="menu-status estado-pedido-<?php echo (int) $pedido['ConsecutivoEstado']; ?>"><?php echo htmlspecialchars($pedido['NombreEstado'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td><div class="d-flex gap-2">
                                    <button type="button" class="btn menu-action btn-detalle-pedido" data-id="<?php echo (int) $pedido['Consecutivo']; ?>" title="Ver detalle" aria-label="Ver detalle del pedido <?php echo (int) $pedido['Consecutivo']; ?>"><i class="bi bi-eye"></i></button>
                                    <?php if ((int) $pedido['ConsecutivoEstado'] === 1) { ?>
                                        <button type="button" class="btn btn-outline-danger btn-cancelar-pedido" data-id="<?php echo (int) $pedido['Consecutivo']; ?>" title="Cancelar pedido" aria-label="Cancelar pedido <?php echo (int) $pedido['Consecutivo']; ?>"><i class="bi bi-x-lg"></i></button>
                                    <?php } ?>
                                </div></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </main>
        <?php MostrarFooter(); ?>
    </div>
    <?php include 'modalDetalle.php'; ?>
    <?php IncludeJS(); IncludeMenuJS(); ?>
    <script src="../assets/js/pedido.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/View/assets/js/pedido.js'); ?>"></script>
</body>
</html>

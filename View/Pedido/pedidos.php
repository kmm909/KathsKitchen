<?php
include_once '../layoutInterno.php';
ValidarVistaAdmin();
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Controller/PedidoController.php';
$datos = ConsultarPedidosAdmin();
$estados = ConsultarEstadosPedido() ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos | Kath's Kitchen</title>
    <?php IncludeMenuCSS(); IncludeCSS(); ?>
</head>
<body>
    <?php MostrarSidebar(); ?>
    <div class="main-wrapper">
        <?php MostrarHeader(); ?>
        <main class="app-contenido">
            <div class="page-header">
                <div><span class="page-eyebrow">KATH'S KITCHEN · CATERING</span><h1 class="page-title">Pedidos</h1><p class="app-subtitulo">Revise los pedidos y actualice su estado. El cliente recibe un correo con cada cambio.</p></div>
                <a class="home-account-link" href="calendario.php"><i class="bi bi-calendar-event"></i>Ver calendario</a>
            </div>
            <div class="card p-4">
                <?php if ($datos === null) { ?>
                    <div class="alert alert-secondary mb-0" role="alert">No se pudieron cargar los pedidos. Verifique el bloque Pedidos de Respaldo.sql.</div>
                <?php } elseif (!$datos) { ?>
                    <p class="mb-0">Todavía no hay pedidos registrados.</p>
                <?php } else { ?>
                    <div class="filtro-estado">
                        <label class="login-form-label mb-0" for="selFiltroEstado">Filtrar por estado</label>
                        <select id="selFiltroEstado" class="form-select">
                            <option value="">Todos</option>
                            <?php foreach ($estados as $estado) { ?>
                                <option value="<?php echo htmlspecialchars($estado['NombreEstado'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($estado['NombreEstado'], ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <table id="tablaPedidos" class="table align-middle w-100 menu-table">
                        <thead><tr><th>#</th><th>Cliente</th><th>Fecha del evento</th><th>Presentaciones</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead>
                        <tbody>
                        <?php foreach ($datos as $pedido) { $estadoActual = (int) $pedido['ConsecutivoEstado']; ?>
                            <tr>
                                <td><?php echo (int) $pedido['Consecutivo']; ?></td>
                                <td><strong><?php echo htmlspecialchars($pedido['Nombre'], ENT_QUOTES, 'UTF-8'); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($pedido['Telefono'], ENT_QUOTES, 'UTF-8'); ?></small></td>
                                <td data-order="<?php echo htmlspecialchars($pedido['FechaEvento'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo FormatearFecha($pedido['FechaEvento']); ?></td>
                                <td><?php echo (int) $pedido['Presentaciones']; ?></td>
                                <td class="text-nowrap" data-order="<?php echo (float) $pedido['Total']; ?>"><?php echo FormatearMonto($pedido['Total']); ?></td>
                                <td data-search="<?php echo htmlspecialchars($pedido['NombreEstado'], ENT_QUOTES, 'UTF-8'); ?>" data-order="<?php echo $estadoActual; ?>">
                                    <select class="form-select form-select-sm select-estado-pedido estado-pedido-<?php echo $estadoActual; ?>" data-id="<?php echo (int) $pedido['Consecutivo']; ?>" data-actual="<?php echo $estadoActual; ?>" aria-label="Estado del pedido <?php echo (int) $pedido['Consecutivo']; ?>" <?php echo $estadoActual >= 3 ? 'disabled' : ''; ?>>
                                        <?php foreach ($estados as $estado) { ?>
                                            <option value="<?php echo (int) $estado['Consecutivo']; ?>" <?php echo (int) $estado['Consecutivo'] === $estadoActual ? 'selected' : ''; ?>><?php echo htmlspecialchars($estado['NombreEstado'], ENT_QUOTES, 'UTF-8'); ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                                <td><button type="button" class="btn menu-action btn-detalle-pedido" data-id="<?php echo (int) $pedido['Consecutivo']; ?>" title="Ver detalle" aria-label="Ver detalle del pedido <?php echo (int) $pedido['Consecutivo']; ?>"><i class="bi bi-eye"></i></button></td>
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

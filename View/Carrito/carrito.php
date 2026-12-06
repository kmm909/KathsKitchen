<?php
include_once '../layoutInterno.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Controller/CarritoController.php';
$resumen = ConsultarCarrito();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi carrito | Kath's Kitchen</title>
    <?php IncludeCSS(); ?>
</head>
<body>
<?php MostrarSidebar(); ?>
<div class="main-wrapper">
    <?php MostrarHeader(); ?>
    <main class="app-contenido">
        <div class="page-header"><div><span class="page-eyebrow">KATH'S KITCHEN · CATERING</span><h1 class="page-title">Mi carrito</h1></div><a class="home-account-link" href="../Inicio/home.php">Ver platos</a></div>
        <div id="datosCarrito" data-token="<?php echo htmlspecialchars($_SESSION['TokenCarrito'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <div id="mensajeCarrito" class="alert alert-secondary d-none" role="alert"></div>
        <div class="card p-4">
            <p>Los precios son por presentación. Agregar al carrito no reserva inventario ni confirma un pedido.</p>
            <?php if ($resumen === null) { ?>
                <div class="alert alert-secondary" role="alert">No se pudo cargar el carrito. Intente nuevamente.</div>
            <?php } elseif (!$resumen['datos']) { ?>
                <p class="mb-0">Tu carrito está vacío. Explora los platos de catering para comenzar.</p>
            <?php } else { ?>
                <div class="table-responsive"><table class="table align-middle">
                    <thead><tr><th>Plato</th><th>Precio por presentación</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach ($resumen['datos'] as $item) { $plato = $item['plato']; ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($plato['Nombre'] ?? 'Plato no disponible', ENT_QUOTES, 'UTF-8'); ?></strong>
                                <?php if (!$item['disponible']) { ?><p class="text-danger mb-0">Revisa la cantidad o elimina este plato: ya no tiene disponibilidad suficiente.</p><?php } ?>
                            </td>
                            <td>₡<?php echo number_format((float) ($plato['Precio'] ?? 0), 2, ',', '.'); ?></td>
                            <td><input type="number" class="form-control cantidad-carrito" min="1" max="<?php echo max(1, (int) ($plato['Inventario'] ?? 0)); ?>" value="<?php echo (int) $item['cantidad']; ?>" aria-label="Cantidad de presentaciones" style="min-width:90px"></td>
                            <td class="text-nowrap">₡<?php echo number_format($item['subtotal'], 2, ',', '.'); ?></td>
                            <td><div class="d-flex gap-2"><button type="button" class="btn menu-action btn-cantidad-carrito" data-id="<?php echo $item['id']; ?>">Actualizar</button><button type="button" class="btn btn-outline-danger btn-quitar-carrito" data-id="<?php echo $item['id']; ?>">Quitar</button></div></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table></div>
                <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center"><button type="button" class="btn btn-outline-danger btn-vaciar-carrito">Vaciar carrito</button><p class="mb-0 text-end"><strong><?php echo $resumen['cantidad']; ?> presentaciones · Total estimado: ₡<?php echo number_format($resumen['total'], 2, ',', '.'); ?></strong></p></div>
            <?php } ?>
        </div>
    </main>
    <?php MostrarFooter(); ?>
</div>
<?php IncludeJS(); ?>
<script src="../assets/js/home.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/View/assets/js/home.js'); ?>"></script>
</body>
</html>

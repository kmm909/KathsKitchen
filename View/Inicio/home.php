<?php include_once '../layoutInterno.php';
      ValidarVistaCliente();

      $datos = ConsultarCatalogo();
      $errorCarrito = false;
      try { $carrito = ObtenerCarritoPlatos(); } catch (Throwable $exc) { $carrito = []; $errorCarrito = true; }
?>

<!DOCTYPE html>
<html lang="es">

<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Platos de catering | Kath's Kitchen</title><?php IncludeCSS(); ?></head>

<body>

    <?php MostrarSidebar(); ?>

    <div class="main-wrapper">

        <?php MostrarHeader(); ?>

        <main class="app-contenido"><div id="datosCarrito" data-token="<?php echo htmlspecialchars($_SESSION['TokenCarrito'], ENT_QUOTES, 'UTF-8'); ?>"></div><div id="mensajeCarrito" class="alert alert-secondary d-none" role="alert"></div>
        <div class="page-header">
            <div>
                <h1 class="page-title">Platos de catering</h1>
            </div><a href="../Carrito/carrito.php" class="home-account-link"><i class="bi bi-cart3"></i> Mi carrito (<?php echo array_sum($carrito); ?>)</a>
        </div>

        <div class="row g-4">
            <div class="col-12">

                <?php if ($errorCarrito) { ?><div class="alert alert-secondary" role="alert">No se pudo cargar el carrito. Intente nuevamente.</div><?php } ?>

                <?php if ($datos) { ?>
                <div class="catalogo-filtros">
                    <div class="login-input-group">
                        <i class="bi bi-search input-icon"></i>
                        <input type="search" id="txtBuscarPlato" class="login-input" placeholder="Buscar plato" aria-label="Buscar plato">
                    </div>
                    <select id="selDisponibilidad" class="form-select" aria-label="Filtrar por disponibilidad">
                        <option value="todos">Todos</option>
                        <option value="disponibles">Disponibles</option>
                        <option value="agotados">Agotados</option>
                    </select>
                    <select id="selOrdenPlatos" class="form-select" aria-label="Ordenar platos">
                        <option value="">Más recientes</option>
                        <option value="nombre">Nombre (A-Z)</option>
                        <option value="precioAsc">Precio: menor a mayor</option>
                        <option value="precioDesc">Precio: mayor a menor</option>
                    </select>
                </div>
                <p id="sinResultadosCatalogo" class="d-none">No hay platos que coincidan con la búsqueda.</p>
                <?php } ?>

                <div class="row g-4" id="catalogoPlatos">
                    <?php if ($datos === null) { ?><div class="alert alert-secondary">No se pudo cargar el catálogo. Verifique el bloque de menú de Respaldo.sql.</div><?php } elseif (!$datos) { ?><p>No hay platos disponibles por el momento.</p><?php } ?>
                    <?php foreach($datos ?? [] as $indice => $plato) { ?>
                    <div class="col-12 col-md-4 col-xl-3 plato-catalogo"
                        data-nombre="<?php echo htmlspecialchars(mb_strtolower($plato['Nombre']), ENT_QUOTES, 'UTF-8'); ?>"
                        data-precio="<?php echo (float) $plato['Precio']; ?>"
                        data-disponible="<?php echo $plato['Inventario'] > 0 ? '1' : '0'; ?>"
                        data-orden="<?php echo $indice; ?>">
                        <div class="card h-100 shadow-sm card-plato <?php echo isset($carrito[$plato['Consecutivo']]) ? 'is-in-cart' : ''; ?>"
                            data-id="<?php echo $plato['Consecutivo']; ?>">

                            <img src="<?php echo htmlspecialchars($plato['Imagen'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top"
                                alt="<?php echo htmlspecialchars($plato['Nombre']); ?>">

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0"><?php echo htmlspecialchars($plato['Nombre']); ?>
                                    </h5>
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-people"></i> <?php echo $plato['Porciones']; ?> porciones
                                    </span>
                                </div>

                                <div class="flex-grow-1">
                                    <?php
                                        $caracteristicas = $plato['Descripcion'];
                                        $esLargo = mb_strlen($caracteristicas) > 150;
                                    ?>
                                    <p class="card-text text-muted small">
                                        <?php echo htmlspecialchars($esLargo ? mb_substr($caracteristicas, 0, 150) . '...' : $caracteristicas); ?>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <h6 class="text-end">₡<?php echo number_format($plato['Precio'], 2, ',', '.'); ?>
                                    </h6>
                                    <h6 class="text-end">
                                        <?php echo $plato['Inventario'] > 0 ? $plato['Inventario'] . ' disponibles' : 'Agotado'; ?>
                                    </h6>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-secondary flex-fill btn-ver-mas"
                                        data-nombre="<?php echo htmlspecialchars($plato['Nombre']); ?>"
                                        data-descripcion="<?php echo htmlspecialchars($caracteristicas); ?>"
                                        data-imagen="<?php echo htmlspecialchars($plato['Imagen']); ?>">
                                        <i class="bi bi-eye"></i> Ver más
                                    </button>

                                    <button type="button" class="btn btn-panel flex-fill btn-agregar-carrito <?php echo isset($carrito[$plato['Consecutivo']]) ? 'd-none' : ''; ?>"
                                        data-id="<?php echo $plato['Consecutivo']; ?>"
                                        <?php echo $plato['Inventario'] > 0 ? '' : 'disabled'; ?>>
                                        <i class="bi bi-cart-plus"></i> Agregar
                                    </button>

                                    <button type="button" class="btn btn-outline-danger flex-fill btn-quitar-carrito <?php echo isset($carrito[$plato['Consecutivo']]) ? '' : 'd-none'; ?>"
                                        data-id="<?php echo $plato['Consecutivo']; ?>">
                                        <i class="bi bi-cart-dash"></i> Quitar
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>

            </div>
        </div>

        </main><?php MostrarFooter(); ?>

    </div>

    <div class="modal fade" id="modalPlato" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPlatoNombre"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <img id="modalPlatoImagen" src="" alt="" class="img-fluid rounded w-100 mb-3">
                    <p id="modalPlatoDescripcion" class="mb-0"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <?php IncludeJS(); ?>
    <script src="../assets/js/home.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/View/assets/js/home.js'); ?>"></script>

</body>

</html>
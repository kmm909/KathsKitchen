<?php
include_once '../layoutInterno.php';
ValidarVistaAdmin();
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Controller/PedidoController.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario de eventos | Kath's Kitchen</title>
    <?php IncludeMenuCSS(); IncludeCSS(); ?>
</head>
<body>
    <?php MostrarSidebar(); ?>
    <div class="main-wrapper">
        <?php MostrarHeader(); ?>
        <main class="app-contenido">
            <div class="page-header">
                <div><span class="page-eyebrow">KATH'S KITCHEN · CATERING</span><h1 class="page-title">Calendario de eventos</h1><p class="app-subtitulo">Eventos programados según la fecha de cada pedido. Haga clic en un evento para ver el detalle del pedido.</p></div>
                <a class="home-account-link" href="pedidos.php"><i class="bi bi-receipt"></i>Ver pedidos</a>
            </div>
            <div class="card p-4">
                <div class="calendario-barra">
                    <div class="btn-group" role="group" aria-label="Cambiar de mes">
                        <button type="button" class="btn btn-outline-secondary" id="btnMesAnterior" aria-label="Mes anterior"><i class="bi bi-chevron-left"></i></button>
                        <button type="button" class="btn btn-outline-secondary" id="btnMesActual">Hoy</button>
                        <button type="button" class="btn btn-outline-secondary" id="btnMesSiguiente" aria-label="Mes siguiente"><i class="bi bi-chevron-right"></i></button>
                    </div>
                    <h2 id="tituloCalendario" class="calendario-titulo" aria-live="polite"></h2>
                </div>
                <div class="leyenda-calendario filtros-calendario" aria-label="Filtrar eventos por estado">
                    <span class="filtros-calendario-titulo">Filtrar por estado:</span>
                    <label class="filtro-estado-item estado-pedido-1">
                        <input type="checkbox" class="filtro-estado" value="1" checked> Pendiente
                    </label>
                    <label class="filtro-estado-item estado-pedido-2">
                        <input type="checkbox" class="filtro-estado" value="2" checked> Confirmado
                    </label>
                    <label class="filtro-estado-item estado-pedido-3">
                        <input type="checkbox" class="filtro-estado" value="3" checked> Entregado
                    </label>
                    <label class="filtro-estado-item estado-pedido-4">
                        <input type="checkbox" class="filtro-estado" value="4" checked> Cancelado
                    </label>
                </div>
                <div id="mensajeCalendario" class="alert alert-secondary d-none" role="alert"></div>
                <table class="table table-bordered calendario-mes d-none d-md-table">
                    <thead>
                        <tr><th scope="col">Lun</th><th scope="col">Mar</th><th scope="col">Mié</th><th scope="col">Jue</th><th scope="col">Vie</th><th scope="col">Sáb</th><th scope="col">Dom</th></tr>
                    </thead>
                    <tbody id="cuerpoCalendario"></tbody>
                </table>
                <ul id="listaEventosMes" class="list-unstyled proximos-eventos d-md-none mb-0"></ul>
            </div>
        </main>
        <?php MostrarFooter(); ?>
    </div>
    <?php include 'modalDetalle.php'; ?>
    <?php IncludeJS(); IncludeMenuJS(); ?>
    <script src="../assets/js/pedido.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/View/assets/js/pedido.js'); ?>"></script>
    <script src="../assets/js/calendario.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/View/assets/js/calendario.js'); ?>"></script>
</body>
</html>

<?php
include_once '../layoutInterno.php';
ValidarVistaAdmin();
include_once $_SERVER['DOCUMENT_ROOT'] . '/KathsKitchen/Controller/PedidoController.php';
$panel = ConsultarPanelAdmin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración | Kath's Kitchen</title>
    <?php IncludeCSS(); ?>
</head>
<body>
    <?php MostrarSidebar(); ?>
    <div class="main-wrapper">
        <?php MostrarHeader(); ?>
        <main class="app-contenido">
            <div class="page-header">
                <div><span class="page-eyebrow">KATH'S KITCHEN · CATERING</span><h1 class="page-title">Panel de administración</h1><p class="app-subtitulo">Resumen de pedidos, ventas e inventario del servicio de catering.</p></div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="home-account-link" href="../Menu/menu.php"><i class="bi bi-journal-richtext"></i>Administrar platos</a>
                    <a class="home-account-link" href="../Pedido/pedidos.php"><i class="bi bi-receipt"></i>Ver pedidos</a>
                </div>
            </div>
            <?php if ($panel === null) { ?>
                <div class="alert alert-secondary" role="alert">No se pudo cargar el resumen. Verifique el bloque Pedidos de Respaldo.sql.</div>
            <?php } else { $resumen = $panel['resumen']; ?>
            <div class="row g-4 mb-4">
                <div class="col-12 col-sm-6 col-xxl-3">
                    <a class="card p-4 h-100 panel-indicador" href="../Pedido/pedidos.php">
                        <span>Pedidos pendientes</span>
                        <strong><?php echo (int) $resumen['PedidosPendientes']; ?></strong>
                        <small>Esperan confirmación</small>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-xxl-3">
                    <a class="card p-4 h-100 panel-indicador" href="../Pedido/calendario.php">
                        <span>Eventos próximos</span>
                        <strong><?php echo (int) $resumen['EventosSemana']; ?></strong>
                        <small>En los próximos 7 días</small>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-xxl-3">
                    <div class="card p-4 h-100 panel-indicador">
                        <span>Ventas del mes</span>
                        <strong><?php echo FormatearMonto($resumen['VentasMes']); ?></strong>
                        <small>Pedidos no cancelados</small>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xxl-3">
                    <a class="card p-4 h-100 panel-indicador" href="../Menu/menu.php">
                        <span>Inventario bajo</span>
                        <strong><?php echo (int) $resumen['PlatosInventarioBajo']; ?></strong>
                        <small>Platos con 3 presentaciones o menos</small>
                    </a>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-12 col-xl-8">
                    <section class="card p-4 h-100">
                        <h2 class="card-title mb-1">Ventas de los últimos 6 meses</h2>
                        <p class="menu-table-note">Total en colones de los pedidos no cancelados, por mes en que se registraron.</p>
                        <?php
                            $etiquetasVentas = array_values(array_map(function ($mes) { return $mes['mes']; }, $panel['grafico']));
                            $valoresVentas = array_values(array_map(function ($mes) { return (float) $mes['ventas']; }, $panel['grafico']));
                        ?>
                        <div class="ventas-grafico-contenedor" style="position: relative; height: 300px;">
                            <canvas id="graficoVentas"></canvas>
                        </div>
                        <script id="datosVentas" type="application/json"><?php echo json_encode(['etiquetas' => $etiquetasVentas, 'valores' => $valoresVentas], JSON_UNESCAPED_UNICODE); ?></script>
                    </section>
                </div>
                <div class="col-12 col-xl-4">
                    <section class="card p-4 h-100">
                        <h2 class="card-title mb-3">Próximos eventos</h2>
                        <?php if (!$panel['proximos']) { ?>
                            <p class="menu-table-note mb-0">No hay eventos pendientes o confirmados.</p>
                        <?php } else { ?>
                            <ul class="list-unstyled proximos-eventos mb-0">
                                <?php foreach ($panel['proximos'] as $pedido) { ?>
                                    <li>
                                        <div>
                                            <strong>#<?php echo (int) $pedido['Consecutivo']; ?> · <?php echo htmlspecialchars($pedido['Nombre'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <small><?php echo FormatearFecha($pedido['FechaEvento']); ?></small>
                                        </div>
                                        <span class="menu-status estado-pedido-<?php echo (int) $pedido['ConsecutivoEstado']; ?>"><?php echo htmlspecialchars($pedido['NombreEstado'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </section>
                </div>
            </div>
            <?php } ?>
        </main>
        <?php MostrarFooter(); ?>
    </div>
    <?php IncludeJS(); ?>
    <?php if ($panel !== null) { ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        (function () {
            const nodoDatos = document.getElementById('datosVentas');
            const lienzo = document.getElementById('graficoVentas');
            if (!nodoDatos || !lienzo || typeof Chart === 'undefined') return;

            const datos = JSON.parse(nodoDatos.textContent);
            const colones = new Intl.NumberFormat('es-CR', { style: 'currency', currency: 'CRC', maximumFractionDigits: 0 });
            const colorMarca = (getComputedStyle(document.body).getPropertyValue('--color-primario') || '#3b493c').trim() || '#3b493c';

            new Chart(lienzo.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: datos.etiquetas,
                    datasets: [{
                        label: 'Ventas del mes',
                        data: datos.valores,
                        backgroundColor: colorMarca,
                        borderRadius: 8,
                        maxBarThickness: 64
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: function (contexto) { return colones.format(contexto.raw); } } }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: function (valor) { return colones.format(valor); } } }
                    }
                }
            });
        })();
    </script>
    <?php } ?>
</body>
</html>
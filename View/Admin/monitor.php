<?php
include_once '../layoutInterno.php';
ValidarVistaAdmin();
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
                <div><span class="page-eyebrow">KATH'S KITCHEN · CATERING</span><h1 class="page-title">Panel de administración</h1><p class="app-subtitulo">Administra los platos y el inventario de presentaciones.</p></div>
            </div>
            <section class="panel-welcome">
                <span class="panel-eyebrow">MENÚ DE CATERING</span>
                <h2>Todo listo para<br>tu próximo servicio.</h2>
                <p>Agrega platos, actualiza sus precios y registra cuántas presentaciones tienes disponibles.</p>
                <a class="btn btn-panel" href="../Menu/menu.php">Administrar platos <i class="bi bi-arrow-right ms-2"></i></a>
            </section>
        </main>
        <?php MostrarFooter(); ?>
    </div>
    <?php IncludeJS(); ?>
</body>
</html>

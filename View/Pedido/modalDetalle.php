<div id="datosPedido" data-token="<?php echo htmlspecialchars($_SESSION['TokenPedido'], ENT_QUOTES, 'UTF-8'); ?>"></div>
<div class="modal fade" id="modalPedido" tabindex="-1" aria-labelledby="modalPedidoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPedidoTitulo">Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p id="modalPedidoCargando" class="text-center py-4 mb-0" role="status">Cargando detalle…</p>
                <div id="modalPedidoContenido" class="d-none">
                    <dl class="row detalle-pedido-datos">
                        <dt class="col-sm-4">Cliente</dt><dd class="col-sm-8" data-campo="cliente"></dd>
                        <dt class="col-sm-4">Estado</dt><dd class="col-sm-8" data-campo="estado"></dd>
                        <dt class="col-sm-4">Fecha del evento</dt><dd class="col-sm-8" data-campo="fechaEvento"></dd>
                        <dt class="col-sm-4">Fecha del pedido</dt><dd class="col-sm-8" data-campo="fechaPedido"></dd>
                        <dt class="col-sm-4">Dirección</dt><dd class="col-sm-8" data-campo="direccion"></dd>
                        <dt class="col-sm-4">Teléfono</dt><dd class="col-sm-8" data-campo="telefono"></dd>
                        <dt class="col-sm-4">Notas</dt><dd class="col-sm-8" data-campo="notas"></dd>
                    </dl>
                    <div class="table-responsive">
                        <table class="table align-middle menu-table">
                            <thead><tr><th>Plato</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
                            <tbody id="modalPedidoDetalle"></tbody>
                        </table>
                    </div>
                    <p class="text-end mb-0"><strong>Total: <span data-campo="total"></span></strong></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

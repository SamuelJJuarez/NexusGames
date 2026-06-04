<?php
/**
 * Vista de Historial de Pedidos - historial.php
 */
?>
<main class="history-wrapper container">
    <div class="history-header">
        <h1>MIS <span class="neon-text">PEDIDOS</span></h1>
        <p>Consulta el historial de todas tus compras y el estado de entrega en tiempo real.</p>
    </div>

    <?php if (empty($pedidos)): ?>
        <div class="empty-history-box" style="text-align: center; padding: 60px 20px; background: var(--card-bg); border-radius: 12px; border: 1px dashed #444;">
            <i class="fas fa-receipt" style="font-size: 4rem; color: var(--primary-color); margin-bottom: 20px;"></i>
            <h2>Aún no tienes pedidos registrados</h2>
            <p style="color: #aaa; margin-bottom: 25px;">Cuando realices compras aparecerán listadas de forma detallada aquí.</p>
            <a href="<?= BASE_URL ?>/catalogo" class="btn btn-primary btn-large">IR DE COMPRAS</a>
        </div>
    <?php else: ?>
        <div class="table-responsive-gamer">
            <table class="table-gamer">
                <thead>
                    <tr>
                        <th>PEDIDO #</th>
                        <th>FECHA COMPRA</th>
                        <th>MÉTODO DE PAGO</th>
                        <th>TOTAL</th>
                        <th>ESTADO DE ENTREGA</th>
                        <th style="text-align: center;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $ped): ?>
                        <tr>
                            <td class="bold-text">#<?= $ped['id_pedido'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($ped['fecha_pedido'])) ?></td>
                            <td><?= htmlspecialchars($ped['metodo_pago_nombre']) ?></td>
                            <td class="neon-green-text bold-text">$<?= number_format($ped['total'], 2) ?> MXN</td>
                            <td>
                                <?php
                                $estado = $ped['estado'];
                                $badgeClass = '';
                                switch ($estado) {
                                    case 'Pendiente': $badgeClass = 'badge-pendiente'; break;
                                    case 'Pagado':    $badgeClass = 'badge-pagado'; break;
                                    case 'Enviado':   $badgeClass = 'badge-enviado'; break;
                                    case 'Entregado': $badgeClass = 'badge-entregado'; break;
                                    case 'Cancelado': $badgeClass = 'badge-cancelado'; break;
                                }
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= $estado ?></span>
                            </td>
                            <td style="text-align: center;">
                                <a href="<?= BASE_URL ?>/pedidos/detalle/<?= $ped['id_pedido'] ?>" class="btn btn-secondary btn-small">
                                    <i class="fas fa-eye"></i> Ver Detalles
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

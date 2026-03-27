<!-- AUTO-COMMENT: Fichier views\order\my_orders.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Mes commandes</h2>

    <?php if (empty($orders)): ?>
        <p>Vous n avez pas encore passe de commande.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Adresse</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= (int) $order['id'] ?></td>
                            <td><?= e($order['created_at']) ?></td>
                            <td><?= e($order['adresse']) ?> - <?= e($order['precisom']) ?></td>
                            <td><?= number_format((int) $order['total'], 0, ',', ' ') ?> FCFA</td>
                            <td>
                                <span class="status-badge <?= e(status_class($order['status'] ?? 'en_attente')) ?>">
                                    <?= e(status_label($order['status'] ?? 'en_attente')) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

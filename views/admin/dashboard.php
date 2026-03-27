<!-- AUTO-COMMENT: Fichier views\admin\dashboard.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Tableau de bord administrateur</h2>
    <div class="stats-grid">
        <article class="stat-card">
            <h3>Commandes</h3>
            <p>Total : <?= (int) ($orderStats['total_orders'] ?? 0) ?></p>
            <p>En attente : <?= (int) ($orderStats['pending_orders'] ?? 0) ?></p>
            <p>Validees : <?= (int) ($orderStats['validated_orders'] ?? 0) ?></p>
            <p>Rejetees : <?= (int) ($orderStats['rejected_orders'] ?? 0) ?></p>
            <p>Montant cumule : <?= number_format((int) ($orderStats['amount_total'] ?? 0), 0, ',', ' ') ?> FCFA</p>
        </article>

        <article class="stat-card">
            <h3>Reservations</h3>
            <p>Total : <?= (int) ($reservationStats['total_reservations'] ?? 0) ?></p>
            <p>En attente : <?= (int) ($reservationStats['pending_reservations'] ?? 0) ?></p>
            <p>Validees : <?= (int) ($reservationStats['validated_reservations'] ?? 0) ?></p>
            <p>Rejetees : <?= (int) ($reservationStats['rejected_reservations'] ?? 0) ?></p>
        </article>
    </div>
</section>

<section class="panel" id="products-admin">
    <div class="panel-head">
        <h3>Produits</h3>
        <a class="btn" href="<?= e(route_url('admin_add_product')) ?>">Ajouter un produit</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="5">Aucun produit.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int) $product['id'] ?></td>
                            <td><img class="table-thumb" src="<?= e(product_image_url($product['img'] ?? '')) ?>" alt="<?= e($product['name']) ?>"></td>
                            <td><?= e($product['name']) ?></td>
                            <td><?= number_format((int) $product['price'], 0, ',', ' ') ?> FCFA</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn" href="<?= e(route_url('admin_edit_product', ['id' => (int) $product['id']])) ?>">Modifier</a>
                                    <form action="<?= e(route_url('admin_delete_product')) ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                        <button type="submit" class="btn btn-danger" data-confirm="Supprimer ce produit ?">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel" id="orders-admin">
    <h3>Commandes clients</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Adresse</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="8">Aucune commande.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= (int) $order['id'] ?></td>
                            <td><?= e(($order['prenom'] ?? '') . ' ' . ($order['nom'] ?? '')) ?></td>
                            <td>
                                <?= e($order['email'] ?? '') ?><br>
                                <?= e($order['telephone'] ?? '-') ?>
                            </td>
                            <td><?= e($order['adresse']) ?> - <?= e($order['precisom']) ?></td>
                            <td><?= number_format((int) $order['total'], 0, ',', ' ') ?> FCFA</td>
                            <td><?= e($order['created_at']) ?></td>
                            <td>
                                <span class="status-badge <?= e(status_class($order['status'] ?? 'en_attente')) ?>">
                                    <?= e(status_label($order['status'] ?? 'en_attente')) ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <form action="<?= e(route_url('admin_set_order_status')) ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                        <input type="hidden" name="status" value="validee">
                                        <button type="submit" class="btn">Valider</button>
                                    </form>

                                    <form action="<?= e(route_url('admin_set_order_status')) ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                        <input type="hidden" name="status" value="rejetee">
                                        <button type="submit" class="btn btn-warning" data-confirm="Rejeter cette commande ?">Rejeter</button>
                                    </form>

                                    <a class="btn" href="<?= e(route_url('admin_edit_order', ['id' => (int) $order['id']])) ?>">Modifier</a>

                                    <form action="<?= e(route_url('admin_delete_order')) ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                        <button type="submit" class="btn btn-danger" data-confirm="Supprimer cette commande ?">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel" id="reservations-admin">
    <h3>Reservations clients</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Date/Heure</th>
                    <th>Type</th>
                    <th>Places</th>
                    <th>Occasion</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reservations)): ?>
                    <tr><td colspan="9">Aucune reservation.</td></tr>
                <?php else: ?>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= (int) $reservation['id'] ?></td>
                            <td><?= e(($reservation['prenom'] ?? '') . ' ' . ($reservation['nom'] ?? '')) ?></td>
                            <td>
                                <?= e($reservation['email'] ?? '') ?><br>
                                <?= e($reservation['telephone'] ?? '-') ?>
                            </td>
                            <td><?= e($reservation['jours']) ?> - <?= e($reservation['heure']) ?></td>
                            <td><?= e($reservation['type_r']) ?></td>
                            <td><?= (int) $reservation['place'] ?></td>
                            <td><?= e($reservation['occasion']) ?></td>
                            <td>
                                <span class="status-badge <?= e(status_class($reservation['status'] ?? 'en_attente')) ?>">
                                    <?= e(status_label($reservation['status'] ?? 'en_attente')) ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <form action="<?= e(route_url('admin_set_reservation_status')) ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= (int) $reservation['id'] ?>">
                                        <input type="hidden" name="status" value="validee">
                                        <button type="submit" class="btn">Valider</button>
                                    </form>

                                    <form action="<?= e(route_url('admin_set_reservation_status')) ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= (int) $reservation['id'] ?>">
                                        <input type="hidden" name="status" value="rejetee">
                                        <button type="submit" class="btn btn-warning" data-confirm="Rejeter cette reservation ?">Rejeter</button>
                                    </form>

                                    <a class="btn" href="<?= e(route_url('admin_edit_reservation', ['id' => (int) $reservation['id']])) ?>">Modifier</a>

                                    <form action="<?= e(route_url('admin_delete_reservation')) ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= (int) $reservation['id'] ?>">
                                        <button type="submit" class="btn btn-danger" data-confirm="Supprimer cette reservation ?">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

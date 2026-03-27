<!-- AUTO-COMMENT: Fichier views\cart\show.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Mon panier</h2>

    <?php if (empty($items)): ?>
        <p>Votre panier est vide.</p>
        <a href="<?= e(route_url('menu')) ?>" class="btn">Voir le menu</a>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantite</th>
                        <th>Sous-total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= e($item['product']['name']) ?></td>
                            <td><?= number_format((int) $item['product']['price'], 0, ',', ' ') ?> FCFA</td>
                            <td>
                                <form action="<?= e(route_url('update_cart')) ?>" method="POST" class="inline-form">
                                    <input type="hidden" name="id" value="<?= (int) $item['product']['id'] ?>">
                                    <input type="number" name="quantity" min="0" value="<?= (int) $item['quantity'] ?>" required>
                                    <button type="submit" class="btn">Mettre a jour</button>
                                </form>
                            </td>
                            <td><?= number_format((int) $item['subtotal'], 0, ',', ' ') ?> FCFA</td>
                            <td>
                                <form action="<?= e(route_url('remove_from_cart')) ?>" method="POST">
                                    <input type="hidden" name="id" value="<?= (int) $item['product']['id'] ?>">
                                    <button type="submit" class="btn btn-danger" data-confirm="Supprimer cet article du panier ?">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total</th>
                        <th><?= number_format((int) $total, 0, ',', ' ') ?> FCFA</th>
                        <th>
                            <form action="<?= e(route_url('clear_cart')) ?>" method="POST">
                                <button type="submit" class="btn btn-danger" data-confirm="Vider completement le panier ?">Vider</button>
                            </form>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="actions-row">
            <a class="btn btn-secondary" href="<?= e(route_url('menu')) ?>">Continuer mes achats</a>
            <a class="btn" href="<?= e(route_url('checkout')) ?>">Passer la commande</a>
        </div>
    <?php endif; ?>
</section>

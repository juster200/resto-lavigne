<?php
// AUTO-COMMENT: Fichier views\cart\panier.php - logique PHP / vue.
/**
 * Vue du panier (panier.php).
 * Attend les variables : $items, $total, $cartCount.
 */
$title = 'Mon panier - LA VIGNE';
ob_start();
?>
<h1>Mon panier</h1>
<?php if (empty($items)): ?>
    <p>Votre panier est vide.</p>
<?php else: ?>
     <table class="cart">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>QuantitÃ©</th>
                <th>Sous-total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
             <tr>
                <td><?= htmlspecialchars($item['product']['name']) ?></td>
                <td><?= number_format($item['product']['price'], 0, ',', ' ') ?> FCFA</td>
                <td>
                    <form action="index.php?action=update_cart" method="POST">
                        <input type="hidden" name="id" value="<?= $item['product']['id'] ?>">
                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0">
                        <button type="submit">Mettre Ã  jour</button>
                    </form>
                </td>
                <td><?= number_format($item['subtotal'], 0, ',', ' ') ?> FCFA</td>
                <td>
                    <a href="index.php?action=remove_from_cart&id=<?= $item['product']['id'] ?>">Supprimer</a>
                </td>
             </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
             <tr>
                <th colspan="3">Total</th>
                <th><?= number_format($total, 0, ',', ' ') ?> FCFA</th>
                <th><a href="index.php?action=clear_cart">Vider le panier</a></th>
             </tr>
        </tfoot>
     </table>
    <p><a href="index.php?action=checkout" class="btn">Passer la commande</a></p>
<?php endif; ?>
<a href="index.php?action=menu">Continuer mes achats</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/main.php';
?>

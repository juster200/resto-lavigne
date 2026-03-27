<?php
// AUTO-COMMENT: Fichier views\product\product_list.php - logique PHP / vue.
/**
 * Vue partielle : affichage d'une grille de produits.
 * Attend une variable $products (tableau associatif avec 'id','name','price','img').
 */
if (!empty($products)): ?>
    <div class="products">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="assets/images/<?= htmlspecialchars($product['img']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</p>
                <a href="index.php?action=add_to_cart&id=<?= $product['id'] ?>" class="btn">Ajouter au panier</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Aucun produit disponible.</p>
<?php endif; ?>

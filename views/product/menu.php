<!-- AUTO-COMMENT: Fichier views\product\menu.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Notre menu</h2>
    <p>Choisissez vos plats et ajoutez-les au panier.</p>

    <div class="products">
        <?php if (empty($products)): ?>
            <p>Aucun produit disponible.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <article class="product-card">
                    <img src="<?= e(product_image_url($product['img'] ?? '')) ?>" alt="<?= e($product['name']) ?>">
                    <h3><?= e($product['name']) ?></h3>
                    <p><?= number_format((int) $product['price'], 0, ',', ' ') ?> FCFA</p>

                    <?php if ($currentUser && ($currentUser['role'] ?? '') !== 'admin'): ?>
                        <a class="btn" href="<?= e(route_url('add_to_cart', ['id' => (int) $product['id']])) ?>">Ajouter au panier</a>
                    <?php elseif (!$currentUser): ?>
                        <a class="btn" href="<?= e(route_url('login')) ?>">Se connecter pour commander</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

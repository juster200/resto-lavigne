<!-- AUTO-COMMENT: Fichier views\admin\product_form.php - vue HTML/PHP. -->
<section class="panel narrow">
    <h2><?= $mode === 'edit' ? 'Modifier un produit' : 'Ajouter un produit' ?></h2>

    <?php if (!empty($error)): ?>
        <p class="flash flash-error"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="<?= e($mode === 'edit' ? route_url('admin_update_product') : route_url('admin_do_add_product')) ?>" method="POST" enctype="multipart/form-data">
        <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="id" value="<?= (int) ($product['id'] ?? 0) ?>">
        <?php endif; ?>
        <input type="hidden" name="current_img" value="<?= e($product['img'] ?? '') ?>">

        <div>
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name" required value="<?= e($product['name'] ?? '') ?>">
        </div>

        <div>
            <label for="price">Prix (FCFA)</label>
            <input type="number" id="price" name="price" min="1" required value="<?= e($product['price'] ?? '') ?>">
        </div>

        <div>
            <label for="image_file">Televerser une image produit</label>
            <input type="file" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
            <small>Formats autorises: JPG, PNG, WEBP, GIF, SVG (max 5 Mo).</small>
        </div>

        <div>
            <label for="img">Ou utiliser une image existante (nom du fichier)</label>
            <input list="images-list" id="img" name="img" value="<?= e($product['img'] ?? '') ?>" placeholder="ex: plat1.jpg">
            <datalist id="images-list">
                <?php foreach ($availableImages as $imgName): ?>
                    <option value="<?= e($imgName) ?>"></option>
                <?php endforeach; ?>
            </datalist>
            <small>Images detectees dans `public/assets/image` et `public/assets/images`.</small>
        </div>

        <?php if (!empty($product['img'])): ?>
            <div>
                <small>Image actuelle:</small><br>
                <img src="<?= e(product_image_url($product['img'])) ?>" alt="Image actuelle" class="table-thumb">
            </div>
        <?php endif; ?>

        <div class="actions-row">
            <button type="submit" class="btn"><?= $mode === 'edit' ? 'Mettre a jour' : 'Ajouter' ?></button>
            <a class="btn btn-secondary" href="<?= e(route_url('admin')) ?>">Retour</a>
        </div>
    </form>
</section>

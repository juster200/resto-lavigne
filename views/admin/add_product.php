<?php
// AUTO-COMMENT: Fichier views\admin\add_product.php - logique PHP / vue.
$title = 'Ajouter un produit - Administration';
$cartCount = 0;
include __DIR__ . '/../layout/header.php';
?>
<h1>Ajouter un produit</h1>
<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<?php if (isset($success)): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>
<form action="index.php?action=admin_do_add_product" method="POST">
    <div>
        <label for="name">Nom :</label>
        <input type="text" name="name" id="name" required>
    </div>
    <div>
        <label for="price">Prix (FCFA) :</label>
        <input type="number" name="price" id="price" min="0" required>
    </div>
    <div>
        <label for="img">Nom de l'image :</label>
        <input type="text" name="img" id="img" placeholder="ex: plat1.jpg" required>
    </div>
    <button type="submit">Ajouter</button>
</form>
<?php include __DIR__ . '/../layout/footer.php'; ?>

<?php
// AUTO-COMMENT: Fichier views\order\commande.php - logique PHP / vue.
/**
 * Vue de la commande (commande.php).
 * Attend une variable $error (optionnelle).
 */
$title = 'Validation de commande - LA VIGNE';
ob_start();
?>
<h1>Validation de la commande</h1>
<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form action="index.php?action=place_order" method="POST">
    <div>
        <label for="adresse">Adresse (quartier) :</label>
        <input type="text" name="adresse" id="adresse" required>
    </div>
    <div>
        <label for="precisom">PrÃ©cision localisation :</label>
        <input type="text" name="precisom" id="precisom" required>
    </div>
    <button type="submit">Confirmer la commande</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/main.php';
?>

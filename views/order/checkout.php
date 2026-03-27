<!-- AUTO-COMMENT: Fichier views\order\checkout.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Validation de la commande</h2>

    <?php if (!empty($error)): ?>
        <p class="flash flash-error"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="<?= e(route_url('place_order')) ?>" method="POST">
        <div>
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" required value="<?= e($old['adresse'] ?? '') ?>">
        </div>

        <div>
            <label for="precisom">Precision de localisation</label>
            <input type="text" id="precisom" name="precisom" required value="<?= e($old['precisom'] ?? '') ?>">
        </div>

        <button type="submit" class="btn">Confirmer la commande</button>
    </form>
</section>

<!-- AUTO-COMMENT: Fichier views\admin\order_form.php - vue HTML/PHP. -->
<section class="panel narrow">
    <h2>Modifier une commande</h2>

    <form action="<?= e(route_url('admin_update_order')) ?>" method="POST">
        <input type="hidden" name="id" value="<?= (int) ($order['id'] ?? 0) ?>">

        <div>
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" required value="<?= e($order['adresse'] ?? '') ?>">
        </div>

        <div>
            <label for="precisom">Precision</label>
            <input type="text" id="precisom" name="precisom" required value="<?= e($order['precisom'] ?? '') ?>">
        </div>

        <div>
            <label for="status">Statut</label>
            <select id="status" name="status" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= (($order['status'] ?? '') === $status) ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="actions-row">
            <button type="submit" class="btn">Enregistrer</button>
            <a class="btn btn-secondary" href="<?= e(route_url('admin')) ?>">Retour</a>
        </div>
    </form>
</section>

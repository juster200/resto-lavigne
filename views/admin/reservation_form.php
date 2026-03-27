<!-- AUTO-COMMENT: Fichier views\admin\reservation_form.php - vue HTML/PHP. -->
<section class="panel narrow">
    <h2>Modifier une reservation</h2>

    <form action="<?= e(route_url('admin_update_reservation')) ?>" method="POST">
        <input type="hidden" name="id" value="<?= (int) ($reservation['id'] ?? 0) ?>">

        <div>
            <label for="type_r">Type</label>
            <select id="type_r" name="type_r" required>
                <option value="simple" <?= (($reservation['type_r'] ?? '') === 'simple') ? 'selected' : '' ?>>Simple</option>
                <option value="VIP" <?= (($reservation['type_r'] ?? '') === 'VIP') ? 'selected' : '' ?>>VIP</option>
            </select>
        </div>

        <div>
            <label for="place">Places</label>
            <input type="number" id="place" name="place" min="1" required value="<?= e($reservation['place'] ?? '') ?>">
        </div>

        <div>
            <label for="occasion">Occasion</label>
            <input type="text" id="occasion" name="occasion" required value="<?= e($reservation['occasion'] ?? '') ?>">
        </div>

        <div>
            <label for="jours">Date</label>
            <input type="date" id="jours" name="jours" required value="<?= e($reservation['jours'] ?? '') ?>">
        </div>

        <div>
            <label for="heure">Heure</label>
            <input type="time" id="heure" name="heure" required value="<?= e($reservation['heure'] ?? '') ?>">
        </div>

        <div>
            <label for="status">Statut</label>
            <select id="status" name="status" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= (($reservation['status'] ?? '') === $status) ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="actions-row">
            <button type="submit" class="btn">Enregistrer</button>
            <a class="btn btn-secondary" href="<?= e(route_url('admin')) ?>">Retour</a>
        </div>
    </form>
</section>

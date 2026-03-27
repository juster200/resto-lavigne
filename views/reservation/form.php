<!-- AUTO-COMMENT: Fichier views\reservation\form.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Reserver une table</h2>

    <?php if (!empty($error)): ?>
        <p class="flash flash-error"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="<?= e(route_url('create_reservation')) ?>" method="POST" id="reservation-form">
        <div>
            <label for="type_r">Type</label>
            <select id="type_r" name="type_r" required>
                <option value="simple" <?= (($old['type_r'] ?? '') === 'simple') ? 'selected' : '' ?>>Simple</option>
                <option value="VIP" <?= (($old['type_r'] ?? '') === 'VIP') ? 'selected' : '' ?>>VIP</option>
            </select>
        </div>

        <div>
            <label for="place">Nombre de places</label>
            <input type="number" id="place" name="place" min="1" required value="<?= e($old['place'] ?? '') ?>">
        </div>

        <div>
            <label for="occasion">Occasion</label>
            <select id="occasion" name="occasion" required>
                <?php
                $occasions = ['mariage', 'anniversaire', 'fetes', 'diner a deux', 'diner amical', 'autre'];
                $selectedOccasion = $old['occasion'] ?? '';
                foreach ($occasions as $oc):
                ?>
                    <option value="<?= e($oc) ?>" <?= $selectedOccasion === $oc ? 'selected' : '' ?>><?= e(ucfirst($oc)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="date">Date</label>
            <input type="date" id="date" name="date" required value="<?= e($old['date'] ?? '') ?>">
        </div>

        <div>
            <label for="heure">Heure</label>
            <input type="time" id="heure" name="heure" required value="<?= e($old['heure'] ?? '') ?>">
        </div>

        <button type="submit" class="btn">Reserver</button>
    </form>
</section>

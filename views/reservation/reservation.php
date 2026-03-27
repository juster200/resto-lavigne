<?php
// AUTO-COMMENT: Fichier views\reservation\reservation.php - logique PHP / vue.
/**
 * Vue de rÃ©servation (reservation.php).
 * Attend une variable $error (optionnelle).
 */
$title = 'RÃ©servation - LA VIGNE';
ob_start();
?>
<h1>RÃ©server une table</h1>
<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form action="index.php?action=create_reservation" method="POST">
    <div>
        <label for="type_r">Type :</label>
        <select name="type_r" id="type_r" required>
            <option value="simple">Simple</option>
            <option value="VIP">VIP</option>
        </select>
    </div>
    <div>
        <label for="place">Nombre de places :</label>
        <input type="number" name="place" id="place" min="1" required>
    </div>
    <div>
        <label for="occasion">Occasion :</label>
        <select name="occasion" id="occasion" required>
            <option value="mariage">Mariage</option>
            <option value="anniversaire">Anniversaire</option>
            <option value="FianÃ§ailles">FianÃ§ailles</option>
            <option value="diner Ã  2">DÃ®ner Ã  deux</option>
            <option value="diner amical">DÃ®ner amical</option>
            <option value="autre">Autre</option>
        </select>
    </div>
    <div>
        <label for="date">Date :</label>
        <input type="date" name="date" id="date" required>
    </div>
    <div>
        <label for="heure">Heure :</label>
        <input type="time" name="heure" id="heure" required>
    </div>
    <button type="submit">RÃ©server</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/main.php';
?>

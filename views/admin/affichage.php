<?php
// AUTO-COMMENT: Fichier views\admin\affichage.php - logique PHP / vue.
/**
 * Vue admin : affichage des rÃ©servations.
 * Attend $reservations (tableau).
 */
$title = 'Gestion des rÃ©servations - Administration';
ob_start();
?>
<h1>Liste des rÃ©servations</h1>
<?php if (empty($reservations)): ?>
    <p>Aucune rÃ©servation.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Type</th>
                <th>Places</th>
                <th>Occasion</th>
                <th>Date</th>
                <th>Heure</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($reservations as $r): ?>
             <tr>
                <td><?= $r['id'] ?></td>
                <td><?= $r['user_id'] ?></td>
                <td><?= htmlspecialchars($r['type_r']) ?></td>
                <td><?= $r['place'] ?></td>
                <td><?= htmlspecialchars($r['occasion']) ?></td>
                <td><?= $r['jours'] ?></td>
                <td><?= $r['heure'] ?></td>
             </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<a href="index.php?action=admin" class="btn">Retour au tableau de bord</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/main.php';
?>

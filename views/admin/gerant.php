<?php
// AUTO-COMMENT: Fichier views\admin\gerant.php - logique PHP / vue.
/**
 * Vue admin : affichage des commandes et rÃ©servations.
 * Attend $orders et $reservations.
 */
$title = 'Gestion globale - Administration';
ob_start();
?>
<h1>Tableau de bord gÃ©rant</h1>

<h2>Commandes</h2>
<?php if (empty($orders)): ?>
    <p>Aucune commande.</p>
<?php else: ?>
    <table>
        <thead>
             <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Adresse</th>
                <th>Total</th>
                <th>Date</th>
             </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
             <tr>
                <td><?= $order['id'] ?></td>
                <td><?= $order['user_id'] ?></td>
                <td><?= htmlspecialchars($order['adresse']) ?> - <?= htmlspecialchars($order['precisom']) ?></td>
                <td><?= number_format($order['total'], 0, ',', ' ') ?> FCFA</td>
                <td><?= $order['created_at'] ?></td>
             </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<h2>RÃ©servations</h2>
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

<a href="index.php?action=admin_add_product" class="btn">Ajouter un produit</a>
<a href="index.php?action=admin" class="btn">Retour au tableau de bord</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/main.php';
?>

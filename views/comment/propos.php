<?php
// AUTO-COMMENT: Fichier views\comment\propos.php - logique PHP / vue.
/**
 * Vue Ã  propos avec commentaires.
 * Attend $comments (tableau).
 */
$title = 'Ã€ propos - LA VIGNE';
ob_start();
?>
<div class="about">
    <h2>Ã€ propos de LA VIGNE</h2>
    <p>Le restaurant LA VIGNE a Ã©tÃ© crÃ©Ã© en 1980 par Salim FATOURADA, originaire dâ€™IsraÃ«l. Au dÃ©but, spÃ©cialisÃ© dans la biÃ¨re et les plats occidentaux. En 2000, son fils Amid agrandit l'Ã©tablissement et ajoute des plats europÃ©ens et africains. En 2020, un service de livraison est lancÃ©.</p>
    <p>LA VIGNE est un lieu luxueux avec deux Ã©tages (ordinaire et VIP) et trois grandes salles pour Ã©vÃ©nements (mariage, anniversaire...). SpÃ©cialitÃ©s : plats occidentaux, europÃ©ens et africains.</p>
    <p>Elle est situÃ©e Ã  LomÃ©, quartier d'AgbalÃ©pÃ©do, prÃ¨s de la station Total.</p>
</div>

<div class="contact">
    <h2>Contact</h2>
    <ul>
        <li>Lieu : AgbalÃ©pÃ©do, prÃ¨s de la station Total.</li>
        <li>TÃ©lÃ©phone : 92-58-54-54 / 79-48-52-14</li>
        <li>Email : <a href="mailto:restovigne@gmail.com">restovigne@gmail.com</a></li>
        <li>WhatsApp : 92-58-54-54</li>
        <li>Fax : 0011-25-459-584</li>
    </ul>
</div>

<div class="services">
    <h2>Nos services</h2>
    <ul>
        <li>RÃ©servation</li>
        <li>Formation en cuisine</li>
        <li>Service traiteur</li>
        <li>Livraison Ã  domicile</li>
    </ul>
</div>

<div class="comments">
    <h2>Commentaires</h2>
    <form action="index.php?action=add_comment" method="POST">
        <input type="text" name="pseudo" placeholder="Votre nom" required>
        <textarea name="commentaire" placeholder="Votre commentaire" required></textarea>
        <button type="submit">Envoyer</button>
    </form>

    <h3>Vos commentaires</h3>
    <?php if (empty($comments)): ?>
        <p>Aucun commentaire pour le moment.</p>
    <?php else: ?>
        <?php foreach ($comments as $c): ?>
            <div class="comment">
                <strong><?= htmlspecialchars($c['nom']) ?></strong>
                <p><?= nl2br(htmlspecialchars($c['commentaire'])) ?></p>
                <small><?= $c['created_at'] ?></small>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/main.php';
?>

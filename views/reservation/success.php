<!-- AUTO-COMMENT: Fichier views\reservation\success.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Reservation enregistree</h2>
    <p>Votre reservation est en attente de validation.</p>
    <ul>
        <li>Type : <?= e($type) ?></li>
        <li>Places : <?= (int) $place ?></li>
        <li>Occasion : <?= e($occasion) ?></li>
        <li>Date : <?= e($date) ?></li>
        <li>Heure : <?= e($heure) ?></li>
    </ul>
    <p>Vous recevrez le retour dans "Mes reservations" (validee ou rejetee).</p>

    <div class="actions-row">
        <a class="btn" href="<?= e(route_url('my_reservations')) ?>">Voir mes reservations</a>
        <a class="btn btn-secondary" href="<?= e(route_url('index')) ?>">Retour accueil</a>
    </div>
</section>

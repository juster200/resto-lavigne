<!-- AUTO-COMMENT: Fichier views\order\success.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Commande enregistree</h2>
    <p>Votre commande numero <strong>#<?= (int) $orderId ?></strong> est en attente de validation.</p>
    <p>Vous recevrez le retour dans la page "Mes commandes" (validee ou rejetee).</p>

    <div class="actions-row">
        <a class="btn" href="<?= e(route_url('my_orders')) ?>">Voir mes commandes</a>
        <a class="btn btn-secondary" href="<?= e(route_url('menu')) ?>">Retour au menu</a>
    </div>
</section>

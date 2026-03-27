<?php
// AUTO-COMMENT: Fichier views\layouts\main.php - logique PHP / vue.
$bodyStyle = '';
if (!empty($backgroundImage)) {
    $bodyStyle = "--page-bg-image: url('" . e($backgroundImage) . "');";
}

$isAdmin = $currentUser && (($currentUser['role'] ?? '') === 'admin');
$isSimpleHome = (!$currentUser && ($currentAction ?? 'index') === 'index');
$pageClass = 'page-' . preg_replace('/[^a-z0-9_-]/i', '-', (string) ($currentAction ?? 'index'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="<?= e($pageClass) ?>" style="<?= e($bodyStyle) ?>">
    <header class="site-header">
        <div class="brand-block">
            <h1 class="brand-title">LA VIGNE</h1>
            <p class="brand-subtitle">Cuisine authentique, service premium</p>
        </div>
        <nav class="main-nav">
            <?php if (!$isSimpleHome): ?>
                <a href="<?= e(route_url('index')) ?>">Accueil</a>
                <?php if ($isAdmin): ?>
                    <a href="<?= e(route_url('admin')) ?>">Administration</a>
                <?php else: ?>
                    <a href="<?= e(route_url('menu')) ?>">Menu</a>
                    <a href="<?= e(route_url('about')) ?>">A propos</a>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($currentUser): ?>
                <?php if (!$isAdmin): ?>
                    <a href="<?= e(route_url('reservation')) ?>">Reservation</a>
                    <a href="<?= e(route_url('my_orders')) ?>">Mes commandes</a>
                    <a href="<?= e(route_url('my_reservations')) ?>">Mes reservations</a>
                    <a href="<?= e(route_url('cart')) ?>">Panier (<?= (int) $cartCount ?>)</a>
                <?php endif; ?>
                <span class="nav-user">Bonjour <?= e($currentUser['prenom'] ?? 'Utilisateur') ?></span>
                <a href="<?= e(route_url('logout')) ?>">Deconnexion</a>
            <?php else: ?>
                <a href="<?= e(route_url('login')) ?>">Connexion</a>
                <a href="<?= e(route_url('register')) ?>">Inscription</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="site-main">
        <?php if (!empty($flash)): ?>
            <div class="flash flash-<?= e($flash['type'] ?? 'info') ?>">
                <?= e($flash['message'] ?? '') ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> LA VIGNE - Tous droits reserves.</p>
    </footer>

    <div id="confirm-modal" class="modal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-text">
            <h3 id="confirm-title">Confirmation</h3>
            <p id="confirm-text">Etes-vous sur ?</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" data-modal-cancel>Annuler</button>
                <button type="button" class="btn" data-modal-confirm>Confirmer</button>
            </div>
        </div>
    </div>

    <script src="<?= e(asset_url('assets/js/script.js')) ?>"></script>
</body>
</html>

<!-- AUTO-COMMENT: Fichier views\home.php - vue HTML/PHP. -->
<section class="hero">
    <div class="hero-overlay">
        <h2>Bienvenue a LA VIGNE</h2>
        <p>Une page d accueil simple pour demarrer rapidement.</p>
        <?php if (!$currentUser): ?>
            <div class="hero-actions">
                <a class="btn" href="<?= e(route_url('login')) ?>">Connexion</a>
                <a class="btn btn-secondary" href="<?= e(route_url('register')) ?>">Inscription</a>
            </div>
        <?php elseif (($currentUser['role'] ?? '') === 'admin'): ?>
            <div class="hero-actions">
                <a class="btn" href="<?= e(route_url('admin')) ?>">Aller a l administration</a>
            </div>
        <?php else: ?>
            <div class="hero-actions">
                <a class="btn" href="<?= e(route_url('menu')) ?>">Voir le menu</a>
                <a class="btn btn-secondary" href="<?= e(route_url('reservation')) ?>">Reserver</a>
            </div>
        <?php endif; ?>
    </div>
</section>

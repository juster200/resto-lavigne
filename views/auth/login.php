<!-- AUTO-COMMENT: Fichier views\auth\login.php - vue HTML/PHP. -->
<section class="panel narrow">
    <h2>Connexion</h2>

    <?php if (!empty($error)): ?>
        <p class="flash flash-error"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="<?= e(route_url('do_login')) ?>" method="POST">
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= e($old['email'] ?? '') ?>">
        </div>

        <div>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn">Se connecter</button>
    </form>

    <p>Pas encore inscrit ? <a href="<?= e(route_url('register')) ?>">Creer un compte</a></p>
</section>

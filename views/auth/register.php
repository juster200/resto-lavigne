<!-- AUTO-COMMENT: Fichier views\auth\register.php - vue HTML/PHP. -->
<section class="panel narrow">
    <h2>Inscription</h2>

    <?php if (!empty($error)): ?>
        <p class="flash flash-error"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="<?= e(route_url('do_register')) ?>" method="POST" id="register-form">
        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required value="<?= e($old['nom'] ?? '') ?>">
        </div>

        <div>
            <label for="prenom">Prenom</label>
            <input type="text" id="prenom" name="prenom" required value="<?= e($old['prenom'] ?? '') ?>">
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= e($old['email'] ?? '') ?>">
        </div>

        <div>
            <label for="telephone">Telephone</label>
            <input type="tel" id="telephone" name="telephone" required value="<?= e($old['telephone'] ?? '') ?>" placeholder="Ex: 90000000">
        </div>

        <div>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>

        <div>
            <label for="confirm_password">Confirmer mot de passe</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
        </div>

        <button type="submit" class="btn">S inscrire</button>
    </form>

    <p>Deja inscrit ? <a href="<?= e(route_url('login')) ?>">Se connecter</a></p>
</section>

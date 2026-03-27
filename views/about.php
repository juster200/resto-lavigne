<!-- AUTO-COMMENT: Fichier views\about.php - vue HTML/PHP. -->
<section class="panel">
    <h2>A propos de LA VIGNE</h2>
    <p>Depuis 1980, LA VIGNE accueille ses clients avec une cuisine diversifiee, des salles pour evenements et un service sur mesure.</p>
    <p>Adresse : Agbalepedo, Lome. Contact : 92-58-54-54 / 79-48-52-14.</p>
</section>

<section class="panel">
    <h3>Nos services</h3>
    <ul>
        <li>Restauration sur place</li>
        <li>Livraison</li>
        <li>Reservation d espaces pour evenements</li>
        <li>Service traiteur</li>
    </ul>
</section>

<section class="panel">
    <h3>Commentaires</h3>
    <?php if ($currentUser): ?>
        <form action="<?= e(route_url('add_comment')) ?>" method="POST">
            <div>
                <label for="commentaire">Votre commentaire</label>
                <textarea id="commentaire" name="commentaire" required rows="4"></textarea>
            </div>
            <button type="submit" class="btn">Envoyer</button>
        </form>
    <?php else: ?>
        <p>Connectez-vous pour commenter.</p>
        <a class="btn" href="<?= e(route_url('login')) ?>">Se connecter</a>
    <?php endif; ?>

    <div class="comments-list">
        <?php if (empty($comments)): ?>
            <p>Aucun commentaire pour le moment.</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <article class="comment-item">
                    <h4><?= e($comment['nom']) ?></h4>
                    <p><?= nl2br(e($comment['commentaire'])) ?></p>
                    <small><?= e($comment['created_at']) ?></small>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

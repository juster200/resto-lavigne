<!-- AUTO-COMMENT: Fichier views\reservation\my_reservations.php - vue HTML/PHP. -->
<section class="panel">
    <h2>Mes reservations</h2>

    <?php if (empty($reservations)): ?>
        <p>Vous n avez aucune reservation.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Type</th>
                        <th>Places</th>
                        <th>Occasion</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= (int) $reservation['id'] ?></td>
                            <td><?= e($reservation['jours']) ?></td>
                            <td><?= e($reservation['heure']) ?></td>
                            <td><?= e($reservation['type_r']) ?></td>
                            <td><?= (int) $reservation['place'] ?></td>
                            <td><?= e($reservation['occasion']) ?></td>
                            <td>
                                <span class="status-badge <?= e(status_class($reservation['status'] ?? 'en_attente')) ?>">
                                    <?= e(status_label($reservation['status'] ?? 'en_attente')) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

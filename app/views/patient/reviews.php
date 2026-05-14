<?php
// app/views/patient/reviews.php
// $reviews = [...]
?>

<div class="dash-layout dash-layout--patient">
    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Mes avis</h1>
                <p class="dash-date"><?= count($reviews ?? []) ?> avis publiés</p>
            </div>
        </header>

        <div class="table-card">
            <table class="data-table data-table--full">
                <thead>
                    <tr>
                        
                        <th>Médecin</th>
                        <th>Spécialité</th>
                        <th>Date RDV</th>
                        <th>Date Avis</th>
                        <th>Note</th>
                        <th>Commentaire</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                        <tr>
                            
                            <td><strong>Dr. <?= htmlspecialchars($review->doctorName ?? '—') ?></strong></td>
                            <td class="td-muted"><?= htmlspecialchars($review->speciality ?? '—') ?></td>
                            <td><?= isset($review->appointmentDate) ? date('d/m/Y', strtotime($review->appointmentDate)) : '—' ?></td>
                            <td><?= isset($review->reviewDate) ? date('d/m/Y', strtotime($review->reviewDate)) : '—' ?></td>
                            <td><span class="status-badge status-badge--info"><?= intval($review->rating) ?>/5</span></td>
                            <td><?= htmlspecialchars($review->comment ?? '—') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="td-empty">Vous n'avez pas encore laissé d'avis.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
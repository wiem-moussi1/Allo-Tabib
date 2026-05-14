<?php
// app/views/patient/appointments.php
// $appointments = [...], $statusFilter = ''
?>

<div class="dash-layout dash-layout--patient">


    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Mes rendez-vous</h1>
                <p class="dash-date"><?= count($appointments ?? []) ?> rendez-vous</p>
            </div>
            <a href="<?= URLROOT ?>/?url=doctor/list" class="btn-dash-action">+ Nouveau RDV</a>
        </header>

        <?php if (!empty($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="tab-filters">
            <a href="<?= URLROOT ?>/?url=patient/appointments" class="tab-filter <?= empty($statusFilter) ? 'active' : '' ?>">Tous</a>
            <a href="<?= URLROOT ?>/?url=patient/appointments&status=pending" class="tab-filter <?= $statusFilter === 'pending' ? 'active' : '' ?>">⏳ En attente</a>
            <a href="<?= URLROOT ?>/?url=patient/appointments&status=confirmed" class="tab-filter <?= $statusFilter === 'confirmed' ? 'active' : '' ?>">✅ Confirmés</a>
            <a href="<?= URLROOT ?>/?url=patient/appointments&status=completed" class="tab-filter <?= $statusFilter === 'completed' ? 'active' : '' ?>">🏁 Terminés</a>
            <a href="<?= URLROOT ?>/?url=patient/appointments&status=cancelled" class="tab-filter <?= $statusFilter === 'cancelled' ? 'active' : '' ?>">❌ Annulés</a>
        </div>

        <div class="table-card">
            <table class="data-table data-table--full">
                <thead>
                    <tr><th>Médecin</th><th>Spécialité</th><th>Date</th><th>Horaire</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (!empty($appointments)): ?>
                        <?php foreach ($appointments as $appt): ?>
                        <tr>
                            <td><strong>Dr. <?= htmlspecialchars($appt->doctorName ?? '—') ?></strong></td>
                            <td class="td-muted"><?= htmlspecialchars($appt->speciality ?? '—') ?></td>
                            <td><?= isset($appt->date) ? date('d/m/Y', strtotime($appt->date)) : '—' ?></td>
                            <td class="td-muted"><?= isset($appt->startTime) ? date('H:i', strtotime($appt->startTime)) : '—' ?><?php if (isset($appt->endTime)): ?> – <?= date('H:i', strtotime($appt->endTime)) ?><?php endif; ?></td>
                            <td>
                                <?php
                                $s = $appt->status ?? 'pending';
                                $cls = ['confirmed'=>'success','cancelled'=>'danger','pending'=>'warning','completed'=>'info'][$s] ?? 'warning';
                                $lbl = ['confirmed'=>'Confirmé','cancelled'=>'Annulé','pending'=>'En attente','completed'=>'Terminé'][$s] ?? ucfirst($s);
                                ?>
                                <span class="status-badge status-badge--<?= $cls ?>"><?= $lbl ?></span>
                            </td>
                            <td>
                                <div class="td-actions">
                                    <?php if ($s === 'pending' || $s === 'confirmed'): ?>
                                        <a href="<?= URLROOT ?>/?url=patient/cancelAppointment/<?= $appt->id ?>" class="td-btn td-btn--danger" onclick="return confirm('Annuler ce rendez-vous ?')">✖ Annuler</a>
                                    <?php elseif ($s === 'completed' && empty($appt->hasReview)): ?>
                                        <a href="<?= URLROOT ?>/?url=patient/review/<?= $appt->id ?>" class="td-btn td-btn--success">⭐ Avis</a>
                                    <?php else: ?>
                                        <span class="td-muted">—</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="td-empty">Aucun rendez-vous trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
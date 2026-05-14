<?php
// app/views/patient/dashboard.php
// $upcomingAppointments = [...], $pastAppointments = [...], $stats = [...]
?>

<div class="dash-layout dash-layout--patient">

   

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Bonjour, <?= htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'Patient')[0]) ?> 👋</h1>
                <p class="dash-date"><?= date('l d F Y') ?></p>
            </div>
            <a href="<?= URLROOT ?>/?url=doctor/list" class="btn-dash-action">🔍 Trouver un médecin</a>
        </header>

        <!-- Stats -->
        <div class="stats-grid stats-grid--3">
            <div class="stat-card stat-card--teal">
                <div class="sc-icon">📅</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['upcomingCount'] ?? 0 ?></div>
                    <div class="sc-label">RDV à venir</div>
                </div>
            </div>
            <div class="stat-card stat-card--green">
                <div class="sc-icon">✅</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['completedCount'] ?? 0 ?></div>
                    <div class="sc-label">RDV effectués</div>
                </div>
            </div>
            <div class="stat-card stat-card--gold">
                <div class="sc-icon">⭐</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['reviewsGiven'] ?? 0 ?></div>
                    <div class="sc-label">Avis donnés</div>
                </div>
            </div>
        </div>

        <!-- Upcoming appointments -->
        <?php if (!empty($upcomingAppointments)): ?>
        <div class="table-card">
            <div class="dtc-header">
                <h3>Prochains rendez-vous</h3>
                <a href="<?= URLROOT ?>/?url=patient/appointments" class="dtc-link">Voir tout →</a>
            </div>
            <div class="appt-cards">
                <?php foreach (array_slice($upcomingAppointments, 0, 3) as $appt): ?>
                <div class="appt-card">
                    <div class="appt-date-block">
                        <span class="appt-day"><?= date('d', strtotime($appt->date ?? 'now')) ?></span>
                        <span class="appt-month"><?= date('M', strtotime($appt->date ?? 'now')) ?></span>
                    </div>
                    <div class="appt-info">
                        <strong>Dr. <?= htmlspecialchars($appt->doctorName ?? '—') ?></strong>
                        <span><?= htmlspecialchars($appt->speciality ?? 'Médecin') ?></span>
                        <span class="appt-time">🕐 <?= isset($appt->startTime) ? date('H:i', strtotime($appt->startTime)) : '—' ?></span>
                    </div>
                    <?php
                    $s = $appt->status ?? 'pending';
                    $cls = ['confirmed'=>'success','cancelled'=>'danger','pending'=>'warning','completed'=>'info'][$s] ?? 'warning';
                    $lbl = ['confirmed'=>'Confirmé','cancelled'=>'Annulé','pending'=>'En attente','completed'=>'Terminé'][$s] ?? ucfirst($s);
                    ?>
                    <div class="appt-actions">
                        <span class="status-badge status-badge--<?= $cls ?>"><?= $lbl ?></span>
                        <?php if ($s === 'pending' || $s === 'confirmed'): ?>
                        <a href="<?= URLROOT ?>/?url=patient/cancelAppointment/<?= $appt->id ?>" class="td-btn td-btn--danger" onclick="return confirm('Annuler ce rendez-vous ?')">Annuler</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="empty-cta-card">
            <div class="empty-icon">📅</div>
            <h3>Aucun rendez-vous à venir</h3>
            <p>Prenez votre prochain rendez-vous en quelques clics.</p>
            <a href="<?= URLROOT ?>/?url=doctor/list" class="btn-primary">Trouver un médecin →</a>
        </div>
        <?php endif; ?>

        <!-- Past appointments (last 5) -->
        <?php if (!empty($pastAppointments)): ?>
        <div class="table-card">
            <div class="dtc-header">
                <h3>Historique des consultations</h3>
            </div>
            <table class="data-table data-table--full">
                <thead>
                    <tr><th>Médecin</th><th>Spécialité</th><th>Date</th><th>Statut</th><th>Avis</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($pastAppointments as $appt): ?>
                    <?php
                        $status = $appt->status ?? 'completed';
                        $statusClass = ['confirmed'=>'success','cancelled'=>'danger','pending'=>'warning','completed'=>'info'][$status] ?? 'info';
                        $statusLabel = ['confirmed'=>'Confirmé','cancelled'=>'Annulé','pending'=>'En attente','completed'=>'Terminé'][$status] ?? ucfirst($status);
                    ?>
                    <tr>
                        <td>Dr. <?= htmlspecialchars($appt->doctorName ?? '—') ?></td>
                        <td class="td-muted"><?= htmlspecialchars($appt->speciality ?? '—') ?></td>
                        <td class="td-muted"><?= isset($appt->date) ? date('d/m/Y', strtotime($appt->date)) : '—' ?></td>
                        <td><span class="status-badge status-badge--<?= $statusClass ?>"><?= $statusLabel ?></span></td>
                        <td>
                            <?php if (!empty($appt->hasReview)): ?>
                                <span class="td-muted">✅ Avis donné</span>
                            <?php elseif ($status === 'completed'): ?>
                                <a href="<?= URLROOT ?>/?url=patient/review/<?= $appt->id ?>" class="td-btn td-btn--success">⭐ Donner avis</a>
                            <?php else: ?>
                                <span class="td-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </main>
</div>
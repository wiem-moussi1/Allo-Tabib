<?php
// app/views/doctor/dashboard.php
// $stats = ['pendingAppointments', 'confirmedToday', 'totalPatients', 'averageRating', 'totalReviews']
// $upcomingAppointments = [...], $doctor = [...]
?>

<div class="dash-layout">
    <aside class="dash-sidebar dash-sidebar--doctor">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=doctor/dashboard" class="nav-item active"><span class="nav-icon">📊</span> Vue d'ensemble</a>
            <div class="nav-section-label">Agenda</div>
            <a href="<?= URLROOT ?>/?url=doctor/manageAvailabilities" class="nav-item"><span class="nav-icon">🗓️</span> Mes disponibilités</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments" class="nav-item"><span class="nav-icon">📅</span> Mes rendez-vous</a>
            <div class="nav-section-label">Patients</div>
            <a href="<?= URLROOT ?>/?url=doctor/reviews" class="nav-item"><span class="nav-icon">⭐</span> Avis patients</a>
            <div class="nav-section-label">Compte</div>
            <a href="<?= URLROOT ?>/?url=doctor/profile" class="nav-item"><span class="nav-icon">👤</span> Mon Profil</a>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar su-avatar--teal">
                <?= strtoupper(substr($_SESSION['user_name'] ?? 'D', 0, 1)) ?>
            </div>
            <div class="su-info">
                <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Docteur') ?></strong>
                <span>Médecin</span>
            </div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout">⏏</a>
        </div>
    </aside>

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Bonjour, Dr. <?= htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'Docteur')[0]) ?> 👋</h1>
                <p class="dash-date"><?= date('l d F Y') ?></p>
            </div>
            <a href="<?= URLROOT ?>/?url=doctor/manageAvailabilities" class="btn-dash-action">+ Ajouter disponibilité</a>
        </header>

        <!-- Stats -->
        <div class="stats-grid stats-grid--4">
            <div class="stat-card stat-card--orange">
                <div class="sc-icon">⏳</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['pendingAppointments'] ?? 0 ?></div>
                    <div class="sc-label">En attente</div>
                </div>
            </div>
            <div class="stat-card stat-card--green">
                <div class="sc-icon">✅</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['confirmedToday'] ?? 0 ?></div>
                    <div class="sc-label">Confirmés aujourd'hui</div>
                </div>
            </div>
            <div class="stat-card stat-card--teal">
                <div class="sc-icon">🧑‍💼</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['totalPatients'] ?? 0 ?></div>
                    <div class="sc-label">Patients total</div>
                </div>
            </div>
            <div class="stat-card stat-card--gold">
                <div class="sc-icon">⭐</div>
                <div class="sc-body">
                    <div class="sc-value"><?= number_format($stats['averageRating'] ?? 0, 1) ?></div>
                    <div class="sc-label">Note moyenne (<?= $stats['totalReviews'] ?? 0 ?> avis)</div>
                </div>
            </div>
        </div>

        <!-- Charts -->
<div class="charts-grid">

    <!-- Line chart: activity last 7 days -->
    <div class="chart-card">
        <div class="chart-card-header">
            <h3>Activité — 7 derniers jours</h3>
        </div>
        <canvas id="lineChart" height="120"></canvas>
    </div>

    <!-- Donut chart: status breakdown -->
    <div class="chart-card chart-card--sm">
        <div class="chart-card-header">
            <h3>Répartition des statuts</h3>
        </div>
        <canvas id="donutChart" height="180"></canvas>
        <div class="donut-legend">
            <span class="dl-dot" style="background:#f59e0b"></span> En attente
            <span class="dl-dot" style="background:#10b981"></span> Confirmé
            <span class="dl-dot" style="background:#14b8a6"></span> Terminé
            <span class="dl-dot" style="background:#f43f5e"></span> Annulé
        </div>
    </div>

</div>

        <!-- Upcoming appointments -->
        <div class="table-card">
            <div class="dtc-header">
                <h3>Prochains rendez-vous</h3>
                <a href="<?= URLROOT ?>/?url=doctor/appointments" class="dtc-link">Voir tout →</a>
            </div>
            <table class="data-table data-table--full">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($upcomingAppointments)): ?>
                        <?php foreach ($upcomingAppointments as $appt): ?>
                        <tr>
                            <td>
                                <div class="td-user">
                                    <div class="td-avatar td-avatar--sm"><?= strtoupper(substr($appt->patientName ?? 'P', 0, 1)) ?></div>
                                    <?= htmlspecialchars($appt->patientName ?? '—') ?>
                                </div>
                            </td>
                            <td class="td-muted"><?= isset($appt->date) ? date('d/m/Y', strtotime($appt->date)) : '—' ?></td>
                            <td class="td-muted"><?= isset($appt->startTime) ? date('H:i', strtotime($appt->startTime)) : '—' ?></td>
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
                                    <?php if ($appt->status === 'pending'): ?>
                                        <a href="<?= URLROOT ?>/?url=doctor/confirmAppointment/<?= $appt->id ?>" class="td-btn td-btn--success">✔ Confirmer</a>
                                        <a href="<?= URLROOT ?>/?url=doctor/cancelAppointment/<?= $appt->id ?>" class="td-btn td-btn--danger" onclick="return confirm('Annuler ce RDV ?')">✖ Annuler</a>
                                    <?php elseif ($appt->status === 'confirmed'): ?>
                                        <a href="<?= URLROOT ?>/?url=doctor/completeAppointment/<?= $appt->id ?>" class="td-btn td-btn--info">✔ Terminer</a>
                                    <?php else: ?>
                                        <span class="td-muted">—</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="td-empty">Aucun rendez-vous à venir.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Charge Chart.js EN PREMIER, seul -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<!-- Puis le code des charts dans un DOMContentLoaded -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const last7Labels = <?= json_encode(array_map(fn($d) => date('d/m', strtotime($d)), array_keys($last7))) ?>;
    const last7Data   = <?= json_encode(array_values($last7)) ?>;
    const statusData  = <?= json_encode(array_values($appointmentsByStatus)) ?>;

    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels: last7Labels,
            datasets: [{
                label: 'Rendez-vous',
                data: last7Data,
                borderColor: '#14b8a6',
                backgroundColor: 'rgba(20,184,166,0.1)',
                borderWidth: 2.5,
                pointBackgroundColor: '#14b8a6',
                pointRadius: 4,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: '#94a3b8' },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: { color: '#94a3b8' },
                    grid: { display: false }
                }
            }
        }
    });

    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: {
            labels: ['En attente', 'Confirmé', 'Terminé', 'Annulé'],
            datasets: [{
                data: statusData,
                backgroundColor: ['#f59e0b', '#10b981', '#14b8a6', '#f43f5e'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.label} : ${ctx.raw} RDV`
                    }
                }
            }
        }
    });

});
</script>
    </main>


    
</div>

<?php
// app/views/doctor/availabilities.php
// $availabilities = [...], $success = '', $error = ''
?>

<div class="dash-layout">
    <aside class="dash-sidebar dash-sidebar--doctor">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=doctor/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
            <div class="nav-section-label">Agenda</div>
            <a href="<?= URLROOT ?>/?url=doctor/manageAvailabilities" class="nav-item active"><span class="nav-icon">🗓️</span> Mes disponibilités</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments" class="nav-item"><span class="nav-icon">📅</span> Mes rendez-vous</a>
            <div class="nav-section-label">Patients</div>
            <a href="<?= URLROOT ?>/?url=doctor/reviews" class="nav-item"><span class="nav-icon">⭐</span> Avis patients</a>
            <div class="nav-section-label">Compte</div>
            <a href="<?= URLROOT ?>/?url=doctor/profile" class="nav-item"><span class="nav-icon">👤</span> Mon Profil</a>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar su-avatar--teal"><?= strtoupper(substr($_SESSION['user_name'] ?? 'D', 0, 1)) ?></div>
            <div class="su-info"><strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Docteur') ?></strong><span>Médecin</span></div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout">⏏</a>
        </div>
    </aside>

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Mes disponibilités</h1>
                <p class="dash-date">Gérez vos créneaux de consultation</p>
            </div>
        </header>

        <?php if (!empty($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <!-- Add availability form -->
        <div class="form-card">
            <h3 class="form-card-title">➕ Ajouter un créneau</h3>
            <form action="<?= URLROOT ?>/?url=doctor/manageAvailabilities" method="POST" class="avail-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Date <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">📅</span>
                            <input type="date" name="date" required min="<?= date('Y-m-d') ?>">
                        </div>
                    <div class="form-group">
                        <label>Heure de début <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🕐</span>
                            <input type="time" name="startTime" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Heure de fin <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🕑</span>
                            <input type="time" name="endTime" required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-submit" style="width:auto;padding:.7rem 2rem;">Ajouter le créneau</button>
            </form>
        </div>

        <!-- List of availabilities -->
        <div class="table-card">
            <div class="dtc-header">
                <h3>Créneaux existants</h3>
                <span class="badge-count"><?= count($availabilities ?? []) ?> créneaux</span>
            </div>
            <table class="data-table data-table--full">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Heure de début</th>
                        <th>Heure de fin</th>
                        <th>Patient</th>
                        <th>Statut RDV</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($availabilities)): ?>
                        <?php foreach ($availabilities as $avail): ?>
                        <tr>
                            <td><strong><?= date('d M Y', strtotime($avail['date'])) ?></strong></td>
                            <td class="td-muted"><?= date('H:i', strtotime($avail['startTime'])) ?></td>
                            <td class="td-muted"><?= date('H:i', strtotime($avail['endTime'])) ?></td>
                            <td><?= !empty($avail['patientName']) ? htmlspecialchars($avail['patientName']) : '<span class="td-muted">—</span>' ?></td>
                            <td>
                                <?php if ($avail['appointment_id']): ?>
                                    <?php 
                                    $statusMap = [
                                        'pending' => ['badge' => 'status-badge--warning', 'label' => 'En attente'],
                                        'PENDING' => ['badge' => 'status-badge--warning', 'label' => 'En attente'],
                                        'confirmed' => ['badge' => 'status-badge--success', 'label' => 'Confirmé'],
                                        'CONFIRMED' => ['badge' => 'status-badge--success', 'label' => 'Confirmé'],
                                        'cancelled' => ['badge' => 'status-badge--danger', 'label' => 'Annulé'],
                                        'CANCELLED' => ['badge' => 'status-badge--danger', 'label' => 'Annulé'],
                                        'completed' => ['badge' => 'status-badge--info', 'label' => 'Terminé'],
                                        'COMPLETED' => ['badge' => 'status-badge--info', 'label' => 'Terminé'],
                                    ];
                                    $status = $avail['status'] ?? 'pending';
                                    $mapEntry = $statusMap[$status] ?? ['badge' => 'status-badge--warning', 'label' => ucfirst(strtolower($status))];
                                    ?>
                                    <span class="status-badge <?= $mapEntry['badge'] ?>"><?= $mapEntry['label'] ?></span>
                                <?php else: ?>
                                    <span class="status-badge status-badge--success">Libre</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($avail['appointment_id'] && strtolower($avail['status'] ?? '') === 'pending'): ?>
                                    <a href="<?= URLROOT ?>/?url=doctor/confirmAppointment/<?= $avail['appointment_id'] ?>" class="td-btn td-btn--success" style="margin-right:.5rem;">✓ Confirmer</a>
                                    <a href="<?= URLROOT ?>/?url=doctor/cancelAppointment/<?= $avail['appointment_id'] ?>" class="td-btn td-btn--danger">✕ Annuler</a>
                                <?php elseif (!$avail['appointment_id']): ?>
                                    <a href="<?= URLROOT ?>/?url=doctor/deleteAvailability/<?= $avail['id'] ?>" class="td-btn td-btn--danger" onclick="return confirm('Supprimer ce créneau ?')">🗑️ Supprimer</a>
                                <?php else: ?>
                                    <span class="td-muted">Aucune action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="td-empty">Aucun créneau ajouté.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
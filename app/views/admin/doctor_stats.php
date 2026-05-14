<?php
// app/views/admin/doctor_stats.php
// $doctor = [...], $statusSummary = [...], $appointmentsByMonth = [...]
?>

<div class="dash-layout">
    <aside class="dash-sidebar">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=admin/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
            <div class="nav-section-label">Gestion</div>
            <a href="<?= URLROOT ?>/?url=admin/users" class="nav-item"><span class="nav-icon">👥</span> Utilisateurs</a>
            <a href="<?= URLROOT ?>/?url=admin/doctors" class="nav-item"><span class="nav-icon">🩺</span> Médecins</a>
            <div class="nav-section-label">Système</div>
            <a href="<?= URLROOT ?>/?url=admin/stats" class="nav-item"><span class="nav-icon">📈</span> Statistiques</a>
            <a href="<?= URLROOT ?>/?url=admin/profile" class="nav-item"><span class="nav-icon">⚙️</span> Mon Profil</a>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar">A</div>
            <div class="su-info"><strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong><span>Administrateur</span></div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout">⏏</a>
        </div>
    </aside>

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Performance du médecin</h1>
                <p class="dash-date"><?= htmlspecialchars($doctor->doctorName ?? 'Médecin') ?> — <?= htmlspecialchars($doctor->speciality ?? '') ?></p>
            </div>
        </header>
        <div style="margin-bottom:1rem;">
                <a href="<?= URLROOT ?>/?url=admin/doctors" class="btn-secondary" style="background:#1a8f7a; color: white;">← Retour aux médecins</a>
            </div>
        <div class="table-card">
            <div class="doctor-stats-summary">
                <div class="summary-card">
                    <span class="summary-title">Rendez-vous total</span>
                    <strong><?= array_sum(array_column($appointmentsByMonth, 'cnt')) ?></strong>
                </div>
                <div class="summary-card summary-card--positive">
                    <span class="summary-title">Patients suivis</span>
                    <strong><?= htmlspecialchars($statusSummary['confirmed'] ?? 0) ?></strong>
                </div>
                <div class="summary-card summary-card--warn">
                    <span class="summary-title">Annulés</span>
                    <strong><?= htmlspecialchars($statusSummary['cancelled'] ?? 0) ?></strong>
                </div>
                <div class="summary-card summary-card--pending">
                    <span class="summary-title">En attente</span>
                    <strong><?= htmlspecialchars($statusSummary['pending'] ?? 0) ?></strong>
                </div>
            </div>

            <div class="dtc-header" style="margin-top:1.5rem;">
                <h3>Évolution des RDV par mois</h3>
                <p class="dtc-description">Vue simplifiée des rendez-vous réalisés et planifiés pour ce médecin.</p>
            </div>
            <div class="chart-card">
                <div class="chart-axis"></div>
                <div class="chart-grid">
                    <?php if (!empty($appointmentsByMonth)): ?>
                        <?php
                        $max = max(array_column($appointmentsByMonth, 'cnt')) ?: 1;
                        foreach ($appointmentsByMonth as $row):
                            $height = round(($row->cnt / $max) * 100);
                        ?>
                        <div class="chart-bar">
                            <div class="chart-bar-fill" style="height: <?= $height ?>%;"></div>
                            <span class="chart-label"><?= htmlspecialchars($row->month) ?></span>
                            <span class="chart-value"><?= $row->cnt ?> RDV</span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aucun rendez-vous enregistré pour ce médecin.</p>
                    <?php endif; ?>
                </div>
            </div>

            
        </div>
    </main>
</div>

<style>
.doctor-stats-summary { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:1rem; }
.summary-card { background:#f8fafc; padding:1.25rem 1rem; border-radius:18px; }
.summary-card--positive { background:#ecfdf5; }
.summary-card--warn { background:#fef3c7; }
.summary-card--pending { background:#e0f2fe; }
.summary-title { display:block; margin-bottom:.65rem; font-size:.9rem; color:#475569; }
.summary-card strong { display:block; font-size:1.9rem; color:#111827; }
.dtc-header { display:flex; flex-direction:column; gap:.4rem; }
.dtc-description { margin:0; color:#64748b; font-size:.95rem; }
.chart-card { background:#ffffff; border-radius:22px; padding:1.25rem; box-shadow:0 18px 45px rgba(15,23,42,.05); margin-top:.75rem; }
.chart-grid { display:flex; gap:1.5rem; align-items:flex-end; padding:1.5rem 0 0; justify-content:center; min-height:260px; }
.chart-bar { width:92px; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; height:220px; min-height:220px; }
.chart-bar-fill { background:#2563eb; width:100%; min-height:22px; border-radius:16px 16px 0 0; transition: height .3s ease; }
.chart-label { margin-top:.75rem; display:block; font-size:.95rem; color:#334155; font-weight:600; }
.chart-value { margin-top:.35rem; display:block; font-size:.9rem; color:#475569; }
</styl>
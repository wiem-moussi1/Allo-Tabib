<?php
// app/views/admin/stats.php
// $byMonth = [...], $doctorPerformance = [...]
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
            <a href="<?= URLROOT ?>/?url=admin/stats" class="nav-item active"><span class="nav-icon">📈</span> Statistiques</a>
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
                <h1 class="dash-title">Statistiques</h1>
                <p class="dash-date">Vue d'ensemble des inscriptions et du rendement des médecins</p>
            </div>
        </header>

        <div class="table-card">
            <div class="dtc-header">
                <h3>Inscriptions par mois</h3>
                <p class="dtc-description">Chartes montrant l'évolution des inscriptions de patients et médecins sur les derniers mois.</p>
            </div>
            <div class="chart-card">
                <div class="chart-axis"></div>
                <div class="chart-grid">
                    <?php if (!empty($byMonth)): ?>
                        <?php
                        $max = max(array_column($byMonth, 'cnt')) ?: 1;
                        foreach ($byMonth as $row):
                            $height = round(($row->cnt / $max) * 100);
                        ?>
                        <div class="chart-bar">
                            <div class="chart-bar-fill" style="height: <?= $height ?>%;"></div>
                            <span class="chart-label"><?= htmlspecialchars($row->month) ?></span>
                            <span class="chart-value"><?= $row->cnt ?> inscrits</span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aucune inscription récente.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="table-card" style="margin-top:1.5rem;">
            <h3>Rendement des médecins</h3>
            <div class="table-responsive">
                <table class="data-table data-table--full">
                    <thead>
                        <tr>
                            <th>Médecin</th>
                            <th>Spécialité</th>
                            <th>Rendez-vous</th>
                            <th>Performance</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($doctorPerformance)): ?>
                            <?php
                            $maxAppts = max(array_column($doctorPerformance, 'appointmentCount')) ?: 1;
                            foreach ($doctorPerformance as $doc):
                                $width = round(($doc->appointmentCount / $maxAppts) * 100);
                            ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($doc->doctorName ?? '—') ?></strong></td>
                            <td class="td-muted"><?= htmlspecialchars($doc->speciality ?? '—') ?></td>
                            <td><?= $doc->appointmentCount ?? 0 ?></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?= $width ?>%;"></div>
                                </div>
                            </td>
                            <td><a href="<?= URLROOT ?>/?url=admin/doctorStats/<?= $doc->id ?>" class="td-btn td-btn--info">Voir stats</a></td>
                        </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="td-empty">Aucun médecin trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<style>
.dtc-header { display:flex; flex-direction:column; gap:.5rem; margin-bottom:1rem; }
.dtc-description { margin:0; color:#64748b; font-size:.95rem; }
.chart-card { background:#ffffff; border-radius:22px; padding:1.25rem; box-shadow:0 18px 45px rgba(15,23,42,.06); }
.chart-grid { display:flex; gap:1.5rem; align-items:flex-end; padding:1.5rem 0 0; justify-content:center; min-height:260px; }
.chart-bar { text-align:center; width:92px; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; height:220px; min-height:220px; }
.chart-bar-fill { background:#16a34a; width:100%; min-height:22px; border-radius:16px 16px 0 0; transition: height .3s ease; }
.chart-label { margin-top:.75rem; display:block; font-size:.95rem; color:#334155; font-weight:600; }
.chart-value { margin-top:.35rem; display:block; font-size:.9rem; color:#475569; }
.progress-bar { background:#e5e7eb; border-radius:999px; height:14px; overflow:hidden; }
.progress-fill { background:#0ea5e9; height:100%; }
</style>
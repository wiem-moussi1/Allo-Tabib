<?php
// app/views/admin/dashboard.php
// Données passées par AdminController::dashboard()
// $stats = ['totalUsers', 'totalDoctors', 'totalPatients', 'totalAppointments', 'pendingAppointments', 'todayAppointments']
// $recentUsers = [...], $recentAppointments = [...]
?>

<div class="dash-layout">

    <!-- Sidebar -->
    <aside class="dash-sidebar">
        <div class="sidebar-logo">
            <span class="brand-icon">✚</span> Allo<span>Tabib</span>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=admin/dashboard" class="nav-item active">
                <span class="nav-icon">📊</span> Vue d'ensemble
            </a>
            <div class="nav-section-label">Gestion</div>
            <a href="<?= URLROOT ?>/?url=admin/users" class="nav-item">
                <span class="nav-icon">👥</span> Utilisateurs
            </a>
            <a href="<?= URLROOT ?>/?url=admin/doctors" class="nav-item">
                <span class="nav-icon">🩺</span> Médecins
            </a>
            <div class="nav-section-label">Système</div>
            <a href="<?= URLROOT ?>/?url=admin/stats" class="nav-item">
                <span class="nav-icon">📈</span> Statistiques
            </a>
            <a href="<?= URLROOT ?>/?url=admin/profile" class="nav-item">
                <span class="nav-icon">⚙️</span> Mon Profil
            </a>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar">A</div>
            <div class="su-info">
                <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong>
                <span>Administrateur</span>
            </div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout" title="Déconnexion">⏏</a>
        </div>
    </aside>

    <!-- Main content -->
    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Tableau de bord Admin</h1>
                <p class="dash-date"><?= date('l d F Y') ?></p>
            </div>
            <div class="dash-header-actions">
                <a href="<?= URLROOT ?>/?url=admin/users/create" class="btn-dash-action">+ Ajouter utilisateur</a>
            </div>
        </header>

        <!-- Stats cards -->
        <div class="stats-grid">
            <div class="stat-card stat-card--blue">
                <div class="sc-icon">👥</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['totalUsers'] ?? 0 ?></div>
                    <div class="sc-label">Utilisateurs totaux</div>
                </div>
                <div class="sc-trend sc-trend--up">+12%</div>
            </div>
            <div class="stat-card stat-card--teal">
                <div class="sc-icon">🩺</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['totalDoctors'] ?? 0 ?></div>
                    <div class="sc-label">Médecins</div>
                </div>
                <div class="sc-trend sc-trend--up">+5%</div>
            </div>
            <div class="stat-card stat-card--gold">
                <div class="sc-icon">🧑‍💼</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['totalPatients'] ?? 0 ?></div>
                    <div class="sc-label">Patients</div>
                </div>
                <div class="sc-trend sc-trend--up">+18%</div>
            </div>
            <div class="stat-card stat-card--green">
                <div class="sc-icon">📅</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['totalAppointments'] ?? 0 ?></div>
                    <div class="sc-label">RDV au total</div>
                </div>
                <div class="sc-trend sc-trend--up">+8%</div>
            </div>
            <div class="stat-card stat-card--orange">
                <div class="sc-icon">✨</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['newUsersToday'] ?? 0 ?></div>
                    <div class="sc-label">Nouvelles inscriptions aujourd'hui</div>
                </div>
            </div>
            <div class="stat-card stat-card--navy">
                <div class="sc-icon">📈</div>
                <div class="sc-body">
                    <div class="sc-value"><?= $stats['newUsersThisMonth'] ?? 0 ?></div>
                    <div class="sc-label">Nouvelles inscriptions ce mois</div>
                </div>
            </div>
        </div>

        <!-- Tables row -->
        <div class="dash-tables-row">

            <!-- Recent users -->
            <div class="dash-table-card">
                <div class="dtc-header">
                    <h3>Derniers utilisateurs</h3>
                    <a href="<?= URLROOT ?>/?url=admin/users" class="dtc-link">Voir tout →</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentUsers)): ?>
                            <?php foreach ($recentUsers as $user): ?>
                            <tr>
                                <td>
                                    <div class="td-user">
                                        <div class="td-avatar"><?= strtoupper(substr($user->firstName ?? 'U', 0, 1)) ?></div>
                                        <?= htmlspecialchars(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?>
                                    </div>
                                </td>
                                <td class="td-muted"><?= htmlspecialchars($user->email ?? '') ?></td>
                                <td><span class="role-badge role-badge--<?= strtolower($user->role ?? 'patient') ?>"><?= htmlspecialchars($user->role ?? 'Patient') ?></span></td>
                                <td><span class="status-badge status-badge--active">Actif</span></td>
                                <td>
                                    <div class="td-actions">
                                        <a href="<?= URLROOT ?>/?url=admin/users/edit/<?= $user->id ?>" class="td-btn">✏️</a>
                                        <a href="<?= URLROOT ?>/?url=admin/users/delete/<?= $user->id ?>" class="td-btn td-btn--danger" onclick="return confirm('Supprimer cet utilisateur ?')">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="td-empty">Aucun utilisateur trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Users / doctors / patients chart -->
            <div class="dash-table-card">
                <div class="dtc-header">
                    <h3>Répartition des comptes</h3>
                    <a href="<?= URLROOT ?>/?url=admin/users" class="dtc-link">Voir tous les utilisateurs →</a>
                </div>
                <div class="chart-card">
                    <div class="chart-axis"></div>
                    <div class="chart-grid">
                        <?php
                            $counts = [
                                ['label' => 'Utilisateurs', 'value' => $stats['totalUsers'] ?? 0, 'color' => '#2563eb'],
                                ['label' => 'Médecins', 'value' => $stats['totalDoctors'] ?? 0, 'color' => '#0ea5e9'],
                                ['label' => 'Patients', 'value' => $stats['totalPatients'] ?? 0, 'color' => '#14b8a6'],
                            ];
                            $maxValue = max(array_column($counts, 'value')) ?: 1;
                        ?>
                        <?php foreach ($counts as $item): ?>
                            <div class="chart-bar">
                                <div class="chart-bar-fill" style="height: <?= round(($item['value'] / $maxValue) * 100) ?>%; background: <?= $item['color'] ?>;"></div>
                                <span class="chart-label"><?= htmlspecialchars($item['label']) ?></span>
                                <span class="chart-value"><?= $item['value'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<style>
.chart-card { background:#ffffff; border-radius:22px; padding:1.25rem; box-shadow:0 18px 45px rgba(15,23,42,.06); position:relative; }
.chart-grid { display:flex; gap:1.5rem; align-items:flex-end; padding:1.5rem 0 0; justify-content:center; min-height:260px; }
.chart-bar { width:92px; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; height:220px; min-height:220px; }
.chart-bar-fill { width:100%; min-height:26px; border-radius:20px 20px 0 0; transition: height .35s ease; box-shadow: inset 0 -14px 0 rgba(255,255,255,.2); }
.chart-label { display:block; margin-top:.9rem; font-size:.95rem; color:#374151; font-weight:600; }
.chart-value { display:block; margin-top:.35rem; font-size:.9rem; color:#6b7280; }
.chart-axis { position:absolute; left:1.25rem; right:1.25rem; bottom:86px; height:1px; background:#e2e8f0; }
</style>
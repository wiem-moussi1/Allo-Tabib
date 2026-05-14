<?php
// app/views/shared/profile.php
$role = $_SESSION['role'] ?? 'Patient';
$dashUrl = strtolower($role) . '/dashboard';
?>

<div class="dash-layout <?= $role === 'Patient' ? 'dash-layout--patient' : '' ?>">

    <?php if ($role === 'Patient'): ?>
    

    <?php else: ?>
    <!-- Sidebar pour Admin et Doctor -->
    <aside class="dash-sidebar dash-sidebar--<?= strtolower($role) ?>">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <?php if ($role === 'Admin'): ?>
                <div class="nav-section-label">Tableau de bord</div>
                <a href="<?= URLROOT ?>/?url=admin/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
                <div class="nav-section-label">Gestion</div>
                <a href="<?= URLROOT ?>/?url=admin/users" class="nav-item"><span class="nav-icon">👥</span> Utilisateurs</a>
                <a href="<?= URLROOT ?>/?url=admin/doctors" class="nav-item"><span class="nav-icon">🩺</span> Médecins</a>
                <a href="<?= URLROOT ?>/?url=admin/appointments" class="nav-item"><span class="nav-icon">📅</span> Rendez-vous</a>
                <div class="nav-section-label">Système</div>
                <a href="<?= URLROOT ?>/?url=admin/stats" class="nav-item"><span class="nav-icon">📈</span> Statistiques</a>
                <a href="<?= URLROOT ?>/?url=admin/profile" class="nav-item active"><span class="nav-icon">⚙️</span> Mon Profil</a>
            <?php elseif ($role === 'Doctor'): ?>
                <div class="nav-section-label">Tableau de bord</div>
                <a href="<?= URLROOT ?>/?url=doctor/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
                <div class="nav-section-label">Agenda</div>
                <a href="<?= URLROOT ?>/?url=doctor/manageAvailabilities" class="nav-item"><span class="nav-icon">🗓️</span> Mes disponibilités</a>
                <a href="<?= URLROOT ?>/?url=doctor/appointments" class="nav-item"><span class="nav-icon">📅</span> Mes rendez-vous</a>
                <div class="nav-section-label">Patients</div>
                <a href="<?= URLROOT ?>/?url=doctor/reviews" class="nav-item"><span class="nav-icon">⭐</span> Avis patients</a>
                <div class="nav-section-label">Compte</div>
                <a href="<?= URLROOT ?>/?url=doctor/profile" class="nav-item active"><span class="nav-icon">👤</span> Mon Profil</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar su-avatar--teal"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></div>
            <div class="su-info">
                <strong><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></strong>
                <span><?= $role ?></span>
            </div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout">⏏</a>
        </div>
    </aside>
    <?php endif; ?>

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Mon Profil</h1>
                <p class="dash-date">Gérez vos informations personnelles</p>
            </div>
        </header>

        <?php if (!empty($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="profile-layout">
            <div class="profile-avatar-card">
                <div class="profile-avatar-big"><?= strtoupper(substr($user->firstName ?? 'U', 0, 1)) ?></div>
                <h3><?= htmlspecialchars(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?></h3>
                <span class="role-badge role-badge--<?= strtolower($role) ?>"><?= $role ?></span>
                <p class="td-muted" style="margin-top:.8rem;"><?= htmlspecialchars($user->email ?? '') ?></p>
            </div>

            <div class="form-card form-card--profile">
                <h3 class="form-card-title">Modifier mes informations</h3>
                <form action="<?= URLROOT ?>/?url=<?= strtolower($role) ?>/profile/update" method="POST" class="auth-form">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Prénom</label>
                            <div class="input-wrapper">
                                <span class="input-icon">👤</span>
                                <input type="text" name="firstName" value="<?= htmlspecialchars($user->firstName ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nom</label>
                            <div class="input-wrapper">
                                <span class="input-icon">👤</span>
                                <input type="text" name="lastName" value="<?= htmlspecialchars($user->lastName ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-wrapper">
                            <span class="input-icon">✉</span>
                            <input type="email" name="email" value="<?= htmlspecialchars($user->email ?? '') ?>" required>
                        </div>
                    </div>

                    <?php if ($role === 'Patient'): ?>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Téléphone</label>
                                <div class="input-wrapper">
                                    <span class="input-icon">📱</span>
                                    <input type="text" name="phone" value="<?= htmlspecialchars($profile->phone ?? '') ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Date de naissance</label>
                                <div class="input-wrapper">
                                    <span class="input-icon">🎂</span>
                                    <input type="date" name="dateOfBirth" value="<?= htmlspecialchars($profile->dateOfBirth ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    <?php elseif ($role === 'Doctor'): ?>
                        <div class="form-group">
                            <label>Spécialité</label>
                            <div class="input-wrapper">
                                <span class="input-icon">🏥</span>
                                <input type="text" name="speciality" value="<?= htmlspecialchars($profile->speciality ?? '') ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Téléphone</label>
                                <div class="input-wrapper">
                                    <span class="input-icon">📱</span>
                                    <input type="text" name="phone" value="<?= htmlspecialchars($profile->phone ?? '') ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Adresse cabinet</label>
                                <div class="input-wrapper">
                                    <span class="input-icon">📍</span>
                                    <input type="text" name="address" value="<?= htmlspecialchars($profile->address ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <hr style="border:none;border-top:1px solid #e8e6e0;margin:.5rem 0;">
                    <h4 style="font-size:.95rem;margin-bottom:.5rem;">Changer le mot de passe</h4>

                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="new_password" id="new_password" placeholder="Laisser vide pour ne pas changer">
                            <button type="button" class="toggle-pw" onclick="togglePassword('new_password')">👁</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirmer mot de passe</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="confirm_password" placeholder="Répétez">
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Enregistrer les modifications</button>
                </form>
            </div>
        </div>
    </main>
</div>
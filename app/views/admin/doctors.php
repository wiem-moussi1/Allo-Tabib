<?php
// app/views/admin/doctors.php
// $doctors = [...]
?>

<div class="dash-layout">
    <aside class="dash-sidebar">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=admin/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
            <div class="nav-section-label">Gestion</div>
            <a href="<?= URLROOT ?>/?url=admin/users" class="nav-item"><span class="nav-icon">👥</span> Utilisateurs</a>
            <a href="<?= URLROOT ?>/?url=admin/doctors" class="nav-item active"><span class="nav-icon">🩺</span> Médecins</a>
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
                <h1 class="dash-title">Gestion des médecins</h1>
                <p class="dash-date"><?= count($doctors ?? []) ?> médecins enregistrés</p>
            </div>
        </header>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="doctors-admin-grid">
            <?php if (!empty($doctors)): ?>
                <?php foreach ($doctors as $doc): ?>
                <div class="doctor-admin-card">
                    <div class="dac-header">
                        <div class="dac-avatar"><?= strtoupper(substr($doc['firstName'] ?? 'D', 0, 1)) ?></div>
                        <div class="dac-info">
                            <h3>Dr. <?= htmlspecialchars(($doc['firstName'] ?? '') . ' ' . ($doc['lastName'] ?? '')) ?></h3>
                            <span class="spec-tag"><?= htmlspecialchars($doc['speciality'] ?? 'Généraliste') ?></span>
                        </div>
                    </div>
                    <div class="dac-stats">
                        <div class="dac-stat">
                            <strong><?= $doc['reviewCount'] ?? 0 ?></strong>
                            <span>Avis</span>
                        </div>
                        <div class="dac-stat">
                            <strong><?= number_format($doc['averageRating'] ?? 0, 1) ?>⭐</strong>
                            <span>Note</span>
                        </div>
                    </div>
                    <div class="dac-address">📍 <?= htmlspecialchars($doc['address'] ?? 'Adresse non renseignée') ?></div>
                    <div class="dac-email">✉ <?= htmlspecialchars($doc['email'] ?? '') ?></div>
                    <div class="dac-actions">
                        <a href="<?= URLROOT ?>/?url=admin/doctorStats/<?= $doc['id'] ?>" class="btn-dac btn-dac--info">Statistiques</a>
                        <a href="<?= URLROOT ?>/?url=admin/doctors/edit/<?= $doc['id'] ?>" class="btn-dac btn-dac--edit">Modifier</a>
                        <a href="<?= URLROOT ?>/?url=admin/doctors/delete/<?= $doc['id'] ?>" class="btn-dac btn-dac--danger">Supprimer</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">🩺</div>
                    <p>Aucun médecin enregistré.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="modal-overlay <?= in_array($modalMode, ['edit', 'delete']) ? 'modal-open' : '' ?>" id="modalOverlay">
            <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
                <button type="button" class="modal-close" onclick="closeModal()">×</button>

                <div id="editModal" style="display: <?= $modalMode === 'edit' ? 'block' : 'none' ?>;">
                    <h2 id="modalTitle">Modifier le médecin</h2>
                    <p class="modal-subtitle">Mettez à jour les informations de ce médecin.</p>

                    <form method="POST" action="<?= URLROOT ?>/?url=admin/doctors/save" class="modal-form">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($modalData->id ?? '') ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">Prénom <span class="req">*</span></label>
                                <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($modalData->firstName ?? '') ?>" placeholder="Entrez le prénom" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Nom <span class="req">*</span></label>
                                <input type="text" id="lastName" name="lastName" value="<?= htmlspecialchars($modalData->lastName ?? '') ?>" placeholder="Entrez le nom" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">E-mail <span class="req">*</span></label>
                                <input type="email" id="email" name="email" value="<?= htmlspecialchars($modalData->email ?? '') ?>" placeholder="prenom.nom@example.com" required>
                            </div>
                            <div class="form-group">
                                <label for="speciality">Spécialité <span class="req">*</span></label>
                                <div class="input-wrapper">
                                    <span class="input-icon">🏥</span>
                                    <select id="speciality" name="speciality" required>
                                        <option value="">Sélectionnez une spécialité</option>
                                        <option value="Cardiologue" <?= (isset($modalData->speciality) && $modalData->speciality === 'Cardiologue') ? 'selected' : '' ?>>Cardiologue</option>
                                        <option value="Dermatologue" <?= (isset($modalData->speciality) && $modalData->speciality === 'Dermatologue') ? 'selected' : '' ?>>Dermatologue</option>
                                        <option value="Neurologue" <?= (isset($modalData->speciality) && $modalData->speciality === 'Neurologue') ? 'selected' : '' ?>>Neurologue</option>
                                        <option value="Généraliste" <?= (isset($modalData->speciality) && $modalData->speciality === 'Généraliste') ? 'selected' : '' ?>>Généraliste</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Téléphone</label>
                                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($modalData->phone ?? '') ?>" placeholder="06 12 34 56 78">
                            </div>
                            <div class="form-group">
                                <label for="address">Adresse cabinet</label>
                                <input type="text" id="address" name="address" value="<?= htmlspecialchars($modalData->address ?? '') ?>" placeholder="Adresse du cabinet">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password">Mot de passe</label>
                                <input type="password" id="password" name="password" placeholder="Laissez vide pour conserver" autocomplete="new-password">
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirmer le mot de passe</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Retapez le mot de passe" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="modal-actions">
                            <button type="submit" class="btn-submit">Sauvegarder</button>
                            <button type="button" class="btn-secondary" onclick="closeModal()">Annuler</button>
                        </div>
                    </form>
                </div>

                <div id="deleteModal" style="display: <?= $modalMode === 'delete' ? 'block' : 'none' ?>;">
                    <h2 id="modalTitle">Confirmer la suppression</h2>
                    <?php if ($modalDeleteDoctor): ?>
                        <p>Voulez-vous vraiment supprimer <strong>Dr. <?= htmlspecialchars($modalDeleteDoctor->firstName . ' ' . $modalDeleteDoctor->lastName) ?></strong> ?</p>
                        <form method="POST" action="<?= URLROOT ?>/?url=admin/doctors/delete/<?= htmlspecialchars($modalDeleteDoctor->id) ?>">
                            <div class="modal-actions">
                                <button type="submit" class="btn-danger">Supprimer</button>
                                <button type="button" class="btn-secondary" onclick="closeModal()">Annuler</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
.modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,.45); display: none; align-items: center; justify-content: center; padding: 1.5rem; z-index: 1200; }
.modal-open { display: flex; }
.modal-card { background: #fff; width: min(760px, 100%); border-radius: 24px; padding: 1.75rem; position: relative; box-shadow: 0 30px 65px rgba(15,23,42,.15); }
.modal-close { position: absolute; top: 1rem; right: 1rem; border: none; background: transparent; font-size: 1.5rem; cursor: pointer; }
.modal-subtitle { margin: .45rem 0 1.5rem; color: #64748b; }
.modal-form .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
.modal-form .form-group { display: flex; flex-direction: column; gap: .4rem; }
.modal-form label { font-weight: 600; color: #334155; }
.modal-form input { height: 44px; border: 1px solid #cbd5e1; border-radius: 14px; padding: 0 .9rem; font-size: .95rem; }
.modal-actions { display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem; }
.btn-submit, .btn-secondary, .btn-danger { border: none; border-radius: 14px; padding: .95rem 1.4rem; font-weight: 700; cursor: pointer; }
.btn-submit { background: #1a8f7a; color: #fff; }
.btn-secondary { background: #f8fafc; color: #334155; }
.btn-danger { background: #ef4444; color: #fff; }
@media (max-width: 760px) { .modal-form .form-row { grid-template-columns: 1fr; } }
</style>

<script>
function closeModal() {
    document.getElementById('modalOverlay').classList.remove('modal-open');
}
</script>
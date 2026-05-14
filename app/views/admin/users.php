<?php
// app/views/admin/users.php
// $users = [...], $search = '', $roleFilter = ''
?>

<div class="dash-layout">
    <aside class="dash-sidebar">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=admin/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
            <div class="nav-section-label">Gestion</div>
            <a href="<?= URLROOT ?>/?url=admin/users" class="nav-item active"><span class="nav-icon">👥</span> Utilisateurs</a>
            <a href="<?= URLROOT ?>/?url=admin/doctors" class="nav-item"><span class="nav-icon">🩺</span> Médecins</a>
            <div class="nav-section-label">Système</div>
            <a href="<?= URLROOT ?>/?url=admin/stats" class="nav-item"><span class="nav-icon">📈</span> Statistiques</a>
            <a href="<?= URLROOT ?>/?url=admin/profile" class="nav-item"><span class="nav-icon">⚙️</span> Mon Profil</a>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar">A</div>
            <div class="su-info"><strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong><span>Administrateur</span></div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout" title="Déconnexion">⏏</a>
        </div>
    </aside>

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Gestion des utilisateurs</h1>
                <p class="dash-date"><?= count($users ?? []) ?> utilisateurs au total</p>
            </div>
            <a href="<?= URLROOT ?>/?url=admin/users/create" class="btn-dash-action">+ Nouvel utilisateur</a>
        </header>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="filter-bar">
            <form method="GET" action="" class="filter-form">
                <input type="hidden" name="url" value="admin/users">
                <div class="search-box-sm">
                    <span>🔍</span>
                    <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
                <select name="role" class="filter-select">
                    <option value="">Tous les rôles</option>
                    <option value="Patient" <?= ($roleFilter ?? '') === 'Patient' ? 'selected' : '' ?>>Patient</option>
                    <option value="Doctor" <?= ($roleFilter ?? '') === 'Doctor' ? 'selected' : '' ?>>Médecin</option>
                </select>
                <button type="submit" class="btn-filter">Filtrer</button>
                <a href="<?= URLROOT ?>/?url=admin/users" class="btn-reset">Réinitialiser</a>
            </form>
        </div>

        <!-- Table -->
        <div class="table-card">
            <table class="data-table data-table--full">
                <thead>
                    <tr>
                        
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <div class="td-user">
                                    <div class="td-avatar"><?= strtoupper(substr($user->firstName ?? 'U', 0, 1)) ?></div>
                                    <div>
                                        <div><?= htmlspecialchars(($user->firstName ?? '') . ' ' . ($user->lastName ?? '')) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="td-muted"><?= htmlspecialchars($user->email ?? '') ?></td>
                            <td><span class="role-badge role-badge--<?= strtolower($user->role ?? 'patient') ?>"><?= htmlspecialchars($user->role ?? 'Patient') ?></span></td>
                            <td class="td-muted"><?= isset($user->created_at) ? date('d/m/Y', strtotime($user->created_at)) : '—' ?></td>
                            <td>
                                <div class="td-actions">
                                    <a href="<?= URLROOT ?>/?url=admin/users/edit/<?= $user->id ?>" class="td-btn td-btn--edit">✏️ Modifier</a>
                                    <a href="<?= URLROOT ?>/?url=admin/users/delete/<?= $user->id ?>" class="td-btn td-btn--danger">🗑️ Supprimer</a>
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

        <div class="modal-overlay <?= in_array($modalMode, ['create', 'edit', 'delete']) ? 'modal-open' : '' ?>" id="modalOverlay">
            <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
                <button type="button" class="modal-close" onclick="closeModal()">×</button>

                <div id="userFormContainer" style="display: <?= in_array($modalMode, ['create', 'edit']) ? 'block' : 'none' ?>;">
                    <h2 id="modalTitle"><?= $modalMode === 'edit' ? 'Modifier l\'utilisateur' : 'Ajouter un utilisateur' ?></h2>
                    <p class="modal-subtitle">Créez ou modifiez un compte patient ou médecin.</p>
                    <form method="POST" action="<?= URLROOT ?>/?url=admin/users/save" class="modal-form" id="userModalForm">
                        <input type="hidden" name="form_action" value="save">
                        <input type="hidden" name="id" id="modalUserId" value="<?= htmlspecialchars($modalData->id ?? '') ?>">

                        <div class="role-selector">
    <button type="button" 
        class="role-btn <?= ($modalData->role ?? 'Patient') === 'Patient' ? 'active' : '' ?>" 
        data-role="Patient" 
        onclick="<?= $modalMode === 'edit' ? 'void(0)' : 'selectRole(this, \'Patient\')' ?>"
        <?= $modalMode === 'edit' ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : '' ?>>
        🧑‍💼 Patient
    </button>
    <button type="button" 
        class="role-btn <?= ($modalData->role ?? '') === 'Doctor' ? 'active' : '' ?>" 
        data-role="Doctor" 
        onclick="<?= $modalMode === 'edit' ? 'void(0)' : 'selectRole(this, \'Doctor\')' ?>"
        <?= $modalMode === 'edit' ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : '' ?>>
        👨‍⚕️ Médecin
    </button>
</div>
                        <input type="hidden" name="role" id="roleInput" value="<?= htmlspecialchars($modalData->role ?? 'Patient') ?>">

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
                                <label for="password"><?= $modalMode === 'edit' ? 'Mot de passe (laisser vide pour conserver)' : 'Mot de passe' ?> <?= $modalMode === 'create' ? '<span class="req">*</span>' : '' ?></label>
                                <input type="password" id="password" name="password" <?= $modalMode === 'create' ? 'required' : '' ?> placeholder="Entrez un mot de passe" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="confirm_password">Confirmer le mot de passe <?= $modalMode === 'create' ? '<span class="req">*</span>' : '' ?></label>
                                <input type="password" id="confirm_password" name="confirm_password" <?= $modalMode === 'create' ? 'required' : '' ?> placeholder="Retapez le mot de passe" autocomplete="new-password">
                            </div>
                        </div>

                        <div id="patientFields" class="role-fields <?= ($modalData->role ?? 'Patient') === 'Patient' ? '' : 'hidden' ?>">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">Téléphone</label>
                                    <input type="text" id="phone" name="patient_phone" value="<?= htmlspecialchars($modalData->role === 'Patient' ? $modalData->phone : '') ?>" placeholder="06 12 34 56 78">
                                </div>
                                <div class="form-group">
                                    <label for="dateOfBirth">Date de naissance</label>
                                    <input type="date" id="dateOfBirth" name="dateOfBirth" value="<?= htmlspecialchars($modalData->dateOfBirth ?? '') ?>" placeholder="JJ/MM/AAAA">
                                </div>
                            </div>
                        </div>

                        <div id="doctorFields" class="role-fields <?= ($modalData->role ?? '') === 'Doctor' ? '' : 'hidden' ?>">
                            <div class="form-group">
                                <label for="speciality">Spécialité <span class="req">*</span></label>
                                <div class="input-wrapper">
                                    <span class="input-icon">🏥</span>
                                    <select id="speciality" name="speciality">
                                        <option value="">Sélectionnez une spécialité</option>
                                        <option value="Cardiologue" <?= (isset($modalData->speciality) && $modalData->speciality === 'Cardiologue') ? 'selected' : '' ?>>Cardiologue</option>
                                        <option value="Dermatologue" <?= (isset($modalData->speciality) && $modalData->speciality === 'Dermatologue') ? 'selected' : '' ?>>Dermatologue</option>
                                        <option value="Neurologue" <?= (isset($modalData->speciality) && $modalData->speciality === 'Neurologue') ? 'selected' : '' ?>>Neurologue</option>
                                        <option value="Généraliste" <?= (isset($modalData->speciality) && $modalData->speciality === 'Généraliste') ? 'selected' : '' ?>>Généraliste</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="docPhone">Téléphone</label>
                                    <input type="text" id="docPhone" name="doctor_phone" value="<?= htmlspecialchars($modalData->role === 'Doctor' ? $modalData->phone : '') ?>" placeholder="06 12 34 56 78">
                                </div>
                                <div class="form-group">
                                    <label for="address">Adresse cabinet</label>
                                    <input type="text" id="address" name="address" value="<?= htmlspecialchars($modalData->address ?? '') ?>" placeholder="Adresse du cabinet">
                                </div>
                            </div>
                        </div>

                        <div class="modal-actions">
                            <button type="submit" class="btn-submit"><?= $modalMode === 'edit' ? 'Sauvegarder' : 'Créer l\'utilisateur' ?></button>
                            <button type="button" class="btn-secondary" onclick="closeModal()">Annuler</button>
                        </div>
                    </form>
                </div>

                <div id="deleteFormContainer" style="display: <?= $modalMode === 'delete' ? 'block' : 'none' ?>;">
                    <h2 id="modalTitle">Confirmer la suppression</h2>
                    <?php if ($modalDeleteUser): ?>
                        <p>Voulez-vous vraiment supprimer <strong><?= htmlspecialchars($modalDeleteUser->firstName . ' ' . $modalDeleteUser->lastName) ?></strong> ?</p>
                        <form method="POST" action="<?= URLROOT ?>/?url=admin/users/delete/<?= htmlspecialchars($modalDeleteUser->id) ?>">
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
    .role-btn:disabled { pointer-events: none; }
.role-btn.active:disabled { opacity: 1 !important; background: #1a8f7a; color: #fff; }
.role-btn:not(.active):disabled { opacity: 0.4 !important; }
.modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,.45); display: none; align-items: center; justify-content: center; padding: 1.5rem; z-index: 1000; }
.modal-open { display: flex; }
.modal-card { background: #fff; width: min(760px, 100%); max-height: calc(100vh - 3rem); overflow: auto; border-radius: 24px; padding: 1.75rem; position: relative; box-shadow: 0 30px 65px rgba(15,23,42,.15); }
.modal-close { position: absolute; top: 1rem; right: 1rem; border: none; background: transparent; font-size: 1.5rem; cursor: pointer; }
.modal-subtitle { margin: .45rem 0 1.5rem; color: #64748b; }
.role-selector { display: flex; gap: .75rem; margin-bottom: 1.5rem; }
.role-btn { flex: 1; border: 1px solid #cbd5e1; background: #f8fafc; padding: .9rem 1rem; border-radius: 14px; cursor: pointer; color: #475569; }
.role-btn.active { background: #1a8f7a; color: #fff; border-color: #0ea5e9; }
.modal-form .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
.modal-form .form-group { display: flex; flex-direction: column; gap: .4rem; }
.modal-form label { font-weight: 600; color: #334155; }
.modal-form input, .modal-form select { height: 44px; border: 1px solid #cbd5e1; border-radius: 14px; padding: 0 .9rem; font-size: .95rem; }
.modal-form .role-fields { margin-top: 1rem; }
.hidden { display: none !important; }
.modal-actions { display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem; }
.btn-submit, .btn-secondary, .btn-danger { border: none; border-radius: 14px; padding: .95rem 1.4rem; font-weight: 700; cursor: pointer; }
.btn-submit{ background: #1a8f7a; color: #fff; }
.btn-danger { background: #e31717; color: #fff; }
.btn-secondary { background: #f8fafc; color: #334155; }
.hidden { display: none !important; }
@media (max-width: 760px) { .modal-form .form-row { grid-template-columns: 1fr; } }
</style>

<script>
function initUserRoleFields() {
    const roleInput = document.getElementById('roleInput');
    if (!roleInput) return;
    const role   = roleInput.value || 'Patient';
    const button = document.querySelector(`.role-btn[data-role="${role}"]`);
    if (button) selectRole(button, role);
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('modal-open');
}

document.addEventListener('DOMContentLoaded', initUserRoleFields);
</script>
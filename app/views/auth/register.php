<?php $pageTitle = 'Inscription — Allo-Tabib'; ?>

<div class="auth-wrapper">
    <div class="auth-left auth-left--register">
        <div class="auth-left-content">
            <div class="auth-brand-large">✚ AlloTabib</div>
            <h2>Rejoignez la communauté.</h2>
            <p>Créez votre compte en tant que patient ou médecin et commencez dès aujourd'hui.</p>
            <ul class="auth-features">
                <li>🏥 Accès à 120+ médecins</li>
                <li>📲 Réservation en 3 clics</li>
                <li>🔐 Données sécurisées</li>
            </ul>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-card auth-card--wide">
            <h1 class="auth-title">Créer un compte</h1>
            <p class="auth-subtitle">Tous les champs marqués <span class="req">*</span> sont obligatoires.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <!-- Role selector -->
            <div class="role-selector">
                <button type="button" class="role-btn active" data-role="Patient" onclick="selectRole(this, 'Patient')">
                    🧑‍💼 <span>Patient</span>
                </button>
                <button type="button" class="role-btn" data-role="Doctor" onclick="selectRole(this, 'Doctor')">
                    👨‍⚕️ <span>Médecin</span>
                </button>
            </div>

            <form action="<?= URLROOT ?>/?url=auth/register" method="POST" class="auth-form" id="registerForm">
                <input type="hidden" name="role" id="roleInput" value="Patient">

                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">Prénom <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" id="firstName" name="firstName" placeholder="Votre prénom" required
                                   value="<?= htmlspecialchars($_POST['firstName'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Nom <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" id="lastName" name="lastName" placeholder="Votre nom" required
                                   value="<?= htmlspecialchars($_POST['lastName'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reg-email">Adresse e-mail <span class="req">*</span></label>
                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>
                        <input type="email" id="reg-email" name="email" placeholder="exemple@mail.com" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="reg-password">Mot de passe <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="reg-password" name="password" placeholder="Min. 8 caractères" required>
                            <button type="button" class="toggle-pw" onclick="togglePassword('reg-password')">👁</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirm-password">Confirmer <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="confirm-password" name="confirm_password" placeholder="Répétez" required>
                        </div>
                    </div>
                </div>

                <!-- Patient fields -->
                <div id="patient-fields" class="role-fields">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <div class="input-wrapper">
                                <span class="input-icon">📱</span>
                                <input type="text" id="phone" name="phone" placeholder="+216 XX XXX XXX"
                                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="dateOfBirth">Date de naissance</label>
                            <div class="input-wrapper">
                                <span class="input-icon">🎂</span>
                                <input type="date" id="dateOfBirth" name="dateOfBirth"
                                       value="<?= htmlspecialchars($_POST['dateOfBirth'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Doctor fields -->
                <div id="doctor-fields" class="role-fields" style="display:none;">
                    <div class="form-group">
                        <label for="speciality">Spécialité <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🏥</span>
                            <select id="speciality" name="speciality" required>
                                <option value="">Sélectionnez une spécialité</option>
                                <option value="Cardiologue" <?= (isset($_POST['speciality']) && $_POST['speciality'] === 'Cardiologue') ? 'selected' : '' ?>>Cardiologue</option>
                                <option value="Dermatologue" <?= (isset($_POST['speciality']) && $_POST['speciality'] === 'Dermatologue') ? 'selected' : '' ?>>Dermatologue</option>
                                <option value="Neurologue" <?= (isset($_POST['speciality']) && $_POST['speciality'] === 'Neurologue') ? 'selected' : '' ?>>Neurologue</option>
                                <option value="Généraliste" <?= (isset($_POST['speciality']) && $_POST['speciality'] === 'Généraliste') ? 'selected' : '' ?>>Généraliste</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="doc-phone">Téléphone</label>
                            <div class="input-wrapper">
                                <span class="input-icon">📱</span>
                                <input type="text" id="doc-phone" name="doc_phone" placeholder="+216 XX XXX XXX"
                                       value="<?= htmlspecialchars($_POST['doc_phone'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address">Adresse cabinet</label>
                            <div class="input-wrapper">
                                <span class="input-icon">📍</span>
                                <input type="text" id="address" name="address" placeholder="Rue, Ville"
                                       value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">J'accepte les <a href="#">conditions d'utilisation</a></label>
                </div>

                <button type="submit" class="btn-submit">Créer mon compte</button>
            </form>

            <p class="auth-switch">
                Déjà inscrit ?
                <a href="<?= URLROOT ?>/?url=auth/login">Se connecter →</a>
            </p>
        </div>
    </div>
</div>
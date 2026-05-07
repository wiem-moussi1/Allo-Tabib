<?php $pageTitle = 'Connexion — Allo-Tabib'; ?>

<div class="auth-wrapper">
    <div class="auth-left">
        <div class="auth-left-content">
            <div class="auth-brand-large">✚ AlloTabib</div>
            <h2>Heureux de vous revoir.</h2>
            <p>Connectez-vous pour accéder à vos rendez-vous, votre historique médical et bien plus.</p>
            <ul class="auth-features">
                <li>📅 Gérez vos rendez-vous facilement</li>
                <li>🔔 Recevez des rappels automatiques</li>
                <li>💬 Communiquez avec votre médecin</li>
            </ul>
            <div class="auth-demo">
                <p><strong>Identifiants de test :</strong></p>
                <p>Patient: patient@test.com / password</p>
                <p>Médecin: doctor1@test.com / password</p>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-card">
            <h1 class="auth-title">Connexion</h1>
            <p class="auth-subtitle">Entrez vos identifiants pour continuer.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="<?= URLROOT ?>/?url=auth/login" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>
                        <input type="email" id="email" name="email" placeholder="exemple@mail.com" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe
                        <a href="#" class="label-link">Oublié ?</a>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                        <button type="button" class="toggle-pw" onclick="togglePassword('password')">👁</button>
                    </div>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn-submit">Se connecter</button>
            </form>

            <p class="auth-switch">
                Pas encore de compte ?
                <a href="<?= URLROOT ?>/?url=auth/register">S'inscrire gratuitement →</a>
            </p>
        </div>
    </div>
</div>
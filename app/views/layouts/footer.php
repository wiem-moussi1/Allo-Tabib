<?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin'): ?>
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="brand-icon">✚</span> Allo<span>Tabib</span>
            <p>Votre santé, notre priorité.</p>
        </div>
        <div class="footer-links">
            <h4>Navigation</h4>
            <ul>
                <li><a href="<?= URLROOT ?>/">Accueil</a></li>
                <li><a href="<?= URLROOT ?>/?url=auth/login">Connexion</a></li>
                <li><a href="<?= URLROOT ?>/?url=auth/register">Inscription</a></li>
            </ul>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p>support@allo-tabib.tn</p>
            <p>+216 70 000 000</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> AlloTabib — Tous droits réservés.</p>
    </div>
</footer>
<?php endif; ?>

<script src="<?= URLROOT ?>/js/app.js"></script>
</body>
</html>
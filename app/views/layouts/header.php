<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Allo-Tabib' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= URLROOT ?>/css/style.css?v=1.1">
    <link rel="stylesheet" href="<?= URLROOT ?>/css/dashboard.css?v=1.1">
</head>
<body>

<?php if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Doctor')): ?>
<?php
// Détecter la page courante pour la navbar principale
$currentUrl = $_GET['url'] ?? '';
?>
<nav class="navbar">
    <a class="navbar-brand" href="<?= URLROOT ?>/">
        <span class="brand-icon">✚</span> Allo<span>Tabib</span>
    </a>
    <ul class="nav-links">
        <li><a href="<?= URLROOT ?>/" class="<?= empty($currentUrl) || $currentUrl === '/' ? 'active' : '' ?>">Accueil</a></li>
        <li><a href="<?= URLROOT ?>/?url=doctor/list" class="<?= $currentUrl === 'doctor/list' ? 'active' : '' ?>">Médecins</a></li>
        <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
            <?php
            $role = $_SESSION['role'] ?? '';
            $dashRoute = match($role) {
                'Admin'  => 'admin/dashboard',
                'Doctor' => 'doctor/dashboard',
                default  => 'patient/dashboard',
            };
            ?>
            <li><a href="<?= URLROOT ?>/?url=<?= $dashRoute ?>" class="btn-nav-login">Mon Tableau de Bord</a></li>
            <li><a href="<?= URLROOT ?>/?url=auth/logout" class="btn-nav-register">Déconnexion</a></li>
        <?php else: ?>
            <li><a href="<?= URLROOT ?>/?url=auth/login" class="btn-nav-login">Connexion</a></li>
            <li><a href="<?= URLROOT ?>/?url=auth/register" class="btn-nav-register">S'inscrire</a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>

<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Patient'): ?>
<?php
// Détecter la page courante pour le lien actif
$currentUrl = $_GET['url'] ?? '';
?>
<nav class="patient-subnav">
    <div class="patient-subnav__nav">
        <a href="<?= URLROOT ?>/?url=patient/dashboard" class="nav-item <?= $currentUrl === 'patient/dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">🏠</span> Tableau de bord
        </a>
        
        <a href="<?= URLROOT ?>/?url=patient/appointments" class="nav-item <?= $currentUrl === 'patient/appointments' ? 'active' : '' ?>">
            <span class="nav-icon">📅</span> Mes rendez-vous
        </a>
        
        <a href="<?= URLROOT ?>/?url=patient/reviews" class="nav-item <?= $currentUrl === 'patient/reviews' ? 'active' : '' ?>">
            <span class="nav-icon">⭐</span> Mes avis
        </a>
        
        <a href="<?= URLROOT ?>/?url=patient/profile" class="nav-item <?= $currentUrl === 'patient/profile' ? 'active' : '' ?>">
            <span class="nav-icon">👤</span> Mon Profil
        </a>
    </div>
    <div class="patient-subnav__user">
        <div class="su-avatar su-avatar--navy"><?= strtoupper(substr($_SESSION['user_name'] ?? 'P', 0, 1)) ?></div>
        <div class="su-info">
            <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Patient') ?></strong>
            <span>Patient</span>
        </div>
        <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout">⏏</a>
    </div>
</nav>
<?php endif; ?>
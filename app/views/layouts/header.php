<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Allo-Tabib' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= URLROOT ?>/css/style.css">
</head>
<body>

<nav class="navbar">
    <a class="navbar-brand" href="<?= URLROOT ?>/">
        <span class="brand-icon">✚</span> Allo<span>Tabib</span>
    </a>
    <ul class="nav-links">
        <li><a href="<?= URLROOT ?>/">Accueil</a></li>
        <li><a href="<?= URLROOT ?>/?url=doctor/list">Médecins</a></li>
        <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
            <li><a href="<?= URLROOT ?>/?url=patient/dashboard" class="btn-nav-login">Mon Tableau de Bord</a></li>
            <li><a href="<?= URLROOT ?>/?url=auth/logout" class="btn-nav-register">Déconnexion</a></li>
        <?php else: ?>
            <li><a href="<?= URLROOT ?>/?url=auth/login" class="btn-nav-login">Connexion</a></li>
            <li><a href="<?= URLROOT ?>/?url=auth/register" class="btn-nav-register">S'inscrire</a></li>
        <?php endif; ?>
    </ul>
</nav>
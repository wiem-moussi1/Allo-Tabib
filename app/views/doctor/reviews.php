<?php
// app/views/doctor/reviews.php
// $reviews = [...], $averageRating = 0, $totalReviews = 0, $ratingDistribution = []
?>

<div class="dash-layout">
    <aside class="dash-sidebar dash-sidebar--doctor">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=doctor/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
            <div class="nav-section-label">Agenda</div>
            <a href="<?= URLROOT ?>/?url=doctor/manageAvailabilities" class="nav-item"><span class="nav-icon">🗓️</span> Mes disponibilités</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments" class="nav-item"><span class="nav-icon">📅</span> Mes rendez-vous</a>
            <div class="nav-section-label">Patients</div>
            <a href="<?= URLROOT ?>/?url=doctor/reviews" class="nav-item active"><span class="nav-icon">⭐</span> Avis patients</a>
            <div class="nav-section-label">Compte</div>
            <a href="<?= URLROOT ?>/?url=doctor/profile" class="nav-item"><span class="nav-icon">👤</span> Mon Profil</a>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar su-avatar--teal"><?= strtoupper(substr($_SESSION['user_name'] ?? 'D', 0, 1)) ?></div>
            <div class="su-info"><strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Docteur') ?></strong><span>Médecin</span></div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout">⏏</a>
        </div>
    </aside>

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Avis patients</h1>
                <p class="dash-date"><?= $totalReviews ?? 0 ?> avis reçus</p>
            </div>
        </header>

        <!-- Rating summary -->
        <div class="rating-summary-card">
            <div class="rs-score">
                <div class="rs-big"><?= number_format($averageRating ?? 0, 1) ?></div>
                <div class="rs-stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="<?= $i <= round($averageRating ?? 0) ? 'star-filled' : 'star-empty' ?>">★</span>
                    <?php endfor; ?>
                </div>
                <div class="rs-count"><?= $totalReviews ?? 0 ?> avis</div>
            </div>
            <div class="rs-bars">
                <?php for ($star = 5; $star >= 1; $star--): ?>
                    <?php
                    $count = $ratingDistribution[$star] ?? 0;
                    $pct = ($totalReviews ?? 0) > 0 ? round($count / $totalReviews * 100) : 0;
                    ?>
                    <div class="rs-bar-row">
                        <span class="rs-bar-label"><?= $star ?> ★</span>
                        <div class="rs-bar-track">
                            <div class="rs-bar-fill" style="width:<?= $pct ?>%"></div>
                        </div>
                        <span class="rs-bar-count"><?= $count ?></span>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Reviews list -->
        <div class="reviews-list">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <div class="td-user">
                            <div class="td-avatar td-avatar--sm"><?= strtoupper(substr($review->patientName ?? 'P', 0, 1)) ?></div>
                            <div>
                                <strong><?= htmlspecialchars($review->patientName ?? 'Patient anonyme') ?></strong>
                                <div class="review-date td-muted"><?= isset($review->created_at) ? date('d/m/Y', strtotime($review->created_at)) : '' ?></div>
                            </div>
                        </div>
                        <div class="review-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?= $i <= ($review->rating ?? 0) ? 'star-filled' : 'star-empty' ?>">★</span>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php if (!empty($review->comment)): ?>
                        <p class="review-comment"><?= htmlspecialchars($review->comment) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">⭐</div>
                    <p>Aucun avis pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<div class="doctors-container">
    <h1 class="page-title">Nos Médecins</h1>
    <p class="page-subtitle">Trouvez le médecin spécialiste qui vous convient</p>

    <div class="search-filter-section">
        <form class="search-form" id="filterForm">
            <div class="search-box">
                <input type="text" id="searchDoctor" placeholder="Cherchez par nom, spécialité..." class="search-input">
                <span class="search-icon">🔍</span>
            </div>
            <div class="filter-group">
                <select id="specialtyFilter" class="filter-select">
                    <option value="">Toutes les spécialités</option>
                    <option value="Cardiologue">Cardiologue</option>
                    <option value="Dermatologue">Dermatologue</option>
                    <option value="Neurologue">Neurologue</option>
                    <option value="Généraliste">Généraliste</option>
                </select>
                <select id="ratingFilter" class="filter-select">
                    <option value="">Tous les avis</option>
                    <option value="5">⭐⭐⭐⭐⭐ (5 étoiles)</option>
                    <option value="4">⭐⭐⭐⭐ (4+ étoiles)</option>
                    <option value="3">⭐⭐⭐ (3+ étoiles)</option>
                </select>
            </div>
            <button type="button" class="btn-reset-filters" onclick="resetFilters()">Réinitialiser</button>
        </form>
    </div>

    <div class="doctors-grid" id="doctorsGrid">
        <?php 
        $exampleDoctors = [
            [
                'id' => 999,
                'firstName' => 'Fatima',
                'lastName' => 'Medjahed',
                'speciality' => 'Cardiologue',
                'address' => '123 Avenue Habib Bourguiba, Tunis 1000',
                'averageRating' => 4.8,
                'reviewCount' => 12,
                'reviews' => 'Excellent médecin|||Très professionnel'
            ]
        ];
        $displayDoctors = !empty($doctors) ? $doctors : $exampleDoctors;
        ?>
        
        <?php if (!empty($displayDoctors)): ?>
            <?php foreach ($displayDoctors as $doctor): ?>
            <?php
                $avgRating   = round($doctor['averageRating'] ?? 0, 1);
                $reviewCount = $doctor['reviewCount'] ?? 0;
                $reviewsList = !empty($doctor['reviews']) ? array_filter(explode('|||', $doctor['reviews'])) : [];
            ?>
            <div class="doctor-card" data-specialty="<?= htmlspecialchars($doctor['speciality'] ?? '') ?>" data-rating="<?= $avgRating > 0 ? floor($avgRating) : 0 ?>">
                <div class="doctor-header">
                    <div class="doctor-avatar">
                        <?= strtoupper(substr($doctor['firstName'], 0, 1) . substr($doctor['lastName'], 0, 1)) ?>
                    </div>
                    <div class="doctor-info-header">
                        <h3 class="doctor-name">
                            Dr. <?= htmlspecialchars($doctor['firstName']) ?> <?= htmlspecialchars($doctor['lastName']) ?>
                        </h3>
                        <p class="doctor-specialty"><?= htmlspecialchars($doctor['speciality'] ?? 'Médecin généraliste') ?></p>
                    </div>
                </div>

                <div class="doctor-address">
                    <span class="icon-location">📍</span>
                    <p><?= htmlspecialchars($doctor['address'] ?? 'Tunis') ?></p>
                </div>

                <!-- Rating summary -->
                <div class="doctor-rating-block">
                    <div class="doctor-rating">
                        <div class="stars-display">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?= $i <= round($avgRating) ? 'star-filled' : 'star-empty' ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-score"><?= $avgRating > 0 ? number_format($avgRating, 1) : '—' ?></span>
                        <span class="rating-count">(<?= $reviewCount ?> avis)</span>
                    </div>

                    <?php if ($reviewCount > 0): ?>
                    <!-- Rating bar distribution -->
                    <div class="rating-mini-bars">
                        <?php
                        // Compter par étoile depuis les reviews encodées (approximation visuelle)
                        // On utilise reviewCount pour les barres proportionnelles
                        $starCounts = [5=>0,4=>0,3=>0,2=>0,1=>0];
                        // Si les données de distribution ne sont pas disponibles, on affiche juste les avis
                        ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Reviews section -->
                <?php if (!empty($reviewsList)): ?>
                <div class="doctor-reviews-section">
                    <div class="reviews-section-header">
                        <span class="reviews-label">💬 Avis patients</span>
                        <span class="reviews-toggle" onclick="toggleReviews(this)" data-open="false">Voir tout ▾</span>
                    </div>
                    <div class="reviews-preview-list" style="display:none;">
                        <?php foreach (array_slice($reviewsList, 0, 5) as $review): ?>
                            <?php if (!empty(trim($review))): ?>
                            <div class="review-preview-item">
                                <div class="rpi-avatar"><?= strtoupper(substr($review, 0, 1)) ?></div>
                                <p class="rpi-text"><?= htmlspecialchars(trim($review)) ?></p>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if (count($reviewsList) > 5): ?>
                            <p class="reviews-more-note">+ <?= count($reviewsList) - 5 ?> autre(s) avis</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <p class="no-reviews-yet">Aucun avis pour le moment.</p>
                <?php endif; ?>

                <a href="<?= URLROOT ?>/?url=doctor/availabilities/<?= $doctor['id'] ?>" class="btn-availability">
                    Voir disponibilités
                </a>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-doctors"><p>Aucun médecin disponible pour le moment.</p></div>
        <?php endif; ?>
    </div>
</div>

<style>
.doctor-rating-block { margin: .8rem 0; }
.doctor-rating { display: flex; align-items: center; gap: .5rem; }
.stars-display { font-size: 1.1rem; }
.star-filled { color: #e8a440; }
.star-empty  { color: #d1cfc9; }
.rating-score { font-size: 1.1rem; font-weight: 700; color: var(--navy); }
.rating-count { font-size: .85rem; color: var(--gray); }

.doctor-reviews-section { margin: .8rem 0; border-top: 1px solid #f0eeea; padding-top: .8rem; }
.reviews-section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: .5rem; }
.reviews-label { font-size: .85rem; font-weight: 600; color: var(--navy); }
.reviews-toggle {
    font-size: .78rem; color: var(--teal); cursor: pointer;
    font-weight: 600; user-select: none; transition: color .2s;
}
.reviews-toggle:hover { color: var(--teal-lt); }

.reviews-preview-list { display: flex; flex-direction: column; gap: .6rem; margin-top: .4rem; }

.review-preview-item {
    display: flex; align-items: flex-start; gap: .7rem;
    background: var(--cream); border-radius: 10px;
    padding: .65rem .8rem; border: 1px solid #e8e6e0;
}
.rpi-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, var(--teal), var(--teal-lt));
    color: white; display: flex; align-items: center; justify-content: center;
    font-size: .75rem; font-weight: 700; flex-shrink: 0;
}
.rpi-text { font-size: .85rem; color: var(--navy); margin: 0; line-height: 1.45; }
.reviews-more-note { font-size: .8rem; color: var(--gray); text-align: center; margin: .3rem 0 0; }
.no-reviews-yet { font-size: .85rem; color: var(--gray); margin: .5rem 0; font-style: italic; }
</style>

<script>
function toggleReviews(btn) {
    const isOpen = btn.dataset.open === 'true';
    const list = btn.closest('.doctor-reviews-section').querySelector('.reviews-preview-list');
    if (isOpen) {
        list.style.display = 'none';
        btn.textContent = 'Voir tout ▾';
        btn.dataset.open = 'false';
    } else {
        list.style.display = 'flex';
        btn.textContent = 'Réduire ▴';
        btn.dataset.open = 'true';
    }
}

function filterDoctors() {
    const searchTerm = document.getElementById('searchDoctor').value.toLowerCase();
    const specialtyFilter = document.getElementById('specialtyFilter').value.trim().toLowerCase();
    const ratingFilter = document.getElementById('ratingFilter').value;
    document.querySelectorAll('.doctor-card').forEach(card => {
        let show = true;
        const cardSpecialty = (card.dataset.specialty || '').trim().toLowerCase();
        if (searchTerm && !card.textContent.toLowerCase().includes(searchTerm)) show = false;
        if (specialtyFilter && cardSpecialty !== specialtyFilter) show = false;
        if (ratingFilter && parseInt(card.dataset.rating) < parseInt(ratingFilter)) show = false;
        card.style.display = show ? 'block' : 'none';
    });
}

function resetFilters() {
    document.getElementById('searchDoctor').value = '';
    document.getElementById('specialtyFilter').value = '';
    document.getElementById('ratingFilter').value = '';
    filterDoctors();
}

document.getElementById('searchDoctor').addEventListener('keyup', filterDoctors);
document.getElementById('specialtyFilter').addEventListener('change', filterDoctors);
document.getElementById('ratingFilter').addEventListener('change', filterDoctors);
</script>
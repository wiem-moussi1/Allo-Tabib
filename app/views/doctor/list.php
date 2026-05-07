<div class="doctors-container">
    <h1 class="page-title">Nos Médecins</h1>
    <p class="page-subtitle">Trouvez le médecin spécialiste qui vous convient</p>

    <!-- Barre de recherche et filtres -->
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
        // Exemple statique pour voir le design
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
                <div class="doctor-card" data-specialty="<?= htmlspecialchars($doctor['speciality'] ?? '') ?>" data-rating="<?= round($doctor['averageRating'] ?? 0) ?>">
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

                    <p class="doctor-description">
                        Médecin qualifié avec une expérience en <?= htmlspecialchars($doctor['speciality'] ?? 'médecine générale') ?>. 
                        Dédié à fournir des soins de qualité à ses patients.
                    </p>

                    <div class="doctor-address">
                        <span class="icon-location">📍</span>
                        <p><?= htmlspecialchars($doctor['address'] ?? '123 Rue de la Santé, Tunis') ?></p>
                    </div>

                    <div class="doctor-rating">
                        <div class="stars">
                            <?php 
                            $rating = round($doctor['averageRating'] ?? 4.5);
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $rating ? '⭐' : '☆';
                            }
                            ?>
                        </div>
                        <span class="rating-text">
                            <?= number_format($doctor['averageRating'] ?? 4.5, 1) ?> (<?= $doctor['reviewCount'] ?? 0 ?> avis)
                        </span>
                    </div>

                    <?php if ($doctor['reviewCount'] > 0): ?>
                        <div class="doctor-reviews">
                            <h4>Derniers avis</h4>
                            <div class="reviews-preview">
                                <?php 
                                $reviewsList = explode('|||', $doctor['reviews']);
                                foreach (array_slice($reviewsList, 0, 2) as $review): 
                                    if (!empty($review)):
                                ?>
                                    <p class="review-item">💬 <?= htmlspecialchars(substr($review, 0, 60)) ?>...</p>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <a href="<?= URLROOT ?>/?url=doctor/availabilities/<?= $doctor['id'] ?>" class="btn-availability">
                        Voir disponibilités
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-doctors">
                <p>Aucun médecin disponible pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.doctors-container {
    max-width: 1200px;
    margin: 3rem auto;
    padding: 0 2rem;
}

.page-title {
    font-family: var(--font-display);
    font-size: 2.2rem;
    color: var(--navy);
    margin-bottom: .5rem;
    text-align: center;
}

.page-subtitle {
    text-align: center;
    color: var(--gray);
    font-size: 1rem;
    margin-bottom: 2rem;
}

/* ── Barre de Recherche et Filtres ─────────────────────── */
.search-filter-section {
    background: white;
    padding: 2rem;
    border-radius: var(--radius);
    margin-bottom: 2rem;
    box-shadow: var(--shadow-sm);
}

.search-form {
    display: flex;
    gap: 1.2rem;
    flex-wrap: wrap;
    align-items: flex-end;
}

.search-box {
    flex: 1;
    min-width: 250px;
    position: relative;
    display: flex;
    align-items: center;
}

.search-input {
    width: 100%;
    padding: .8rem 1rem .8rem 2.5rem;
    border: 2px solid #e8e6e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color .2s;
}

.search-input:focus {
    outline: none;
    border-color: var(--teal);
}

.search-icon {
    position: absolute;
    left: .8rem;
    font-size: 1.2rem;
    pointer-events: none;
}

.filter-group {
    display: flex;
    gap: .8rem;
    flex-wrap: wrap;
}

.filter-select {
    padding: .8rem 1rem;
    border: 2px solid #e8e6e0;
    border-radius: 8px;
    font-size: .95rem;
    cursor: pointer;
    transition: border-color .2s;
    background: white;
    color: var(--navy);
}

.filter-select:focus {
    outline: none;
    border-color: var(--teal);
}

.btn-reset-filters {
    padding: .8rem 1.2rem;
    background: #f0eeea;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: background .2s;
    color: var(--gray);
}

.btn-reset-filters:hover {
    background: #e8e6e0;
}

.doctors-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
}

.doctor-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    transition: all .3s ease;
    border: 1px solid #f0eeea;
}

.doctor-card:hover {
    box-shadow: 0 12px 40px rgba(13, 33, 54, 0.15);
    transform: translateY(-4px);
}

.doctor-header {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.2rem;
    align-items: flex-start;
}

.doctor-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--teal), var(--teal-lt));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.doctor-info-header {
    flex: 1;
}

.doctor-name {
    font-family: var(--font-display);
    font-size: 1.1rem;
    color: var(--navy);
    margin: 0;
    margin-bottom: .3rem;
}

.doctor-specialty {
    color: var(--teal);
    font-size: .85rem;
    margin: 0;
    font-weight: 600;
}

.doctor-description {
    color: var(--gray);
    font-size: .9rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.doctor-address {
    display: flex;
    gap: .5rem;
    margin-bottom: 1rem;
    font-size: .9rem;
    color: var(--gray);
}

.doctor-address p {
    margin: 0;
}

.icon-location {
    font-size: 1rem;
}

.doctor-rating {
    display: flex;
    align-items: center;
    gap: .8rem;
    margin-bottom: 1rem;
}

.stars {
    font-size: 1rem;
    letter-spacing: .2rem;
}

.rating-text {
    font-size: .85rem;
    color: var(--gray);
}

.doctor-reviews {
    background: #fafaf8;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.doctor-reviews h4 {
    margin: 0 0 .6rem 0;
    font-size: .9rem;
    color: var(--navy);
}

.review-item {
    margin: .4rem 0;
    font-size: .8rem;
    color: var(--gray);
    line-height: 1.4;
}

.btn-availability {
    display: block;
    width: 100%;
    padding: .8rem;
    background: var(--teal);
    color: white;
    text-align: center;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all .2s;
    font-size: .9rem;
}

.btn-availability:hover {
    background: var(--teal-lt);
    transform: translateY(-2px);
}

.no-doctors {
    text-align: center;
    padding: 3rem;
    color: var(--gray);
}
</style>

<script>
function filterDoctors() {
    const searchTerm = document.getElementById('searchDoctor').value.toLowerCase();
    const specialtyFilter = document.getElementById('specialtyFilter').value;
    const ratingFilter = document.getElementById('ratingFilter').value;
    const cards = document.querySelectorAll('.doctor-card');
    
    cards.forEach(card => {
        let show = true;
        
        // Filtre par nom/spécialité
        if (searchTerm) {
            const text = card.textContent.toLowerCase();
            if (!text.includes(searchTerm)) {
                show = false;
            }
        }
        
        // Filtre par spécialité
        if (specialtyFilter && card.dataset.specialty !== specialtyFilter) {
            show = false;
        }
        
        // Filtre par rating
        if (ratingFilter) {
            const rating = parseInt(card.dataset.rating);
            if (rating < parseInt(ratingFilter)) {
                show = false;
            }
        }
        
        card.style.display = show ? 'block' : 'none';
    });
}

function resetFilters() {
    document.getElementById('searchDoctor').value = '';
    document.getElementById('specialtyFilter').value = '';
    document.getElementById('ratingFilter').value = '';
    filterDoctors();
}

// Ajouter les event listeners
document.getElementById('searchDoctor').addEventListener('keyup', filterDoctors);
document.getElementById('specialtyFilter').addEventListener('change', filterDoctors);
document.getElementById('ratingFilter').addEventListener('change', filterDoctors);
</script>

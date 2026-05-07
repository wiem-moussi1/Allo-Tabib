<div class="availabilities-container">
    <div class="availabilities-header">
        <a href="<?= URLROOT ?>/?url=doctor/list" class="btn-back">← Retour à la liste</a>
        <h1><?= htmlspecialchars($doctor['firstName']) ?> <?= htmlspecialchars($doctor['lastName']) ?></h1>
        <p><?= htmlspecialchars($doctor['speciality'] ?? 'Médecin généraliste') ?></p>
    </div>

    <div class="availabilities-content">
        <div class="availability-list">
            <?php if (!empty($availabilities)): ?>
                <h2>Disponibilités</h2>
                <div class="availability-grid">
                    <?php foreach ($availabilities as $availability): ?>
                        <div class="availability-slot">
                            <div class="slot-date">
                                <?= date('d M Y', strtotime($availability['date'])) ?>
                            </div>
                            <div class="slot-time">
                                <?= date('H:i', strtotime($availability['startTime'])) ?> - <?= date('H:i', strtotime($availability['endTime'])) ?>
                            </div>
                            <button class="btn-book">Prendre rendez-vous</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-availability">
                    <p>Aucune disponibilité pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.availabilities-container {
    max-width: 900px;
    margin: 2rem auto;
    padding: 0 2rem;
}

.availabilities-header {
    margin-bottom: 2rem;
}

.btn-back {
    display: inline-block;
    color: var(--teal);
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 1rem;
    transition: color .2s;
}

.btn-back:hover {
    color: var(--teal-lt);
}

.availabilities-header h1 {
    font-family: var(--font-display);
    color: var(--navy);
    margin: .5rem 0;
}

.availabilities-header p {
    color: var(--teal);
    font-weight: 600;
    margin: 0;
}

.availability-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.5rem;
}

.availability-slot {
    background: white;
    border: 2px solid #f0eeea;
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    transition: all .2s;
}

.availability-slot:hover {
    border-color: var(--teal);
    box-shadow: 0 8px 20px rgba(26, 143, 122, 0.1);
}

.slot-date {
    font-weight: 600;
    color: var(--navy);
    margin-bottom: .5rem;
}

.slot-time {
    font-size: 1.1rem;
    color: var(--teal);
    margin-bottom: 1rem;
}

.btn-book {
    width: 100%;
    padding: .8rem;
    background: var(--teal);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s;
}

.btn-book:hover {
    background: var(--teal-lt);
}

.no-availability {
    text-align: center;
    padding: 2rem;
    color: var(--gray);
}
</style>

<?php
// app/views/patient/review.php
// $appointment = [...], $doctor = [...], $error = ''
?>

<div class="dash-layout dash-layout--patient">

    

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Donner un avis</h1>
                <p class="dash-date">Partagez votre expérience</p>
            </div>
        </header>

        <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="form-card form-card--centered">
            <!-- Doctor summary -->
            <div class="review-doctor-summary">
                <div class="td-avatar td-avatar--lg"><?= strtoupper(substr($doctor['firstName'] ?? 'D', 0, 1)) ?></div>
                <div>
                    <h3>Dr. <?= htmlspecialchars(($doctor['firstName'] ?? '') . ' ' . ($doctor['lastName'] ?? '')) ?></h3>
                    <span class="spec-tag"><?= htmlspecialchars($doctor['speciality'] ?? 'Médecin') ?></span>
                    <div class="td-muted" style="margin-top:.3rem;">
                        Consultation du <?= isset($appointment->date) ? date('d/m/Y', strtotime($appointment->date)) : '—' ?>
                    </div>
                </div>
            </div>

            <form action="<?= URLROOT ?>/?url=patient/review/<?= $appointment->id ?? '' ?>" method="POST" class="auth-form">
                <!-- Star rating -->
                <div class="form-group">
                    <label>Votre note <span class="req">*</span></label>
                    <div class="star-picker" id="starPicker">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star-pick" data-value="<?= $i ?>" onclick="pickStar(<?= $i ?>)">★</span>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="rating" id="ratingInput" value="0" required>
                </div>

                <!-- Comment -->
                <div class="form-group">
                    <label for="comment">Commentaire (optionnel)</label>
                    <textarea id="comment" name="comment" rows="4" class="textarea-input" placeholder="Décrivez votre expérience avec ce médecin..."><?= htmlspecialchars($_POST['comment'] ?? '') ?></textarea>
                </div>

                <div style="display:flex;gap:1rem;">
                    <a href="<?= URLROOT ?>/?url=patient/appointments" class="btn-secondary" style="flex:1;text-align:center;">Annuler</a>
                    <button type="submit" class="btn-submit" style="flex:2;">Publier l'avis</button>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
function pickStar(value) {
    document.getElementById('ratingInput').value = value;
    const stars = document.querySelectorAll('.star-pick');
    stars.forEach((s, i) => {
        s.classList.toggle('selected', i < value);
    });
}
</script>
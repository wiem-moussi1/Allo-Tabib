<?php $pageTitle = 'Allo-Tabib — Prenez soin de vous'; ?>

<!-- HERO -->
<section class="hero">
    
    <div class="hero-content">
        <div class="hero-badge">🩺 Plateforme médicale en ligne</div>
        <h1 class="hero-title">Votre médecin,<br><em>quand vous en avez besoin.</em></h1>
        <p class="hero-subtitle">
            Trouvez un médecin, consultez ses disponibilités et réservez votre rendez-vous en quelques clics.
        </p>
        <div class="hero-actions">
            <a href="/Allo-Tabib/public/?url=auth/register" class="btn-primary">Prendre rendez-vous</a>
            <a href="/Allo-Tabib/public/?url=auth/login" class="btn-secondary">Se connecter</a>
        </div>
        <div class="hero-stats">
            <div class="stat"><strong>120+</strong><span>Médecins</span></div>
            <div class="stat-divider"></div>
            <div class="stat"><strong>3 400+</strong><span>Patients</span></div>
            <div class="stat-divider"></div>
            <div class="stat"><strong>98%</strong><span>Satisfaction</span></div>
        </div>
    </div>
    <div class="hero-illustration">
        <div class="hero-card">
            <div class="card-avatar">👨‍⚕️</div>
            <div class="card-info">
                <strong>Dr. Ahmed Benali</strong>
                <span>Cardiologue · Tunis</span>
                <div class="card-stars">★★★★★</div>
            </div>
            <span class="card-badge-green">Disponible</span>
        </div>
        <div class="hero-card hero-card--sm">
            <div class="card-avatar">👩‍⚕️</div>
            <div class="card-info">
                <strong>Dr. Sonia Mrad</strong>
                <span>Généraliste</span>
            </div>
            <span class="card-badge-yellow">Aujourd'hui</span>
        </div>
        <div class="hero-floating-tag">✅ RDV confirmé — 14h30</div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section-how">
    <div class="container">
        <h2 class="section-title">Comment ça marche ?</h2>
        <p class="section-sub">Simple, rapide et sécurisé.</p>
        <div class="steps">
            <div class="step">
                <div class="step-num">01</div>
                <div class="step-icon">🔍</div>
                <h3>Cherchez un médecin</h3>
                <p>Filtrez par spécialité, ville ou disponibilité.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step">
                <div class="step-num">02</div>
                <div class="step-icon">📅</div>
                <h3>Choisissez un créneau</h3>
                <p>Consultez les disponibilités en temps réel.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step">
                <div class="step-num">03</div>
                <div class="step-icon">✅</div>
                <h3>Confirmez le RDV</h3>
                <p>Recevez une confirmation instantanée.</p>
            </div>
        </div>
    </div>
</section>

<!-- SPECIALITIES -->
<section class="section-specialties">
    <div class="container">
        <h2 class="section-title">Nos spécialités</h2>
        <p class="section-sub">Des experts dans chaque domaine médical, à votre service.</p>

        <div class="specialties-grid">

            <!-- Carte avec photo -->
            <div class="spec-card">
                <div class="spec-img-wrap">
                    <img src="<?= URLROOT ?>/images/couverture-1.jpeg" alt="Médecine générale" loading="lazy">
                    <div class="spec-overlay"></div>
                </div>
                <div class="spec-info">
                    <span class="spec-icon">🩺</span>
                    <h3>Médecine générale</h3>
                </div>
            </div>

            <div class="spec-card">
                <div class="spec-img-wrap">
                    <img src="<?= URLROOT ?>/images/chirurgien-dentiste.jpg" alt="Dentisterie" loading="lazy">
                    <div class="spec-overlay"></div>
                </div>
                <div class="spec-info">
                    <span class="spec-icon">🦷</span>
                    <h3>Dentisterie</h3>
                </div>
            </div>

            <div class="spec-card">
                <div class="spec-img-wrap">
                    <img src="<?= URLROOT ?>/images/ophtalmologue.jpeg" alt="Ophtalmologie" loading="lazy">
                    <div class="spec-overlay"></div>
                </div>
                <div class="spec-info">
                    <span class="spec-icon">👁️</span>
                    <h3>Ophtalmologie</h3>
                </div>
            </div>

            <div class="spec-card">
                <div class="spec-img-wrap">
                    <img src="<?= URLROOT ?>/images/radiologue-1.jpeg" alt="Radiologie" loading="lazy">
                    <div class="spec-overlay"></div>
                </div>
                <div class="spec-info">
                    <span class="spec-icon">🩻</span>
                    <h3>Radiologie</h3>
                </div>
            </div>

            <div class="spec-card">
                <div class="spec-img-wrap">
                    <img src="<?= URLROOT ?>/images/dermato.jpg" alt="Dermatologie" loading="lazy">
                    <div class="spec-overlay"></div>
                </div>
                <div class="spec-info">
                    <span class="spec-icon">🧬</span>
                    <h3>Dermatologie</h3>
                </div>
            </div>

            <!-- Carte "Et plus encore" -->
            <div class="spec-card spec-card--more">
                <div class="spec-more-inner">
                    <!-- <div class="spec-more-icons">❤️ 🧠 🫁 🦴</div> -->
                    <h3>Et bien d'autres spécialités…</h3>
                    <a href="<?= URLROOT ?>/?url=doctor/list" class="btn-spec-more">Voir tous les médecins →</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-cta">
    <div class="cta-box">
        <h2>Prêt à prendre soin de vous ?</h2>
        <p>Rejoignez des milliers de patients qui font confiance à AlloTabib.</p>
        <a href="/Allo-Tabib/public/?url=auth/register" class="btn-primary btn-large">Créer un compte gratuit</a>
    </div>
</section>
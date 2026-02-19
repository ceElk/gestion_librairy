
<section class="hero" id="accueil">
    <div class="hero-container">
        <div class="hero-content">
            <h1>
                L'excellence littéraire
                <strong>à portée de main</strong>
            </h1>
            <p>
                Découvrez notre collection soigneusement sélectionnée d'ouvrages rares et contemporains. 
                Une expérience de lecture raffinée dans un cadre d'exception.
            </p>

            <div class="hero-buttons">
                <?php if (!isset($_SESSION['user'])): ?>
                    <!-- Si non connecté -->
                    <a href="?controller=auth&action=login" class="btn-primary">Se connecter</a>
                    <a href="?controller=auth&action=register" class="btn-secondary">Devenir membre</a>
                <?php else: ?>
                    <!-- Si connecté -->
                    <a href="?controller=livre&action=index" class="btn-primary">Explorer le catalogue</a>
                    <a href="?controller=emprunt&action=myBooks" class="btn-secondary">Mes emprunts</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-visual">
            <div class="book-stack">
                <div class="book"></div>
                <div class="book"></div>
                <div class="book"></div>
            </div>
        </div>
    </div>
</section>

<section class="features" id="services">
    <div class="features-container">
        <h2>Une expérience unique</h2>
        <p class="features-subtitle">Des services pensés pour les amoureux de la lecture</p>

        <div class="feature-grid">
            <div class="feature-card">
                <span class="feature-icon">📚</span>
                <h3>Collection exclusive</h3>
                <p>
                    Accédez à une sélection pointue d'ouvrages classiques, 
                    contemporains et éditions rares soigneusement choisies par nos bibliothécaires.
                </p>
            </div>

            <div class="feature-card">
                <span class="feature-icon">⏰</span>
                <h3>Emprunts flexibles</h3>
                <p>
                    Profitez de 3 semaines de lecture avec la possibilité d'emprunter 
                    jusqu'à 3 ouvrages simultanément. Un confort de lecture optimal.
                </p>
            </div>

            <div class="feature-card">
                <span class="feature-icon">🔐</span>
                <h3>Espace personnel sécurisé</h3>
                <p>
                    Gérez vos emprunts en toute sérénité avec un accès privé 
                    et un suivi détaillé de votre historique de lecture.
                </p>
            </div>

            <div class="feature-card">
                <span class="feature-icon">✨</span>
                <h3>Service d'excellence</h3>
                <p>
                    Bénéficiez de recommandations personnalisées et d'un accompagnement 
                    sur mesure par notre équipe passionnée de littérature.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="stats">
    <div class="stats-container">
        <div class="stat-item">
            <span class="stat-number">5000+</span>
            <span class="stat-label">Ouvrages</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">800+</span>
            <span class="stat-label">Membres actifs</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">150+</span>
            <span class="stat-label">Nouveautés/mois</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">98%</span>
            <span class="stat-label">Satisfaction</span>
        </div>
    </div>
</section>
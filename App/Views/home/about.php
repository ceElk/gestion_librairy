About view · PHP
Copier

<div class="about-hero">
    <div class="about-hero-content">
        <h1>À propos</h1>
        <p class="hero-subtitle">L'excellence au service de la lecture</p>
    </div>
</div>

<section class="about-section">
    <div class="about-container">
        
        <!-- Introduction -->
        <div class="about-intro">
            <h2 class="section-title">Bibliothèque Aurore</h2>
            <div class="intro-content">
                <p class="intro-text">
                    La Bibliothèque Aurore est une plateforme dédiée aux passionnés
                    de lecture, offrant un accès simple et moderne à une collection
                    soigneusement sélectionnée d'ouvrages littéraires, techniques et culturels.
                </p>
                <p class="intro-text">
                    Notre objectif est de faciliter l'emprunt de livres tout en
                    proposant une expérience utilisateur raffinée, sécurisée et
                    intuitive. Grâce à votre espace personnel, vous pouvez consulter
                    vos emprunts, suivre vos retours et découvrir de nouvelles œuvres.
                </p>
            </div>
        </div>

        <!-- Nos engagements -->
        <div class="about-commitments">
            <h2 class="section-title">Nos Engagements</h2>
            
            <div class="commitments-grid">
                <div class="commitment-card">
                    <div class="commitment-icon">📚</div>
                    <h3>Accès à la culture</h3>
                    <p>Favoriser l'accès à la lecture et à la connaissance pour tous</p>
                </div>

                <div class="commitment-card">
                    <div class="commitment-icon">🔐</div>
                    <h3>Sécurité des données</h3>
                    <p>Garantir la protection et la confidentialité de vos informations</p>
                </div>

                <div class="commitment-card">
                    <div class="commitment-icon">✨</div>
                    <h3>Expérience moderne</h3>
                    <p>Offrir une plateforme fluide, élégante et accessible</p>
                </div>

                <div class="commitment-card">
                    <div class="commitment-icon">🤝</div>
                    <h3>Accompagnement</h3>
                    <p>Vous guider dans vos découvertes littéraires</p>
                </div>
            </div>
        </div>

        <!-- Le projet -->
        <div class="about-project">
            <div class="project-content">
                <h2 class="section-title">Le Projet</h2>
                <div class="project-description">
                    <p>
                        Cette application a été développée dans le cadre d'un projet
                        pédagogique visant à concevoir une plateforme web complète en
                        <strong>PHP orienté objet</strong> suivant l'architecture <strong>MVC</strong>.
                    </p>
                    <p>
                        Elle intègre notamment la gestion des utilisateurs, un catalogue
                        dynamique de livres, un système d'emprunt sécurisé et un espace
                        administrateur complet.
                    </p>
                </div>

                <div class="project-tech">
                    <h3>Technologies utilisées</h3>
                    <div class="tech-tags">
                        <span class="tech-tag">PHP 8</span>
                        <span class="tech-tag">Architecture MVC</span>
                        <span class="tech-tag">POO</span>
                        <span class="tech-tag">MySQL</span>
                        <span class="tech-tag">CSS3</span>
                        <span class="tech-tag">JavaScript</span>
                    </div>
                </div>
            </div>

            <div class="project-visual">
                <div class="visual-decoration"></div>
            </div>
        </div>

        <!-- Call to action -->
        <div class="about-cta">
            <h2>Prêt à explorer notre collection ?</h2>
            <p>Découvrez des milliers d'ouvrages soigneusement sélectionnés pour vous.</p>
            <a href="<?= BASE_URL ?>/?controller=livre&action=index" class="btn-cta">
                Parcourir le catalogue
            </a>
        </div>

    </div>
</section>
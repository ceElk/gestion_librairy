<div class="contact-hero">
    <div class="contact-hero-content">
        <h1>Contactez-nous</h1>
        <p class="hero-subtitle">Nous sommes à votre écoute</p>
    </div>
</div>

<section class="contact-page">
    <div class="contact-container">
        
        <div class="contact-intro">
            <p>
                Une question sur un livre, un emprunt ou votre compte ?
                N'hésitez pas à nous contacter, nous vous répondrons rapidement.
            </p>
        </div>

        <!-- Messages succès / erreur -->
        <?php if(!empty($success)): ?>
            <div class="alert alert-success">
                <span class="alert-icon">✓</span>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        
        <?php if(!empty($error)): ?>
            <div class="alert alert-error">
                <span class="alert-icon">⚠</span>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <div class="contact-form-wrapper">
        <form method="POST" action="<?= BASE_URL ?>/?controller=contact&action=index" class="contact-form">


                <!-- Anti-spam -->
                <input type="text" name="website" style="display:none">

                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom complet *</label>
                        <input 
                            type="text"
                            id="nom"
                            name="nom"
                            required
                            class="form-input"
                            placeholder="Votre nom"
                            value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Adresse email *</label>
                        <input 
                            type="email"
                            id="email"
                            name="email"
                            required
                            class="form-input"
                            placeholder="votre.email@exemple.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Votre message *</label>
                    <textarea 
                        id="message"
                        name="message"
                        rows="6"
                        required
                        class="form-input"
                        placeholder="Décrivez votre demande..."
                    ><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    <span class="btn-icon">📤</span>
                    Envoyer le message
                </button>

            </form>
        </div>

        <!-- Infos -->
        <div class="contact-info">
            <div class="info-cards">

                <div class="info-card">
                    <div class="info-icon">📧</div>
                    <h3>Email</h3>
                    <p>contact@bibliotheque-aurore.fr</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">🕐</div>
                    <h3>Délai de réponse</h3>
                    <p>Sous 24h ouvrées</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">💬</div>
                    <h3>Disponibilité</h3>
                    <p>Lun - Ven : 9h - 18h</p>
                </div>

            </div>
        </div>

    </div>
</section>